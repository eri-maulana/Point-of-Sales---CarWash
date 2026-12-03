<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Member;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\PaymentMethod;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PosTransaction extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Kasir';
    protected static ?string $pluralModelLabel = 'Kasir';
    protected static ?string $title = 'Sistem Kasir (POS)';
    protected static string $view = 'filament.pages.pos-transaction';

    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 1;

    public ?string $searchPhone = '';
    public $member = null;
    public $cart = [];
    public $paidAmount = 0;
    public $usePoints = false;
    public $selectedTab = 'all';
    public $paymentMethod = 'cash';



    public function getActivePaymentMethodsProperty()
    {
        return PaymentMethod::where('is_active', true)->get();
    }

    public function getServicesProperty()
    {
        $query = Service::query();
        if ($this->selectedTab !== 'all') {
            $query->where('type', $this->selectedTab);
        }
        return $query->get();
    }

    public function setTab($tab)
    {
        $this->selectedTab = $tab;
    }

    public function updatedSearchPhone($value)
    {
        if (strlen($value) >= 4) {
            $this->member = Member::where('phone', 'like', '%' . $value . '%')->first();
            $this->usePoints = false;
        } else {
            $this->member = null;
            $this->usePoints = false;
        }
    }

    public function addToCart($serviceId)
    {
        $service = Service::find($serviceId);
        if (!$service) return;

        if (isset($this->cart[$serviceId])) {
            $this->cart[$serviceId]['quantity'] += 1;
            $this->cart[$serviceId]['subtotal'] = $this->cart[$serviceId]['quantity'] * $this->cart[$serviceId]['price'];
        } else {
            $this->cart[$serviceId] = [
                'id' => $service->id,
                'name' => $service->name,
                'price' => $service->price,
                'type' => $service->type,
                'quantity' => 1,
                'subtotal' => $service->price,
            ];
        }
    }

    public function removeFromCart($index)
    {
        if (isset($this->cart[$index])) {
            unset($this->cart[$index]);
        }
    }

    public function getDominantVehicleTypeProperty()
    {
        if (!$this->member) return 'mobil';

        $lastTransactions = Transaction::where('member_id', $this->member->id)
            ->latest()
            ->take(10)
            ->pluck('vehicle_type');

        if ($lastTransactions->isEmpty()) {
            return 'mobil';
        }

        $motorCount = $lastTransactions->filter(fn($type) => strtolower(trim($type)) === 'motor')->count();
        $mobilCount = $lastTransactions->filter(fn($type) => strtolower(trim($type)) === 'mobil')->count();

        return $motorCount > $mobilCount ? 'motor' : 'mobil';
    }

    public function getTotalProperty()
    {
        $total = 0;
        $freeApplied = false;
        $dominantType = $this->getDominantVehicleTypeProperty();
        $maxPriceLimit = ($dominantType === 'motor') ? 20000 : 50000;

        foreach ($this->cart as $item) {
            $subtotal = $item['subtotal'];
            if ($this->usePoints && $this->member && $this->member->points >= 100 && $item['type'] === $dominantType && $item['price'] < $maxPriceLimit && !$freeApplied) {
                $subtotal = 0;
                $freeApplied = true;
            }
            $total += $subtotal;
        }

        return max(0, $total);
    }

    public function getChangeProperty()
    {
        $paid = floatval($this->paidAmount);
        $total = $this->getTotalProperty();
        return max(0, $paid - $total);
    }

    public function processCheckout()
    {
                if (empty($this->cart)) {
            Notification::make()->title('Keranjang masih kosong!')->danger()->send();
            return;
        }

        $total = $this->getTotalProperty();

        // 1. CEK APAKAH METODE ADALAH CASH ATAU DIGITAL
        $isCash = ($this->paymentMethod === 'cash' || empty($this->paymentMethod));
        $paid = $isCash ? floatval($this->paidAmount) : $total;

        if ($isCash && $paid < $total) {
            Notification::make()->title('Uang pembayaran tunai kurang dari total!')->danger()->send();
            return;
        }

        $firstItemType = collect($this->cart)->first()['type'] ?? 'mobil';

        // 2. TENTUKAN PAYMENT METHOD ID
        // Jika bukan cash, pastikan di-cast ke Integer agar tersimpan di foreign key database
        $paymentMethodId = $isCash ? null : (int) $this->paymentMethod;

        DB::beginTransaction();
        try {
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            $earnedPoints = 10;
            $currentMember = $this->member;

            if ($this->usePoints && $currentMember && $currentMember->points >= 100) {
                $newPoints = ($currentMember->points - 100) + $earnedPoints;
                $currentMember->update(['points' => $newPoints]);
            } elseif ($currentMember) {
                $newPoints = $currentMember->points + $earnedPoints;
                $currentMember->update(['points' => $newPoints]);
            }

            // 3. SIMPAN KE DATABASE
            $transaction = Transaction::create([
                'invoice_number'    => $invoiceNumber,
                'cashier_id'        => Auth::id(),
                'member_id'         => $currentMember ? $currentMember->id : null,
                'total_amount'      => $total,
                'paid_amount'       => $paid,
                'change_amount'     => $isCash ? ($paid - $total) : 0,
                'earned_points'     => $earnedPoints,
                'vehicle_type'      => $firstItemType,
                'payment_method_id' => $paymentMethodId, // <--- DI SINI TERSIMPAN ID BANK/QRIS
            ]);

            DB::commit();

            // 4. AMBIL NAMA METODE BAYAR UNTUK STRUK WA
            $waPaymentName = 'TUNAI (CASH)';
            if ($paymentMethodId) {
                $methodData = \App\Models\PaymentMethod::find($paymentMethodId);
                if ($methodData) {
                    $waPaymentName = strtoupper($methodData->name . ' (' . $methodData->type . ')');
                }
            }

            // Item belanja
            $itemsList = "";
            foreach ($this->cart as $item) {
                $itemsList .= "• *" . $item['name'] . "* (x" . $item['quantity'] . ") - Rp " . number_format($item['subtotal'], 0, ',', '.') . "\n";
            }

            $savedCart = $this->cart;
            $savedMember = $currentMember;

            // Reset Form POS
            $this->cart = [];
            $this->paidAmount = 0;
            $this->member = null;
            $this->searchPhone = '';
            $this->usePoints = false;
            $this->paymentMethod = 'cash';

            Notification::make()->title('Transaksi Berhasil Disimpan!')->success()->send();

            // 5. KIRIM STRUK WA (JIKA MEMBER)
            if ($savedMember && !empty($savedMember->phone)) {
                $targetPhone = preg_replace('/[^0-9]/', '', $savedMember->phone);
                if (str_starts_with($targetPhone, '0')) {
                    $targetPhone = '62' . substr($targetPhone, 1);
                }

                $pointsNeeded = max(0, 100 - $savedMember->points);
                $progressPercent = min(100, round(($savedMember->points / 100) * 100));

                if ($savedMember->points >= 100) {
                    $loyaltyMessage = " *SELAMAT! Poin Anda Sudah Mencapai 100 Poin!*\nAnda berhak mendapatkan *1x GRATIS CUCI* pada kunjungan berikutnya! Yuk, cuci kendaraan Anda lagi di tempat kami! ";
                } else {
                    $loyaltyMessage = " *Progress Poin Loyalitas Anda: {$progressPercent}%*\nKumpulkan *{$pointsNeeded} poin lagi* untuk mengklaim *GRATIS CUCI* pilihan Anda! Terus rawat kendaraan Anda bersama kami. ";
                }

                $message = " *STRUK PEMBAYARAN - SISI UTARA CAR WASH* \n"
                    . "----------------------------------------\n"
                    . " *No. Invoice:* `{$invoiceNumber}`\n"
                    . " *Tanggal:* " . date('d-m-Y H:i') . " WIB\n"
                    . " *Pelanggan:* {$savedMember->name}\n"
                    . " *Metode Bayar:* " . $waPaymentName . "\n"
                    . "----------------------------------------\n"
                    . "*DETAIL CUCI:*\n"
                    . $itemsList
                    . "----------------------------------------\n"
                    . " *Total Bayar:* *Rp " . number_format($total, 0, ',', '.') . "*\n"
                    . " *Dibayar:* Rp " . number_format($paid, 0, ',', '.') . "\n"
                    . " *Kembalian:* Rp " . number_format($transaction->change_amount, 0, ',', '.') . "\n"
                    . "----------------------------------------\n"
                    . " *POIN LOYALITAS HARIAN:*\n"
                    . "• Poin Didapat: *+{$earnedPoints} Poin*\n"
                    . "• Total Poin Sekarang: *{$savedMember->points} Poin*\n\n"
                    . $loyaltyMessage . "\n\n"
                    . " *Sisi Utara Car Wash Selabintana*\n"
                    . "_Kebersihan & Kenyamanan Kendaraan Anda Adalah Prioritas Kami! Sampai Jumpa Lagi!_ ";

                $waUrl = "https://wa.me/" . $targetPhone . "?text=" . urlencode($message);

                $this->dispatch('open-whatsapp', url: $waUrl);
                return;
            }

            // return redirect()->to(TransactionResource::getUrl('index'));

        } catch (\Exception $e) {
            DB::rollBack();
            Notification::make()->title('Gagal memproses transaksi: ' . $e->getMessage())->danger()->send();
        }
    }
}
