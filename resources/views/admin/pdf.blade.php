<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $desc->id }}</title>
    <style>
        @page { margin: 28px; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #1f2937;
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }
        .invoice { border: 1px solid #d1d5db; }
        .top-bar, .bottom-bar { height: 12px; background: #111827; }
        .content { padding: 28px; }
        .header-table, .customer-table, .items-table, .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table { margin-bottom: 28px; }
        .header-table td { width: 50%; vertical-align: top; }
        .brand { color: #b91c1c; font-size: 24px; font-weight: bold; }
        .company { text-align: right; }
        .muted { color: #6b7280; }
        .invoice-heading { margin-bottom: 22px; }
        .invoice-heading h1 { margin: 0 0 4px; font-size: 28px; letter-spacing: 1px; }
        .customer-table { margin-bottom: 24px; }
        .customer-table th, .customer-table td,
        .items-table th, .items-table td,
        .totals-table th, .totals-table td {
            padding: 9px 10px;
            border: 1px solid #d1d5db;
            text-align: left;
            vertical-align: top;
        }
        .customer-table th { width: 28%; background: #f3f4f6; }
        .items-table thead th { background: #f3f4f6; }
        .items-table td.number, .items-table th.number { text-align: right; }
        .totals-table { width: 45%; margin: 18px 0 0 auto; }
        .totals-table th { background: #f3f4f6; }
        .totals-table td { text-align: right; }
        .signature { margin-top: 34px; }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="top-bar"></div>
        <main class="content">
            <table class="header-table">
                <tr>
                    <td>
                        <div class="brand">Footwear</div>
                        <div class="muted">Order invoice</div>
                    </td>
                    <td class="company">
                        <strong>Company</strong><br>
                        Street Sh.Abdirov<br>
                        +998(90)708-36-36<br>
                        karsu@mail.com
                    </td>
                </tr>
            </table>

            <div class="invoice-heading">
                <h1>INVOICE</h1>
                <div class="muted">Order #{{ $desc->id }} · {{ $desc->created_at }}</div>
            </div>

            <table class="customer-table">
                <tr><th>Customer</th><td>{{ $desc->user_name }}</td></tr>
                <tr><th>Email</th><td>{{ $desc->email }}</td></tr>
                <tr><th>Phone</th><td>{{ $desc->phone }}</td></tr>
                <tr><th>Address</th><td>{{ $desc->address }}</td></tr>
            </table>

            <table class="items-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="number">Quantity</th>
                        <th class="number">Unit price</th>
                        <th class="number">Line total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $desc->product_name }}</td>
                        <td class="number">{{ $desc->quantity }}</td>
                        <td class="number">${{ number_format((float) $desc->product_price, 2) }}</td>
                        <td class="number">${{ number_format((float) $desc->total_price, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            <table class="totals-table">
                <tr>
                    <th>Total</th>
                    <td class="number">${{ number_format((float) $desc->total_price, 2) }}</td>
                </tr>
            </table>

            <p class="signature"><strong>Signature:</strong> ______________________________</p>
        </main>
        <div class="bottom-bar"></div>
    </div>
</body>
</html>
