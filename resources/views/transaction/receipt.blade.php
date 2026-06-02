<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $transactions->invoice_id }}</title>
    <style>
        /* Pengaturan halaman khusus untuk ukuran struk */
        @page {
            margin: 0;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 8px;
            /* Padding diperkecil agar pas dengan kertas 58mm */
            font-size: 9px;
            /* Ukuran font dikecilkan agar terbaca di struk */
            line-height: 1.3;
        }

        .invoice-box {
            width: 100%;
            background: #fff;
        }

        /* Penyelarasan Logo dan Teks Tengah khas Struk */
        .header-section {
            text-align: center;
            margin-bottom: 10px;
        }

        .logo {
            font-size: 14px;
            font-weight: bold;
            color: #1F2A44;
            text-transform: uppercase;
            margin-top: 5px;
        }

        .logo span {
            color: #427AB5;
        }

        .title {
            font-size: 12px;
            font-weight: bold;
            color: #1F2A44;
            margin-top: 5px;
            border-bottom: 1px dashed #333;
            padding-bottom: 3px;
        }

        /* Tabel informasi diubah penuh menumpuk kebawah */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .info-table td {
            vertical-align: top;
            padding: 2px 0;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .details-table th {
            border-bottom: 1px solid #333;
            color: #333;
            padding: 4px 2px;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            font-size: 8px;
        }

        .details-table td {
            padding: 5px 2px;
            border-bottom: 1px dashed #eee;
        }

        /* Total Section disesuaikan tanpa float agar tidak pecah di kertas mini */
        .total-section {
            width: 100%;
            margin-top: 5px;
            border-top: 1px dashed #333;
            padding-top: 5px;
        }

        .total-table {
            width: 100%;
            border-collapse: collapse;
        }

        .total-table td {
            padding: 3px 2px;
        }

        .total-table tr.grand-total td {
            font-size: 10px;
            font-weight: bold;
            color: #1F2A44;
            border-top: 1px solid #333;
        }

        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 8px;
            color: #555;
            border-top: 1px dashed #333;
            padding-top: 8px;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <div class="header-section">
            <img src="{{ public_path('VVastra/logo.png') }}" alt="Logo"
                style="width: 40px; height: 40px; display: block; margin: 0 auto;">
            <div class="logo">Laundry<span>System</span></div>
            <p style="margin: 2px 0; color: #555; font-size: 8px;">
                Jl. Yang Pasti Aja No. 67, Kota Kinaja<br>
                Telp: 9238-7465-1786
            </p>
            <div class="title">INVOICE</div>
        </div>

        <table class="info-table">
            <tr>
                <td>
                    <strong>No:</strong> {{ $transactions->invoice_id }}<br>
                    <strong>Tgl:</strong>
                    <?php
date_default_timezone_set("Asia/Jakarta");
echo date("d/m/Y H:i");
                    ?><br>
                    <strong>Pelanggan:</strong> {{ $transactions->customer->user->name ?? '-' }}
                </td>
            </tr>
        </table>

        <table class="details-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Layanan</th>
                    <th style="text-align: center; width: 20%;">Qty</th>
                    <th style="text-align: right; width: 30%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions->services as $service)
                <tr>
                    <td>
                        <strong>{{ $service->service_name }}</strong>
                        <div style="font-size: 7px; color: #666;">
                            @if(($service->pivot->package_type ?? 'reguler') === 'kilat')
                                <span style="color: #f97316; font-weight: bold;">[KILAT]</span>
                            @endif
                            Estimasi: {{ ($service->pivot->package_type ?? 'reguler') === 'kilat' ? ceil($service->estimated_day / 2) : $service->estimated_day }} Hari
                        </div>
                    </td>
                    <td style="text-align: center;">
                        {{ $service->pivot->quantity }} {{ $service->unit }}
                    </td>
                    <td style="text-align: right;">
                        Rp {{ number_format($service->pivot->price * $service->pivot->quantity, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <table class="total-table">
                <tr>
                    <td style="font-size: 8px; color: #555;">Metode:
                        {{ $transactions->payment_method === 'cash' ? 'Cash' : ($transactions->payment_method === 'qris' ? 'QRIS' : 'Transfer') }}</td>
                    <td style="text-align: right; color: #555;">Rp
                        {{ number_format($transactions->total_price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="font-size: 8px; color: #555;">Dibayar:</td>
                    <td style="text-align: right; color: #555;">Rp {{ number_format($transactions->paid_amount, 0, ',', '.') }}</td>
                </tr>
                @if($transactions->total_price - $transactions->paid_amount > 0)
                <tr>
                    <td style="font-size: 8px; color: #d9534f; font-weight: bold;">Sisa Tagihan:</td>
                    <td style="text-align: right; color: #d9534f; font-weight: bold;">Rp {{ number_format($transactions->total_price - $transactions->paid_amount, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr class="grand-total">
                    <td>TOTAL:</td>
                    <td style="text-align: right;">Rp {{ number_format($transactions->total_price, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p style="margin: 0 0 3px 0;">Terima kasih atas kunjungan Anda!</p>
            <p style="margin: 0; font-weight: bold;">Laundry System &copy; {{ date('Y') }}</p>
        </div>
    </div>
</body>

</html>