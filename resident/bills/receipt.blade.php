<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <title>
        Maintenance Receipt
    </title>

    <style>

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .society-name {
            font-size: 24px;
            font-weight: bold;
        }

        .receipt-title {
            font-size: 18px;
            margin-top: 5px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 25px;
        }

        .info-table td {
            padding: 6px;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details th,
        .details td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .details th {
            text-align: left;
        }

        .amount {
            text-align: right;
        }

        .total {
            font-size: 16px;
            font-weight: bold;
        }

        .paid {
            text-align: center;
            margin: 25px 0;
            font-size: 18px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            font-size: 11px;
            color: #777;
        }

    </style>

</head>

<body>

<div class="header">

    <div class="society-name">
        {{ $bill->society->name ?? 'Society' }}
    </div>

    @if($bill->society->address ?? false)
        <div style="font-size: 11px; color: #666;">
            {{ $bill->society->address }}
        </div>
    @endif

    <div class="receipt-title">
        Maintenance Payment Receipt
    </div>

</div>

<table class="info-table">

    <tr>

        <td>
            <strong>Receipt / Bill No:</strong>
            {{ $bill->bill_number }}
        </td>

        <td>
            <strong>Billing Month:</strong>

            {{ $bill->billing_month
                ? $bill->billing_month->format('F Y')
                : 'N/A' }}
        </td>

    </tr>

    <tr>

        <td>
            <strong>Resident:</strong>

            {{ optional($bill->flat->user ?? null)->name
                ?? ($bill->flat->name ?? 'Resident') }}
        </td>

        <td>
            <strong>Due Date:</strong>

            {{ $bill->due_date
                ? $bill->due_date->format('d M Y')
                : 'N/A' }}
        </td>

    </tr>

    <tr>

        <td colspan="2">
            <strong>Flat No:</strong>
            {{ $bill->flat->flat_no ?? 'N/A' }}
        </td>

    </tr>

</table>

<table class="details">

    <thead>

        <tr>

            <th>
                Description
            </th>

            <th class="amount">
                Amount
            </th>

        </tr>

    </thead>

    <tbody>

        <tr>

            <td>
                Maintenance Charges
            </td>

            <td class="amount">
                Rs.
                {{ number_format(
                    $bill->maintenance_charges,
                    2
                ) }}
            </td>

        </tr>

        <tr>

            <td>
                Water Charges
            </td>

            <td class="amount">
                Rs.
                {{ number_format(
                    $bill->water_charges,
                    2
                ) }}
            </td>

        </tr>

        <tr>

            <td>
                Security Charges
            </td>

            <td class="amount">
                Rs.
                {{ number_format(
                    $bill->security_charges,
                    2
                ) }}
            </td>

        </tr>

        <tr>

            <td>
                Other Charges
            </td>

            <td class="amount">
                Rs.
                {{ number_format(
                    $bill->other_charges,
                    2
                ) }}
            </td>

        </tr>

        <tr>

            <td class="total">
                Total Paid
            </td>

            <td class="amount total">
                Rs.
                {{ number_format(
                    $bill->total_amount,
                    2
                ) }}
            </td>

        </tr>

    </tbody>

</table>

<div class="paid">
    PAYMENT STATUS: PAID
</div>

@if($bill->paid_at)

    <p>
        <strong>Payment Date:</strong>
        {{ $bill->paid_at->format('d M Y h:i A') }}
    </p>

@endif

@if($bill->payment_method)

    <p>
        <strong>Payment Method:</strong>
        {{ ucfirst($bill->payment_method) }}
    </p>

@endif

@if($bill->payment_reference)

    <p>
        <strong>Payment Reference:</strong>
        {{ $bill->payment_reference }}
    </p>

@endif

<div class="footer">

    This is a computer-generated receipt.
    No signature is required.

    <br><br>

    Thank you for your payment.

</div>

</body>
</html>