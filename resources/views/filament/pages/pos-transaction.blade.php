<x-filament-panels::page>
    <!-- Tambahan style responsif khusus layar seluler (Mobile) -->
    <style>
        .pos-container {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            flex-direction: column; /* Default mobile: bertumpuk ke bawah */
        }
        .pos-services-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr)); /* Default mobile: 2 kolom ringkas */
            gap: 10px;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 4px;
        }
        .pos-service-desc {
            display: none; /* Sembunyikan deskripsi panjang di HP agar tidak terpotong */
        }

        /* Tampilan Layar Komputer / Desktop */
        @media (min-width: 1024px) {
            .pos-container {
                flex-direction: row; /* Desktop: Berdampingan Kiri & Kanan */
            }
            .pos-services-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr)); /* Desktop: 3 kolom */
                gap: 12px;
            }
            .pos-service-desc {
                display: block; /* Tampilkan deskripsi di Desktop */
            }
        }
    </style>

    <div class="pos-container">

        <!-- ========================================== -->
        <!-- KOLOM KIRI: Member & Pilihan Layanan Cuci  -->
        <!-- ========================================== -->
        <div style="flex: 2; width: 100%; display: flex; flex-direction: column; gap: 20px;">

            <!-- Box Cari Member -->
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #e5e7eb;">
                <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 10px; color: #374151;">1. Cari Pelanggan / Member</h3>
                <input type="text" wire:model.live.debounce.300ms="searchPhone" placeholder="Masukkan No. HP / WhatsApp member..." style="width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 10px; font-size: 14px;">

                @if($member)
                <div style="margin-top: 12px; padding: 12px; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong style="color: #065f46; font-size: 14px;">{{ $member->name }}</strong>
                            <span style="display: block; font-size: 12px; color: #047857;">Poin Aktif: <strong>{{ $member->points }} Poin</strong></span>
                        </div>
                        <span style="background: #d1fae5; color: #065f46; font-size: 11px; font-weight: 600; padding: 4px 8px; border-radius: 20px;">Member Terdaftar</span>
                    </div>

                    <!-- Opsi Penukaran Poin Berdasarkan Riwayat Dominan -->
                    @if($member->points >= 100)
                    @php
                    $dominant = $this->dominantVehicleType;
                    $limitText = ($dominant === 'motor') ? '< Rp 20.000' : '< Rp 50.000' ;
                    @endphp
                    <div style="border-top: 1px dashed #a7f3d0; padding-top: 8px; display: flex; flex-direction: column; gap: 6px;">
                        <div style="font-size: 11px; color: #047857; background: #d1fae5; padding: 4px 8px; border-radius: 4px;">
                            📊 Riwayat Dominan: <b>{{ strtoupper($dominant) }}</b> (Gratis layanan {{ $dominant }} {{ $limitText }})
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" wire:model.live="usePoints" id="usePointsCheckbox" style="width: 16px; height: 16px; accent-color: #059669; cursor: pointer;">
                            <label for="usePointsCheckbox" style="font-size: 12px; color: #065f46; font-weight: 600; cursor: pointer;">
                                Tukar 100 Poin (Gratis 1 Layanan {{ ucfirst($dominant) }} {{ $limitText }})
                            </label>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>

            <!-- Box Pilih Layanan Cuci dengan Tabs Filter -->
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #e5e7eb;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
                    <h3 style="font-size: 15px; font-weight: 600; color: #374151; margin: 0;">2. Pilih Layanan Cuci</h3>

                    <!-- Tombol Tabs Filter Jenis Kendaraan -->
                    <div style="display: flex; background: #f3f4f6; padding: 3px; border-radius: 8px; gap: 4px;">
                        <button type="button" wire:click="$set('selectedTab', 'all')" style="padding: 6px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; border: none; cursor: pointer; background: {{ $selectedTab == 'all' ? '#059669' : 'transparent' }}; color: {{ $selectedTab == 'all' ? 'white' : '#4b5563' }}; transition: all 0.2s;">
                            Semua
                        </button>
                        <button type="button" wire:click="$set('selectedTab', 'mobil')" style="padding: 6px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; border: none; cursor: pointer; background: {{ $selectedTab == 'mobil' ? '#059669' : 'transparent' }}; color: {{ $selectedTab == 'mobil' ? 'white' : '#4b5563' }}; transition: all 0.2s;">
                            Mobil
                        </button>
                        <button type="button" wire:click="$set('selectedTab', 'motor')" style="padding: 6px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; border: none; cursor: pointer; background: {{ $selectedTab == 'motor' ? '#059669' : 'transparent' }}; color: {{ $selectedTab == 'motor' ? 'white' : '#4b5563' }}; transition: all 0.2s;">
                            Motor
                        </button>
                    </div>
                </div>

                <!-- Grid Kartu Layanan (Responsif: 2 Kolom di HP, 3 Kolom di Laptop) -->
                <div class="pos-services-grid">
                    @forelse($this->services as $service)
                    <div wire:click="addToCart({{ $service->id }})" style="position: relative; overflow: hidden; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; cursor: pointer; transition: all 0.2s; display: flex; flex-direction: column; justify-content: space-between;" onmouseover="this.style.borderColor='#059669'; this.style.background='#ecfdf5';" onmouseout="this.style.borderColor='#e5e7eb'; this.style.background='#f9fafb';">

                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px; gap: 4px;">
                                <h4 style="font-weight: 600; font-size: 13px; color: #1f2937; margin: 0; line-height: 1.3;">{{ $service->name }}</h4>
                                <span style="font-size: 9px; font-weight: bold; padding: 2px 5px; border-radius: 4px; background-color: {{ $service->type == 'mobil' ? '#dbeafe' : '#fae8ff' }}; color: {{ $service->type == 'mobil' ? '#1e40af' : '#86198f' }}; white-space: nowrap;">
                                    {{ strtoupper($service->type) }}
                                </span>
                            </div>
                            @if($service->description)
                            <!-- Class pos-service-desc disembunyikan otomatis di HP -->
                            <p class="pos-service-desc" style="font-size: 12px; color: #6b7280; margin: 0; line-height: 1.4;">{{ $service->description }}</p>
                            @endif
                        </div>
                        <div style="position: relative; z-index: 10; margin-top: 10px; display: flex; justify-content: space-between; align-items: center; gap: 4px;">
                            <span style="font-weight: 700; font-size: 12px; color: #059669;">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                            <span style="font-size: 10px; background: #059669; color: white; padding: 3px 8px; border-radius: 6px; font-weight: 500;">+ Pilih</span>
                        </div>
                    </div>
                    @empty
                    <div style="grid-column: span 2; text-align: center; padding: 30px; color: #9ca3af; font-size: 13px;">
                        Belum ada data layanan untuk kategori ini.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- KOLOM KANAN: Keranjang & Metode Pembayaran -->
        <!-- ========================================== -->
        <div style="flex: 1; width: 100%; min-width: 280px;">
            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border: 1px solid #e5e7eb;">
                <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 15px; color: #374151;">3. Keranjang Transaksi</h3>

                <!-- Daftar Item di Keranjang -->
                <div style="display: flex; flex-direction: column; gap: 10px; max-height: 220px; overflow-y: auto; margin-bottom: 15px;">
                    @forelse($cart as $index => $item)
                    <div style="display: flex; justify-content: space-between; align-items: center; background: #f9fafb; padding: 10px; border-radius: 8px; border: 1px solid #e5e7eb;">
                        <div>
                            <h4 style="font-size: 13px; font-weight: 600; color: #1f2937; margin: 0;">{{ $item['name'] }}</h4>
                            <span style="font-size: 11px; color: #6b7280;">Rp {{ number_format($item['price'], 0, ',', '.') }} × {{ $item['quantity'] }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 13px; font-weight: bold; color: #059669;">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            <button type="button" wire:click="removeFromCart({{ $index }})" style="background: #fee2e2; color: #dc2626; border: none; border-radius: 4px; width: 22px; height: 22px; cursor: pointer; font-size: 12px; font-weight: bold;">×</button>
                        </div>
                    </div>
                    @empty
                    <p style="text-align: center; color: #9ca3af; font-size: 13px; padding: 20px 0;">Keranjang masih kosong.</p>
                    @endforelse
                </div>

                <!-- Bagian Total & Pembayaran -->
                <div style="border-top: 1px solid #e5e7eb; padding-top: 15px; display: flex; flex-direction: column; gap: 12px;">
                    <div style="display: flex; justify-content: space-between; font-size: 15px; font-weight: bold; color: #1f2937;">
                        <span>Total Pembayaran:</span>
                        <span style="color: #059669; font-size: 17px;">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                    </div>

                    <!-- Pilihan Metode Pembayaran -->
                    <div style="background: white; padding: 15px; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #e5e7eb; margin-bottom: 5px;">
                        <label style="display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px;">Pilih Metode Pembayaran</label>

                        <select wire:model.live="paymentMethod" style="width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 10px 12px; font-size: 14px; background-color: #fff; font-weight: 500; color: #1f2937;">
                            <option value="cash">Tunai (Cash)</option>
                            @foreach($this->activePaymentMethods as $method)
                            <option value="{{ $method->id }}">{{ $method->name }} ({{ strtoupper($method->type) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- KONDISI TAMPILAN BERDASARKAN METODE YANG DIPILIH -->
                    @if($paymentMethod === 'cash')
                    <div>
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #4b5563; margin-bottom: 4px;">Uang Tunai Diterima (Rp)</label>
                        <input type="number" wire:model.live="paidAmount" placeholder="0" style="width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 8px 10px; font-size: 14px; font-weight: bold;">
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; background: #f9fafb; padding: 10px; border-radius: 8px; border: 1px solid #e5e7eb;">
                        <span style="color: #4b5563; font-weight: 500;">Uang Kembalian:</span>
                        <strong style="color: #2563eb;">Rp {{ number_format($this->change, 0, ',', '.') }}</strong>
                    </div>
                    @else
                    @php
                    $selectedMethod = $this->activePaymentMethods->where('id', $paymentMethod)->first();
                    @endphp

                    @if($selectedMethod)
                    <div style="background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; text-align: center;">
                        <p style="font-size: 13px; font-weight: bold; color: #334155; margin-bottom: 6px;">{{ $selectedMethod->name }}</p>

                        @if($selectedMethod->type === 'qris' && $selectedMethod->image_path)
                        <img src="{{ asset('storage/' . $selectedMethod->image_path) }}" alt="QRIS" style="width: 150px; height: 150px; margin: 0 auto; display: block; border-radius: 6px; border: 1px solid #cbd5e1;">
                        @endif

                        @if($selectedMethod->account_number)
                        <p style="font-size: 12px; color: #1e293b; margin-top: 6px;">No. Rekening: <b>{{ $selectedMethod->account_number }}</b></p>
                        @endif

                        @if($selectedMethod->account_name)
                        <p style="font-size: 11px; color: #64748b;">a.n {{ $selectedMethod->account_name }}</p>
                        @endif
                    </div>
                    @endif
                    @endif

                    <!-- INFO POIN MEMBER -->
                    @if($member)
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; background: #ecfdf5; padding: 8px 10px; border-radius: 8px; border: 1px solid #a7f3d0; color: #065f46;">
                        <span>Poin Loyalitas Transaksi Ini:</span>
                        <strong>+10 Poin</strong>
                    </div>
                    @endif

                    <!-- TOMBOL PROSES PEMBAYARAN -->
                    <button type="button" wire:click="processCheckout" style="width: 100%; padding: 12px; background: #059669; color: white; font-weight: bold; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; box-shadow: 0 2px 4px rgba(5,150,105,0.2);">
                        Proses Pembayaran & Selesai
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Script untuk mendengarkan event dan membuka tab baru WA -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('open-whatsapp', (event) => {
                if (event.url) {
                    window.open(event.url, '_blank');
                }
            });
        });
    </script>
</x-filament-panels::page>