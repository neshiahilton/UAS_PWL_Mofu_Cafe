<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; color: #444; line-height: 1.6; background-color: #f4f4f4; margin: 0; padding: 20px;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0" style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <tr>
            <td style="background-color: #5A4635; color: #ffffff; padding: 30px; text-align: center;">
                <h1 style="margin: 0; letter-spacing: 2px; font-size: 24px;">MOFU CAFE</h1>
                <p style="margin: 5px 0 0; opacity: 0.8; font-size: 14px;">Nota Transaksi Digital</p>
            </td>
        </tr>

        <tr>
            <td style="padding: 30px;">
                <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-bottom: 2px solid #f4f4f4; padding-bottom: 15px; margin-bottom: 20px;">
                    <tr>
                        <td>
                            <div style="font-size: 12px; color: #9CA3AF; text-transform: uppercase;">PEMBELI</div>
                            <div style="font-weight: bold; font-size: 16px;">{{ $member }}</div>
                        </td>
                        <td style="text-align: right;">
                            <div style="font-size: 12px; color: #9CA3AF; text-transform: uppercase;">TANGGAL</div>
                            <div style="font-weight: bold; font-size: 14px;">{{ $date }}</div>
                        </td>
                    </tr>
                </table>

                <p style="font-size: 14px; margin-bottom: 20px;">Nomor Invoice: <strong>{{ $invoice }}</strong></p>

                <table width="100%" border="0" cellspacing="0" cellpadding="10" style="margin-bottom: 20px;">
                    <thead>
                        <tr style="border-bottom: 1px solid #eee;">
                            <th align="left" style="color: #9CA3AF; font-size: 12px; text-transform: uppercase;">Item</th>
                            <th align="center" style="color: #9CA3AF; font-size: 12px; text-transform: uppercase;">Qty</th>
                            <th align="right" style="color: #9CA3AF; font-size: 12px; text-transform: uppercase;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($details as $item)
                        <tr>
                            <td style="border-bottom: 1px solid #eee; font-size: 14px;">{{ $item->menu->name }}</td>
                            <td align="center" style="border-bottom: 1px solid #eee; font-size: 14px;">{{ $item->quantity }}</td>
                            <td align="right" style="border-bottom: 1px solid #eee; font-size: 14px;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="background-color: #F9F7F2; padding: 20px; border-radius: 8px;">
                    @php 
                        $total_potongan_promo = $details->sum(function($d) { 
                            return ($d->price_snapshot * $d->quantity) - $d->subtotal; 
                        }); 
                    @endphp
                    
                    @if($total_potongan_promo > 0)
                    <table width="100%" style="font-size: 14px; margin-bottom: 5px;">
                        <tr>
                            <td>Diskon Promo</td>
                            <td align="right" style="color: #dc3545;">-Rp {{ number_format($total_potongan_promo, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                    @endif

                    @if($points_used > 0)
                    <table width="100%" style="font-size: 14px; margin-bottom: 5px;">
                        <tr>
                            <td>Poin Digunakan ({{ $points_used }} Poin)</td>
                            <td align="right" style="color: #dc3545;">-Rp {{ number_format($points_used * 100, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                    @endif

                    <table width="100%" style="border-top: 1px solid #ddd; margin-top: 10px; padding-top: 10px; font-size: 18px; font-weight: bold; color: #5A4635;">
                        <tr>
                            <td>TOTAL BAYAR ({{ $payment }})</td>
                            <td align="right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>

                <div style="background-color: #E0F2FE; color: #0369A1; padding: 15px; border-radius: 8px; margin-top: 20px; text-align: center; font-size: 13px;">
                    Selamat! Anda mendapatkan <strong>+1 Poin</strong> dari transaksi ini.<br>
                    Sisa Poin Anda saat ini: <strong>{{ $current_points }} Poin</strong>.
                </div>
            </td>
        </tr>

        <tr>
            <td style="text-align: center; padding: 20px; font-size: 12px; color: #9CA3AF;">
                <p>Terima kasih telah menjadi member setia Mofu Cafe!<br>
                Simpan nota digital ini sebagai bukti pembayaran yang sah.</p>
            </td>
        </tr>
    </table>
</body>
</html>