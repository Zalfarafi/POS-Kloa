<!DOCTYPE html>
<html>
<head>
    <title>Kloa POS - List Penjualan</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; background-color: #f4f7f6; color: #333; }
        h2 { margin-top: 0; color: #2c3e50; }
        a { color: #3498db; text-decoration: none; font-weight: bold; margin-right: 15px; }
        a:hover { text-decoration: underline; }
        hr { border: 0; height: 1px; background: #ddd; margin: 20px 0; }
        
        .box { background: #fff; border: 1px solid #e0e0e0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; }
        
        /* Filter Form */
        .filter-form { display: flex; gap: 15px; align-items: flex-end; }
        .filter-group { display: flex; flex-direction: column; }
        .filter-group label { font-size: 0.9em; font-weight: bold; margin-bottom: 5px; color: #555; }
        input[type="date"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; outline: none; }
        
        /* Tables */
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e0e0e0; padding: 12px; text-align: left; vertical-align: top; }
        th { background-color: #f8f9fa; font-weight: bold; color: #2c3e50; }
        tr:nth-child(even) { background-color: #fdfdfd; }
        
        /* Badges & Buttons */
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.8em; font-weight: bold; color: white; display: inline-block; }
        .bg-green { background-color: #27ae60; }
        .bg-orange { background-color: #f39c12; }
        .bg-red { background-color: #e74c3c; }
        
        button { cursor: pointer; border: none; border-radius: 4px; padding: 8px 15px; font-weight: bold; transition: 0.2s; }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; color: white; }
        .btn-danger:hover { background: #c0392b; }
        
        ul { margin: 0; padding-left: 20px; font-size: 0.9em; }
    </style>
</head>
<body>
    <h2>📋 List Penjualan</h2>
    <div style="margin-bottom: 20px;">
        <a href="{{ route('pos.index') }}">⬅️ Kembali ke Kasir</a>
        <a href="{{ route('pos.report') }}">📈 Lihat Laporan</a>
    </div>
    
    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <div class="box">
        <form method="GET" action="{{ route('pos.sales') }}" class="filter-form">
            <div class="filter-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}">
            </div>
            <button type="submit" class="btn-primary">🔍 Filter</button>
            <a href="{{ route('pos.sales') }}" style="margin: 0; padding: 8px 15px; background: #95a5a6; color: white; border-radius: 4px;">Reset</a>
        </form>
    </div>

    <div class="box" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>ID / Tanggal</th>
                    <th>Subtotal</th>
                    <th>Diskon</th>
                    <th>Grand Total</th>
                    <th>Status</th>
                    <th>Detail Item</th>
                    <th>Pembayaran</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td>
                        <b>{{ $trx->id }}</b><br>
                        <span style="color: #7f8c8d; font-size: 0.85em;">{{ \Carbon\Carbon::parse($trx->created_at)->format('d M Y, H:i') }}</span>
                    </td>
                    <td>Rp{{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                    <td style="color: #e74c3c;">Rp{{ number_format($trx->discount, 0, ',', '.') }}</td>
                    <td style="font-weight: bold; color: #27ae60;">Rp{{ number_format($trx->grand_total, 0, ',', '.') }}</td>
                    <td>
                        @php
                            $badgeColor = $trx->status == 'paid' ? 'bg-green' : ($trx->status == 'partial' ? 'bg-orange' : 'bg-red');
                        @endphp
                        <span class="badge {{ $badgeColor }}">{{ strtoupper($trx->status) }}</span>
                    </td>
                    <td>
                        <ul>
                        @foreach($trx->details as $d)
                            <li>{{ $d->item_name }} (x{{ $d->quantity }})</li>
                        @endforeach
                        </ul>
                    </td>
                    <td>
                        <ul>
                        @foreach($trx->payments as $p)
                            <li>{{ strtoupper(str_replace('_', ' ', $p->payment_method)) }}: Rp{{ number_format($p->amount, 0, ',', '.') }}</li>
                        @endforeach
                        </ul>
                    </td>
                    <td style="text-align: center;">
                        <form action="{{ route('pos.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus transaksi ini secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: #7f8c8d; padding: 20px;">Belum ada data transaksi untuk periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>