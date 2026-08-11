<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mechanic;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PosController extends Controller
{
    // 1. Tampilkan Halaman Kasir (POS)
    public function index()
    {
        $mechanics = Mechanic::all();
        $services = Service::all();
        $spareparts = SparePart::all();
        return view('pos.index', compact('mechanics', 'services', 'spareparts'));
    }

    // 2. Proses Checkout
    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            // Generate ID Transaksi
            $lastTrx = Transaction::orderBy('id', 'desc')->first();
            $nextId = $lastTrx ? intval(substr($lastTrx->id, 2)) + 1 : 1;
            $trxId = 'TR' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
            $invNum = 'INV-' . date('Ym') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            $subtotal = $request->subtotal;
            $discount = $request->discount ?? 0;
            $grandTotal = $subtotal - $discount;

            // Hitung total bayar
            $totalBayar = 0;
            if ($request->has('payments')) {
                foreach ($request->payments as $pay) {
                    $totalBayar += $pay['amount'];
                }
            }

            // Tentukan Status
            $status = 'unpaid';
            if ($totalBayar > 0 && $totalBayar < $grandTotal) {
                $status = 'partial';
            } elseif ($totalBayar >= $grandTotal) {
                $status = 'paid';
            }

            // Simpan Transaksi
            Transaction::create([
                'id' => $trxId,
                'invoice_number' => $invNum,
                'customer_name' => $request->customer_name ?? 'Pelanggan Umum',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'status' => $status,
            ]);

            // Simpan Detail Keranjang
            if ($request->has('items')) {
                foreach ($request->items as $i => $item) {
                    $detailId = 'TD' . str_pad($nextId, 3, '0', STR_PAD_LEFT) . $i;
                    
                    TransactionDetail::create([
                        'id' => $detailId,
                        'transaction_id' => $trxId,
                        'item_type' => $item['type'],
                        'item_id' => $item['id'],
                        'item_name' => $item['name'],
                        'price' => $item['price'],
                        'quantity' => $item['qty'],
                        'mechanic_id' => $item['mechanic_id'] ?? null,
                        'commission_percentage' => $item['commission_percentage'] ?? 0,
                        'commission_amount' => $item['commission_amount'] ?? 0,
                    ]);
                }
            }

            // Simpan Metode Pembayaran
            if ($request->has('payments')) {
                foreach ($request->payments as $k => $pay) {
                    Payment::create([
                        'id' => 'PY' . str_pad($nextId, 3, '0', STR_PAD_LEFT) . $k,
                        'transaction_id' => $trxId,
                        'payment_method' => $pay['method'],
                        'amount' => $pay['amount'],
                    ]);
                }
            }
        });

        return redirect()->route('pos.sales')->with('success', 'Transaksi berhasil disimpan!');
    }

    // 3. Tampilkan List Penjualan
    public function sales(Request $request)
    {
        $query = Transaction::with(['details', 'payments'])->orderBy('created_at', 'desc');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $transactions = $query->get();
        return view('pos.sales', compact('transactions'));
    }

    // 4. Tampilkan Laporan Akhir Bulan
    public function report(Request $request)
    {
        // Default ke bulan ini jika tidak ada filter
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::now()->startOfMonth();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfMonth();

        // Rekap Komisi Mekanik (hanya dari transaksi lunas - sesuai asumsi Bagian A)
        $mechanicCommissions = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->join('mechanics', 'transaction_details.mechanic_id', '=', 'mechanics.id')
            ->where('transactions.status', 'paid') // Hanya yang lunas
            ->whereBetween('transactions.created_at', [$startDate, $endDate])
            ->select('mechanics.name', DB::raw('SUM(transaction_details.commission_amount) as total_commission'))
            ->groupBy('mechanics.name')
            ->get();

        // Rekap Uang Masuk per Metode Pembayaran
        $paymentMethods = DB::table('payments')
            ->whereBetween('paid_at', [$startDate, $endDate])
            ->select('payment_method', DB::raw('SUM(amount) as total_amount'))
            ->groupBy('payment_method')
            ->get();

        return view('pos.report', compact('mechanicCommissions', 'paymentMethods', 'startDate', 'endDate'));
    }

        // Hapus Transaksi
        public function destroy($id)
        {
            DB::transaction(function () use ($id) {
                // Hapus detail item dan history bayar dulu (biar relasi data aman)
                TransactionDetail::where('transaction_id', $id)->delete();
                Payment::where('transaction_id', $id)->delete();
                
                // Baru hapus transaksi utamanya
                Transaction::where('id', $id)->delete();
            });

            return redirect()->route('pos.sales');
    }

        // 6. Simpan Jasa Baru
    public function storeService(Request $request)
    {
        $last = Service::orderBy('id', 'desc')->first();
        $nextId = $last ? intval(substr($last->id, 2)) + 1 : 1;
        $newId = 'SR' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        Service::create([
            'id' => $newId,
            'name' => $request->name,
            'price' => $request->price,
            'commission_percentage' => $request->commission_percentage
        ]);

        return redirect()->back()->with('success', 'Jasa baru berhasil ditambahkan!');
    }

    // 7. Simpan Sparepart Baru
    public function storeSparepart(Request $request)
    {
        $last = SparePart::orderBy('id', 'desc')->first();
        $nextId = $last ? intval(substr($last->id, 2)) + 1 : 1;
        $newId = 'SP' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        SparePart::create([
            'id' => $newId,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock ?? 0
        ]);

        return redirect()->back()->with('success', 'Sparepart baru berhasil ditambahkan!');
    }
}