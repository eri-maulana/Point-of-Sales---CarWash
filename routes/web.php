<?php
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/admin/transactions/export-pdf', function (Request $request) {
    $from = $request->query('from');
    $until = $request->query('until');

    $query = Transaction::with(['member', 'paymentMethod', 'cashier']);

    if ($from) {
        $query->whereDate('created_at', '>=', $from);
    }
    if ($until) {
        $query->whereDate('created_at', '<=', $until);
    }

    $transactions = $query->latest()->get();
    $totalOmset = $transactions->sum('total_amount');

    return view('exports.transactions-pdf', compact('transactions', 'totalOmset', 'from', 'until'));
})->name('transactions.pdf')->middleware(['web', 'auth']);
