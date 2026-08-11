<!DOCTYPE html>
<html>
<head>
    <title>Kloa POS - Kasir</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; background-color: #f4f7f6; color: #333; }
        h2, h3, h4 { margin-top: 0; color: #2c3e50; }
        a { color: #3498db; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
        hr { border: 0; height: 1px; background: #ddd; margin: 20px 0; }
        
        .container { display: flex; gap: 20px; align-items: flex-start; }
        .box { background: #fff; border: 1px solid #e0e0e0; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .left-panel { flex: 4; }
        .right-panel { flex: 6; }

        /* List Items UI */
        .item-list { list-style: none; padding: 0; margin: 0 0 20px 0; }
        .item-list li { display: flex; justify-content: space-between; align-items: center; padding: 10px; border-bottom: 1px solid #eee; }
        .item-list li:last-child { border-bottom: none; }
        .item-info { display: flex; flex-direction: column; }
        .item-name { font-weight: bold; }
        .item-price { color: #27ae60; font-size: 0.9em; }

        /* Tables & Forms */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #e0e0e0; padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; font-weight: bold; }
        input[type="number"], input[type="text"], select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box; }
        
        /* Buttons */
        button { cursor: pointer; border: none; border-radius: 4px; padding: 8px 12px; font-weight: bold; transition: 0.2s; }
        .btn-add { background: #3498db; color: white; }
        .btn-add:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; color: white; padding: 5px 10px; }
        .btn-danger:hover { background: #c0392b; }
        .btn-success { background: #2ecc71; color: white; width: 100%; padding: 15px; font-size: 16px; margin-top: 10px; }
        .btn-success:hover { background: #27ae60; }
        .btn-outline { background: transparent; border: 1px solid #3498db; color: #3498db; }

        /* Form Master Data */
        .master-form { background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #eee; }
        .master-form input { margin-bottom: 10px; }
        
        .alert { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <h2>Kloa POS - Bengkel Jaya Motor</h2>
    <div style="margin-bottom: 20px;">
        <a href="{{ route('pos.sales') }}">📊 Lihat Penjualan</a> &nbsp;|&nbsp; 
        <a href="{{ route('pos.report') }}">📈 Lihat Laporan</a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="container">
        <!-- Bagian Kiri: Pilih Item & Master Data -->
        <div class="box left-panel">
            <h3>Pilih Jasa</h3>
            <ul class="item-list">
                @foreach($services as $s)
                    <li>
                        <div class="item-info">
                            <span class="item-name">{{ $s->name }}</span>
                            <span class="item-price">Rp{{ number_format($s->price) }} (Komisi: {{ $s->commission_percentage }}%)</span>
                        </div>
                        <button class="btn-add" type="button" onclick="addItem('service', '{{ $s->id }}', '{{ $s->name }}', {{ $s->price }}, {{ $s->commission_percentage }})">+ Tambah</button>
                    </li>
                @endforeach
            </ul>

            <h3>Pilih Sparepart</h3>
            <ul class="item-list">
                @foreach($spareparts as $sp)
                    <li>
                        <div class="item-info">
                            <span class="item-name">{{ $sp->name }}</span>
                            <span class="item-price">Rp{{ number_format($sp->price) }} (Stok: {{ $sp->stock }})</span>
                        </div>
                        <button class="btn-add" type="button" onclick="addItem('spare_part', '{{ $sp->id }}', '{{ $sp->name }}', {{ $sp->price }}, 0)">+ Tambah</button>
                    </li>
                @endforeach
            </ul>

            <hr>
            
            <!-- Form Tambah Jasa Baru -->
            <div class="master-form">
                <h4>➕ Tambah Jasa Baru</h4>
                <form action="{{ route('pos.storeService') }}" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Jasa (ex: Repaint Body)" required>
                    <input type="number" name="price" placeholder="Harga Jasa" required>
                    <input type="number" name="commission_percentage" placeholder="Persentase Komisi (%)" required>
                    <button type="submit" class="btn-add" style="width: 100%;">Simpan Jasa</button>
                </form>
            </div>

            <!-- Form Tambah Sparepart Baru -->
            <div class="master-form">
                <h4>➕ Tambah Sparepart Baru</h4>
                <form action="{{ route('pos.storeSparepart') }}" method="POST">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Sparepart (ex: Oli Motul)" required>
                    <input type="number" name="price" placeholder="Harga Satuan" required>
                    <input type="number" name="stock" placeholder="Stok Awal" required>
                    <button type="submit" class="btn-add" style="width: 100%;">Simpan Sparepart</button>
                </form>
            </div>
        </div>

        <!-- Bagian Kanan: Keranjang & Checkout -->
        <div class="box right-panel">
            <h3>🛒 Keranjang & Checkout</h3>
            <form action="{{ route('pos.store') }}" method="POST" id="checkoutForm">
                @csrf
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th style="width: 70px;">Qty</th>
                            <th>Harga</th>
                            <th>Mekanik</th>
                            <th style="width: 60px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="cartTable">
                        <!-- Item keranjang masuk ke sini pakai JS -->
                    </tbody>
                </table>

                <div style="background: #f8f9fa; padding: 15px; border-radius: 4px; border: 1px solid #e0e0e0;">
                    <p style="display: flex; justify-content: space-between;">
                        <b>Subtotal: </b> 
                        <span>Rp <span id="subtotalText">0</span></span>
                    </p>
                    <input type="hidden" name="subtotal" id="subtotalInput" value="0">

                    <p style="display: flex; justify-content: space-between; align-items: center;">
                        <b>Diskon (Rp): </b> 
                        <input type="number" name="discount" id="discountInput" value="0" onchange="calculateTotal()" style="width: 150px;">
                    </p>
                    <hr>
                    <h3 style="display: flex; justify-content: space-between; color: #27ae60; margin: 0;">
                        <b>Grand Total: </b> 
                        <span>Rp <span id="grandTotalText">0</span></span>
                    </h3>
                </div>

                <hr>
                <h4>💳 Pembayaran</h4>
                <div id="paymentArea">
                    <div class="payment-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                        <select name="payments[0][method]" required style="flex: 1;">
                            <option value="tunai">Tunai</option>
                            <option value="qris">QRIS</option>
                            <option value="transfer_bank">Transfer Bank</option>
                            <option value="kartu_debit">Kartu Debit</option>
                        </select>
                        <input type="number" name="payments[0][amount]" placeholder="Nominal Bayar" required style="flex: 2;">
                    </div>
                </div>
                
                <button type="button" class="btn-outline" onclick="addPayment()" style="width: 100%; padding: 10px;">+ Split Payment (Tambah Metode Bayar)</button>
                
                <button type="submit" class="btn-success">Simpan Transaksi</button>
            </form>
        </div>
    </div>

    <script>
        let cart = [];
        let paymentIndex = 1;
        const mechanics = @json($mechanics);

        function addItem(type, id, name, price, commPct) {
            cart.push({ type, id, name, price, qty: 1, mechanic_id: '', commPct });
            renderCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        function updateQty(index, val) {
            cart[index].qty = val;
            renderCart();
        }

        function updateMechanic(index, val) {
            cart[index].mechanic_id = val;
        }

        function renderCart() {
            let html = '';
            let subtotal = 0;

            cart.forEach((item, index) => {
                subtotal += (item.price * item.qty);
                
                let mechanicSelect = '-';
                if(item.type === 'service') {
                    let options = '<option value="">-- Pilih Mekanik --</option>';
                    mechanics.forEach(m => {
                        let selected = m.id === item.mechanic_id ? 'selected' : '';
                        options += `<option value="${m.id}" ${selected}>${m.name}</option>`;
                    });
                    mechanicSelect = `<select name="items[${index}][mechanic_id]" onchange="updateMechanic(${index}, this.value)" required>${options}</select>`;
                }

                let commAmount = (item.price * item.qty) * (item.commPct / 100);

                html += `<tr>
                    <td>
                        <b>${item.name}</b>
                        <input type="hidden" name="items[${index}][type]" value="${item.type}">
                        <input type="hidden" name="items[${index}][id]" value="${item.id}">
                        <input type="hidden" name="items[${index}][name]" value="${item.name}">
                        <input type="hidden" name="items[${index}][price]" value="${item.price}">
                        <input type="hidden" name="items[${index}][commission_percentage]" value="${item.commPct}">
                        <input type="hidden" name="items[${index}][commission_amount]" value="${commAmount}">
                    </td>
                    <td><input type="number" name="items[${index}][qty]" value="${item.qty}" min="1" onchange="updateQty(${index}, this.value)"></td>
                    <td>Rp${item.price}</td>
                    <td>${mechanicSelect}</td>
                    <td style="text-align:center;"><button type="button" class="btn-danger" onclick="removeItem(${index})">X</button></td>
                </tr>`;
            });

            document.getElementById('cartTable').innerHTML = html;
            document.getElementById('subtotalText').innerText = subtotal.toLocaleString('id-ID');
            document.getElementById('subtotalInput').value = subtotal;
            calculateTotal();
        }

        function calculateTotal() {
            let subtotal = parseInt(document.getElementById('subtotalInput').value) || 0;
            let discount = parseInt(document.getElementById('discountInput').value) || 0;
            let grandTotal = subtotal - discount;
            document.getElementById('grandTotalText').innerText = grandTotal.toLocaleString('id-ID');
        }

        function addPayment() {
            let html = `<div class="payment-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                <select name="payments[${paymentIndex}][method]" required style="flex: 1;">
                    <option value="tunai">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer_bank">Transfer Bank</option>
                    <option value="kartu_debit">Kartu Debit</option>
                </select>
                <input type="number" name="payments[${paymentIndex}][amount]" placeholder="Nominal Bayar" required style="flex: 2;">
            </div>`;
            document.getElementById('paymentArea').insertAdjacentHTML('beforeend', html);
            paymentIndex++;
        }
    </script>
</body>
</html>