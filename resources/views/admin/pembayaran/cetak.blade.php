<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .container {
            width: 300px;
            margin: auto;
        }
        h3 {
            text-align: center;
            margin-bottom: 5px;
        }
        hr {
            border: 0;
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        table {
            width: 100%;
        }
        td {
            padding: 2px 0;
        }
        .right {
            text-align: right;
        }
        .center {
            text-align: center;
        }
        .total {
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body onload="window.print()">

<div class="container">
    <h3>STRUK PEMBAYARAN</h3>
    <div class="center">
        <small>PLN APP</small>
    </div>

    <hr>

    <table>
        <tr>
            <td>Pelanggan</td>
            <td class="right">{{ $pembayaran->pelanggan->nama_pelanggan }}</td>
        </tr>
        <tr>
            <td>No KWH</td>
            <td class="right">{{ $pembayaran->pelanggan->nomor_kwh }}</td>
        </tr>
        <tr>
            <td>Periode</td>
            <td class="right">
                {{ \Carbon\Carbon::create()->month($pembayaran->bulan_bayar)->translatedFormat('F') }}
                {{ $pembayaran->tagihan->tahun }}
            </td>
        </tr>
    </table>

    <hr>

    <table>
        <tr>
            <td>Pemakaian</td>
            <td class="right">
                {{ $pembayaran->tagihan->jumlah_meter }} KWH
            </td>
        </tr>
        <tr>
            <td>Biaya Per KWH</td>
            <td class="right">
                Rp {{ number_format($pembayaran->pelanggan->tarif->tarifperkwh, 2, ',', '.') }}
            </td>
        </tr>
        <tr>
            <td>Biaya Admin</td>
            <td class="right">
                Rp {{ number_format($pembayaran->biaya_admin, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <hr>

    <table>
        <tr class="total">
            <td>Total Bayar</td>
            <td class="right">
                Rp {{
                    number_format(
                        $pembayaran->total_bayar + $pembayaran->biaya_admin,
                        0,
                        ',',
                        '.'
                    )
                }}
            </td>
        </tr>
    </table>

    <hr>

    <div class="center">
        <small>
            Dibayar pada:<br>
            {{ $pembayaran->tanggal_pembayaran->format('d F Y') }}
        </small>
    </div>

    <br>

    <div class="center">
        <small>Terima kasih 🙏</small>
    </div>
</div>

</body>
</html>
