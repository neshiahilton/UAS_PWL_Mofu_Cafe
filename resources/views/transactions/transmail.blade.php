<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Struk Pembelian Mofu Cafe</title>
    <style>
        /* Gaya dasar */
        body {
            font-family: Arial, sans-serif;
            background-color: #e0f2f7; /* Latar belakang biru Mofu */
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #d0e6ed;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        
        /* Header */
        .header {
            border-bottom: 1px solid #d0e6ed;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #303f56; /* Teks gelap Mofu */
            margin: 0 0 5px 0;
        }
        .subtitle {
            font-size: 14px;
            color: #5a7d9a; /* Teks biru Mofu */
            margin: 0;
        }

        /* Info Detail (menggunakan tabel agar aman di email) */
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-label {
            font-size: 12px;
            font-weight: bold;
            color: #5a7d9a;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .info-value {
            font-size: 16px;
            color: #303f56;
        }
        
        /* Tabel Item */
        .items-title {
            font-size: 18px;
            font-weight: bold;
            color: #303f56;
            margin-bottom: 15px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .items-table th, .items-table td {
            padding: 12px;
            border-bottom: 1px solid #d0e6ed;
            text-align: left;
        }
        .items-table th {
            background-color: #7096b6; /* Latar header tabel biru Mofu */
            color: white;
            font-size: 12px;
            text-transform: uppercase;
        }
        .items-table .text-end {
            text-align: right;
        }
        
        /* Total */
        .total-row td {
            border-bottom: none;
            padding-top: 15px;
            font-weight: bold;
        }
        .grand-total {
            font-size: 22px;
            color: #2ECC71; /* Hijau */
        }

        /* Footer Email */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #5a7d9a;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header Halaman --}}
        <div class="header">
            <h3 class="title">Struk Transaksi #{{ $transaksi->id }}</h3>
            <p class="subtitle">Tanggal: {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d F Y, H:i') }}</p>
        </div>

        {{-- Info Header Transaksi --}}
        <table class="info-table" role="presentation" border="0" cellpadding="0" cellspacing="0">
            <tr>
                <td style="padding-right: 10px;">
                    <p class="info-label">Kasir</p>
                    <p class="info-value">{{ $transaksi->nama_kasir }}</p>
                </td>
                <td style="padding-left: 10px;">
                    <p class="info-label">Pembeli</p>
                    <p class="info-value">{{ $transaksi->nama_pembeli ?? '-' }}</p>
                </td>
            </tr>
            <tr>
                <td style="padding-right: 10px;">
                    <p class="info-label">Email Pembeli</p>
                    <p class="info-value">{{ $transaksi->email_pembeli ?? '-' }}</p>
                </td>
                <td style="padding-left: 10px;">
                    <p class="info-label">Metode Pembayaran</p>
                    <p class="info-value">{{ $transaksi->metode_pembayaran }}</p>
                </td>
            </tr>
        </table>
        
        <hr style="border: 0; border-top: 1px solid #d0e6ed;">

        {{-- Tabel Item yang Dibeli --}}
        <h5 class="items-title">Item yang Dibeli</h5>
        <table class="items-table" role="presentation" border="0" cellpadding="0" cellspacing="0">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $detail)
                <tr>
                    <td>{{ $detail->product->title ?? 'N/A' }}</td>
                    <td>{{ $detail->jumlah_pembelian }}</td>
                    <td>Rp {{ number_format($detail->product->price ?? 0, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($detail->subtotal_harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-end" style="font-size: 18px;">Grand Total:</td>
                    <td class="text-end grand-total">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- Footer Email --}}
        <div class="footer">
            <p>Terima kasih telah berkunjung ke Mofu Cafe!</p>
        </div>
    </div>
</body>
</html>