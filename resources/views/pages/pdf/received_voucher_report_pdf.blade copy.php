<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $data['company_name'] }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <style>
        .d {
            border-collapse: collapse;
            width: 100%;
            height: 10px;
        }

        th {
            font-weight: bold;
        }

        .double-underline {
            border-bottom: 4px double;
        }

        .pagenum:before {
            content: counter(page);
        }
        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
    </style>

</head>

<body style="font-size:11px">

<div class="customerCopy">
    <div class="content">

        @include('pages.pdf.partials.header_pdf')

            <div class="text-center">
                <h5 style="margin:0; letter-spacing:1px;">MONEY RECEIPT</h5>
            </div>
<!-- RECEIPT INFO -->
<table style="width:100%; margin-top:10px;">
    <tr>
        <td><strong>Receipt No:</strong> #{{ $voucherNo[0]->voucher_no }}</td>
        <td style="text-align:right;"><strong>Date:</strong> {{ $voucherNo[0]->transaction_date }}</td>
    </tr>
    <tr>
        <td colspan="2"><strong>Customer ID:</strong> {{ $voucherNo[1]->acid }}</td>
    </tr>
</table>

<!-- MAIN RECEIPT BODY -->
<div style="border:1px solid #000; padding:15px; margin-top:10px; min-height:320px;">

@foreach ($voucherNo as $voucherData)
@if ($voucherData->to_acc_name != 'Sales Account' && $voucherData->balance_type == 'Dr')

    <p style="margin:8px 0;">
        Received with thanks from 
        <strong style="border-bottom:1px dashed #000; padding:0 5px;">
            {{ $voucherData->to_acc_name }}
        </strong>
    </p>

    <p style="margin:8px 0;">
        the sum of Taka 
        <strong style="font-size:16px;">
            {{ number_format($voucherData->amount,2) }}/-
        </strong>
    </p>

    <p style="margin:8px 0;">
     Total Taka in Words :{{ numberToWord($voucherData->amount) }}
    </p>

    <p style="margin:8px 0;">
        (<i>{{ numberToWord($voucherData->amount) }}</i>)
    </p>

    <p style="margin:8px 0;">
        being payment by 
        <strong>
            @if($voucherData->payment_type == 'Cash in hand')
                Cash
            @elseif($voucherData->payment_type == 'Bank Account')
                Bank
            @elseif($voucherData->payment_type == 'Mobile Bank')
                Mobile Banking
            @endif
        </strong>
    </p>

    @if($voucherData->cheque_no != 0)
    <p style="margin:8px 0;">
        Cheque No: <strong>{{ $voucherData->cheque_no }}</strong> |
        Date: <strong>@formatDate($voucherNo[0]->cheque_date)</strong>
    </p>
    @endif

    <p style="margin:8px 0;">
        On account of 
        <strong>{{ $voucherNo[0]->to_acc_name }}</strong>
    </p>

    <p style="margin:8px 0;">
        <strong>Narration:</strong> {{ $voucherNo[0]->narration }}
    </p>

    <!-- BALANCE SECTION -->
    <div style="margin-top:15px; border-top:1px dashed #000; padding-top:10px;">
        <table style="width:100%;">
            <tr>
                <td><strong>Previous Balance</strong></td>
                <td style="text-align:right;">
                    {{ number_format($data['previous_balance'],2) }}/-
                </td>
            </tr>
            <tr>
                <td><strong>Received Amount</strong></td>
                <td style="text-align:right;">
                    {{ number_format($voucherData->amount,2) }}/-
                </td>
            </tr>
            <tr>
                <td><strong>Current Balance</strong></td>
                <td style="text-align:right; font-weight:bold;">
                    {{ number_format($data['previous_balance'] + $voucherData->amount,2) }}/-
                </td>
            </tr>
        </table>
    </div>

@endif
@endforeach

</div>

<!-- SIGNATURE -->
<table style="width:100%; margin-top:70px; text-align:center;">
    <tr>
        <td style="width:40%; border-top:1px solid #000; padding-top:5px;">
            Authorized Signature
        </td>
        <td></td>
        <td style="width:40%; border-top:1px solid #000; padding-top:5px;">
            Received By
        </td>
    </tr>
</table>

    </div>
</div>

@include('pages.pdf.partials.footer_pdf')

</body>

</html>
