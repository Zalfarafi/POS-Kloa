<!DOCTYPE html>
<html>
<head>
    <title>Kloa POS - Laporan</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; background-color: #f4f7f6; color: #333; }
        h2, h3 { margin-top: 0; color: #2c3e50; }
        a { color: #3498db; text-decoration: none; font-weight: bold; margin-right: 15px; }
        a:hover { text-decoration: underline; }
        hr { border: 0; height: 1px; background: #ddd; margin: 20px 0; }
        
        .box { background: #fff; border: 1px solid #e0e0e0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .grid-container { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        /* Filter Form */
        .filter-form { display: flex; gap: 15px; align-items: flex-end; }
        .filter-group { display: flex; flex-direction: column; }
        .filter-group label { font-size: 0.9em; font-weight: bold; margin-bottom: 5px; color: #555; }
        input[type="date"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; outline: none; }
        
        /* Tables */
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e0e0e0; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; color: #2c3e50; }
        tr:nth-child(even) { background-color: #fdfdfd; }
        td.amount { font-weight: bold; color: #27ae60; text-align: right; }
        
        button { cursor: pointer; border: none; border-radius: 4px; padding: 8px 15px; font-weight: bold; transition: 0.2s; }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        
        .period-text { background: #e8f4f8; color: #2980b9; padding: 10px; border-radius: 4px; display: inline-block; margin-bottom: 20px; border: 1px solid #bce8f1; font-weight: bold; }
    </style>
</head>
<body>
    <h2>📈 Laporan Akhir Bulan</h2>
    <div style="margin-bottom: 20px;">
        <a href="{{ route('pos.index') }}">⬅️ Kembali ke Kasir</a>
        <a href="{{ route('pos.sales') }}">📊 Lihat Penjualan</a>
    </div>
    
    <div class="box">
        <form method="GET" action="{{ route('pos.report') }}" class="filter-form">
            <div class="filter-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}">
            </div>
            <button type="submit" class="btn-primary">🔍 Filter Data</button>
            <a href="{{ route('pos.report') }}" style="margin: 0; padding: 8px 15px; background: #95a5a6; color: white; border-radius: 4px;">Reset</a>
        </form>
    </div>

    <div class="period-text">
        📅 Periode Laporan: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
    </div>

    <div class="grid-container">
        <!-- Tabel Komisi Mekanik -->
        <div class="box">
            <h3>👨‍🔧 Rekap Komisi Mekanik</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama Mekanik</th>
                        <th style="text-align: right;">Total Komisi Cair</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mechanicCommissions as $mc)
                    <tr>
                        <td>{{ $mc->name }}</td>
                        <td class="amount">Rp{{ number_format($mc->total_commission, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" style="text-align: center; color: #7f8c8d;">Tidak ada data komisi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tabel Uang Masuk -->
        <div class="box">
            <h3>💰 Rekap Uang Masuk per Metode</h3>
            <table>
                <thead>
                    <tr>
                        <th>Metode Pembayaran</th>
                        <th style="text-align: right;">Total Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paymentMethods as $pm)
                    <tr>
                        <td>{{ strtoupper(str_replace('_', ' ', $pm->payment_method)) }}</td>
                        <td class="amount">Rp{{ number_format($pm->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" style="text-align: center; color: #7f8c8d;">Tidak ada data pembayaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>