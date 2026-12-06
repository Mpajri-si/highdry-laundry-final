<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 30px; }
        table { width:100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border:1px solid #999; padding:6px; text-align:left; }
        .r { text-align:right; }
        @media print { .noprint { display:none; } }
    </style>
</head>
<body>
    <h2 style="margin-bottom:0">High&amp;Dry Laundry</h2>
    <p style="margin-top:2px">Nota Pembayaran: <b>{{ $order->payment?->receipt_number }}</b></p>
    <p>
        No. Pesanan: {{ $order->order_number }}<br>
        Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}<br>
        Pelanggan: {{ $order->customer->name }}
    </p>
    <table>
        <thead><tr><th>Layanan</th><th class="r">Jumlah</th><th class="r">Harga</th><th class="r">Subtotal</th></tr></thead>
        <tbody>
        @foreach ($order->items as $i)
            <tr>
                <td>{{ $i->service->name }}</td>
                <td class="r">{{ $i->quantity + 0 }} {{ $i->service->unit }}</td>
                <td class="r">Rp {{ number_format($i->unit_price, 0, ',', '.') }}</td>
                <td class="r">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
            <tr><td colspan="3" class="r">Diskon</td><td class="r">- Rp {{ number_format($order->discount, 0, ',', '.') }}</td></tr>
            <tr><td colspan="3" class="r"><b>Total</b></td><td class="r"><b>Rp {{ number_format($order->total, 0, ',', '.') }}</b></td></tr>
        </tbody>
    </table>
    <p>Status bayar: {{ $order->payment?->status === 'lunas' ? 'LUNAS' : 'BELUM LUNAS' }}</p>
    <button class="noprint" onclick="window.print()">Cetak / Simpan PDF</button>
</body>
</html>