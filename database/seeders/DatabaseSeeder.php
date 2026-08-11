<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mechanic;
use App\Models\Service;
use App\Models\SparePart;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Payment;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Mekanik (Minimal 3)
        $mechanics = [
            ['id' => 'M001', 'name' => 'Budi', 'phone' => '081234567890'],
            ['id' => 'M002', 'name' => 'Agus', 'phone' => '081298765432'],
            ['id' => 'M003', 'name' => 'Joko', 'phone' => '081211223344'],
        ];
        foreach ($mechanics as $m) Mechanic::create($m);

        // 2. Data Jasa (Minimal 5, komisi beda-beda)
        $services = [
            ['id' => 'SR001', 'name' => 'Ganti Oli', 'price' => 50000, 'commission_percentage' => 10],
            ['id' => 'SR002', 'name' => 'Tune Up', 'price' => 150000, 'commission_percentage' => 20],
            ['id' => 'SR003', 'name' => 'Turun Mesin', 'price' => 500000, 'commission_percentage' => 25],
            ['id' => 'SR004', 'name' => 'Servis CVT', 'price' => 100000, 'commission_percentage' => 15],
            ['id' => 'SR005', 'name' => 'Kelistrikan', 'price' => 200000, 'commission_percentage' => 12],
        ];
        foreach ($services as $s) Service::create($s);

        // 3. Data Sparepart (Minimal 8)
        $spareparts = [
            ['id' => 'SP001', 'name' => 'Oli Federal 1L', 'price' => 65000, 'stock' => 50],
            ['id' => 'SP002', 'name' => 'Busi NGK', 'price' => 25000, 'stock' => 100],
            ['id' => 'SP003', 'name' => 'Kampas Rem Depan', 'price' => 45000, 'stock' => 30],
            ['id' => 'SP004', 'name' => 'V-Belt', 'price' => 120000, 'stock' => 20],
            ['id' => 'SP005', 'name' => 'Roller Set', 'price' => 75000, 'stock' => 25],
            ['id' => 'SP006', 'name' => 'Filter Udara', 'price' => 35000, 'stock' => 40],
            ['id' => 'SP007', 'name' => 'Oli Gardan', 'price' => 20000, 'stock' => 60],
            ['id' => 'SP008', 'name' => 'Aki Kering', 'price' => 250000, 'stock' => 10],
        ];
        foreach ($spareparts as $sp) SparePart::create($sp);

        // 4. Bikin 10 Transaksi Skenario Rumit
        $transactionsData = [
            // TR001: Standar Lunas Cash
            ['id' => 'TR001', 'discount' => 0, 'status' => 'paid', 'items' => [
                ['type' => 'service', 'item_id' => 'SR001', 'qty' => 1, 'mechanic_id' => 'M001'],
                ['type' => 'spare_part', 'item_id' => 'SP001', 'qty' => 1, 'mechanic_id' => null],
            ], 'payments' => [['method' => 'tunai', 'amount' => 115000]]],

            // TR002: Multi Mekanik + Split Payment (QRIS & Tunai)
            ['id' => 'TR002', 'discount' => 0, 'status' => 'paid', 'items' => [
                ['type' => 'service', 'item_id' => 'SR002', 'qty' => 1, 'mechanic_id' => 'M001'],
                ['type' => 'service', 'item_id' => 'SR004', 'qty' => 1, 'mechanic_id' => 'M002'],
            ], 'payments' => [['method' => 'tunai', 'amount' => 100000], ['method' => 'qris', 'amount' => 150000]]],

            // TR003: Ada Diskon Besar
            ['id' => 'TR003', 'discount' => 25000, 'status' => 'paid', 'items' => [
                ['type' => 'service', 'item_id' => 'SR003', 'qty' => 1, 'mechanic_id' => 'M003'],
                ['type' => 'spare_part', 'item_id' => 'SP008', 'qty' => 1, 'mechanic_id' => null],
            ], 'payments' => [['method' => 'transfer_bank', 'amount' => 725000]]],

            // TR004: Pembayaran Parsial (DP)
            ['id' => 'TR004', 'discount' => 0, 'status' => 'partial', 'items' => [
                ['type' => 'service', 'item_id' => 'SR003', 'qty' => 1, 'mechanic_id' => 'M002'],
            ], 'payments' => [['method' => 'tunai', 'amount' => 200000]]], // Total 500k, baru bayar 200k

            // TR005: 3 Mekanik Keroyokan di 3 Jasa Berbeda
            ['id' => 'TR005', 'discount' => 0, 'status' => 'paid', 'items' => [
                ['type' => 'service', 'item_id' => 'SR001', 'qty' => 1, 'mechanic_id' => 'M001'],
                ['type' => 'service', 'item_id' => 'SR004', 'qty' => 1, 'mechanic_id' => 'M002'],
                ['type' => 'service', 'item_id' => 'SR005', 'qty' => 1, 'mechanic_id' => 'M003'],
            ], 'payments' => [['method' => 'kartu_debit', 'amount' => 350000]]],

            // TR006: Hanya Beli Sparepart
            ['id' => 'TR006', 'discount' => 0, 'status' => 'paid', 'items' => [
                ['type' => 'spare_part', 'item_id' => 'SP002', 'qty' => 2, 'mechanic_id' => null],
                ['type' => 'spare_part', 'item_id' => 'SP003', 'qty' => 1, 'mechanic_id' => null],
            ], 'payments' => [['method' => 'qris', 'amount' => 95000]]],

            // TR007: Diskon + Split Payment
            ['id' => 'TR007', 'discount' => 15000, 'status' => 'paid', 'items' => [
                ['type' => 'service', 'item_id' => 'SR002', 'qty' => 1, 'mechanic_id' => 'M001'],
                ['type' => 'spare_part', 'item_id' => 'SP004', 'qty' => 1, 'mechanic_id' => null],
            ], 'payments' => [['method' => 'tunai', 'amount' => 55000], ['method' => 'qris', 'amount' => 200000]]],

            // TR008: Belum Dibayar Sama Sekali (Unpaid)
            ['id' => 'TR008', 'discount' => 0, 'status' => 'unpaid', 'items' => [
                ['type' => 'service', 'item_id' => 'SR005', 'qty' => 1, 'mechanic_id' => 'M003'],
            ], 'payments' => []],

            // TR009: Jasa + Banyak Sparepart
            ['id' => 'TR009', 'discount' => 5000, 'status' => 'paid', 'items' => [
                ['type' => 'service', 'item_id' => 'SR001', 'qty' => 1, 'mechanic_id' => 'M002'],
                ['type' => 'spare_part', 'item_id' => 'SP001', 'qty' => 1, 'mechanic_id' => null],
                ['type' => 'spare_part', 'item_id' => 'SP007', 'qty' => 1, 'mechanic_id' => null],
            ], 'payments' => [['method' => 'tunai', 'amount' => 130000]]],

            // TR010: Super Kompleks (Multi Jasa, Multi Mekanik, Multi Parts, Diskon, Split Payment)
            ['id' => 'TR010', 'discount' => 30000, 'status' => 'paid', 'items' => [
                ['type' => 'service', 'item_id' => 'SR002', 'qty' => 1, 'mechanic_id' => 'M001'],
                ['type' => 'service', 'item_id' => 'SR004', 'qty' => 1, 'mechanic_id' => 'M002'],
                ['type' => 'spare_part', 'item_id' => 'SP005', 'qty' => 1, 'mechanic_id' => null],
                ['type' => 'spare_part', 'item_id' => 'SP006', 'qty' => 1, 'mechanic_id' => null],
            ], 'payments' => [['method' => 'transfer_bank', 'amount' => 150000], ['method' => 'tunai', 'amount' => 180000]]],
        ];

        // Looping untuk eksekusi transaksi ke database
        foreach ($transactionsData as $i => $trx) {
            $subtotal = 0;
            $detailPayload = [];

            // Kalkulasi detail items
            foreach ($trx['items'] as $j => $item) {
                $detailId = 'TD' . str_pad($i + 1, 3, '0', STR_PAD_LEFT) . $j;
                
                if ($item['type'] === 'service') {
                    $master = Service::find($item['item_id']);
                    $price = $master->price;
                    $commPct = $master->commission_percentage;
                    $commAmt = ($price * $item['qty']) * ($commPct / 100);
                } else {
                    $master = SparePart::find($item['item_id']);
                    $price = $master->price;
                    $commPct = 0;
                    $commAmt = 0;
                }

                $subtotal += ($price * $item['qty']);

                $detailPayload[] = [
                    'id' => $detailId,
                    'transaction_id' => $trx['id'],
                    'item_type' => $item['type'],
                    'item_id' => $item['item_id'],
                    'item_name' => $master->name,
                    'price' => $price,
                    'quantity' => $item['qty'],
                    'mechanic_id' => $item['mechanic_id'],
                    'commission_percentage' => $commPct,
                    'commission_amount' => $commAmt,
                ];
            }

            $grandTotal = $subtotal - $trx['discount'];

            // Simpan Header Transaksi
            Transaction::create([
                'id' => $trx['id'],
                'invoice_number' => 'INV-202608-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'customer_name' => 'Pelanggan ' . ($i + 1),
                'subtotal' => $subtotal,
                'discount' => $trx['discount'],
                'grand_total' => $grandTotal,
                'status' => $trx['status'],
            ]);

            // Simpan Detail
            foreach ($detailPayload as $dp) {
                TransactionDetail::create($dp);
            }

            // Simpan Pembayaran
            foreach ($trx['payments'] as $k => $pay) {
                Payment::create([
                    'id' => 'PY' . str_pad($i + 1, 3, '0', STR_PAD_LEFT) . $k,
                    'transaction_id' => $trx['id'],
                    'payment_method' => $pay['method'],
                    'amount' => $pay['amount'],
                ]);
            }
        }
    }
}