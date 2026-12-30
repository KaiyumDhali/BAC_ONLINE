@php
    $imagePath = public_path(Storage::url($data['company_logo_one']));
    $imageDataUri = 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath));

    // ✅ object syntax (->) ব্যবহার — stdClass এবং Eloquent model দুটোতেই কাজ করবে
    $isAllMode = !isset($accountHead->id);
@endphp


<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $data['company_name'] }}</title>

   

   <style>
    body, table, th, td, h1, h2, h3, h4, h5, h6 {
        font-family: 'kalpurush', sans-serif;
    }

    .double-underline {
        border-bottom: 4px double;
    }

    .pagenum:before {
        content: counter(page);
    }

    /* ✅ Bootstrap টেবিল ক্লাসের বদলে প্লেইন CSS (Bootstrap CDN ছাড়াই একই ডিজাইন) */
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .table th,
    .table td {
        padding: 4px 6px;
        vertical-align: middle;
    }

    /* table-bordered */
    .table-bordered {
        border: 1px solid #dee2e6;
    }

    .table-bordered th,
    .table-bordered td {
        border: 1px solid #dee2e6;
    }

    /* table-striped (জোড় সংখ্যক row এ হালকা ছায়া) */
    .table-striped tbody tr:nth-of-type(even) {
        background-color: rgba(0, 0, 0, 0.05);
    }

    /* table-sm (কম প্যাডিং) */
    .table-sm th,
    .table-sm td {
        padding: 3px 5px;
    }

    /* table-hover - PDF-এ hover কাজ করে না, তাই স্কিপযোগ্য, রাখলেও ক্ষতি নেই */

    .text-center {
        text-align: center;
    }

    .text-uppercase {
        text-transform: uppercase;
    }

    .align-middle {
        vertical-align: middle;
    }

    {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
</style>

<body style="font-size:12px">

    @include('pages.pdf.partials.header_pdf')

    <div class="text-center">
       <div style="text-align:center; width:100%;">
    <span class="invoice-title" style="
        display:inline-block;
        border:1px solid #000;
        border-radius:20px;
        padding:4px 25px;
        font-weight:bold;
        font-size:15px;
        background:#fff;
    ">
All Transaction Ledger
    </span>
</div>
        
        @if ($data['start_date'] == $data['end_date'])
            <p>{{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }}</p>
        @else
            <p>Form {{ \Carbon\Carbon::parse($data['start_date'])->translatedFormat('d F Y') }} to
                {{ \Carbon\Carbon::parse($data['end_date'])->translatedFormat('d F Y') }}</p>
        @endif
    </div>

    <table class="table table-bordered table-striped table-sm table-hover pt-0 pb-5"
        style="table-layout: fixed; width: 100%;">
        @if ($bank_book)
            <thead class="report-header">
                <tr class="text-uppercase text-center" style="font-size: 9px; font-weight: bold">
                    <th scope="col" class="text-center align-middle" style="width:4%">SL</th>
                    <th scope="col" class="text-center align-middle" style="width:9%">Date</th>
                    @if ($isAllMode)
                        <th scope="col" class="text-center align-middle" style="width:12%">Account</th>
                    @endif
                    <th scope="col" class="text-center align-middle" style="width:{{ $isAllMode ? '17%' : '22%' }}">Particulars</th>
                    <th scope="col" class="text-center align-middle" style="width:9%">Vch Type</th>
                    <th scope="col" class="text-center align-middle" style="width:9%">Vch No</th>
                    <th scope="col" class="text-center align-middle" style="width:13%">Debit Amount</th>
                    <th scope="col" class="text-center align-middle" style="width:13%">Credit Amount</th>
                    <th scope="col" class="text-center align-middle" style="width:14%">Balance (BDT)</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $sl = 1;
                    $balance = 0;
                    $dr_balance = 0;
                    $cr_balance = 0;
                @endphp

                @php
                    $sorted_bank_book = collect($bank_book)->sortBy(fn($item) => strtotime($item->date));
                @endphp

                @foreach ($sorted_bank_book as $general_ledgers)
                    <tr>
                        <td style="word-wrap:break-word;">{{ $sl }}</td>
                        <td style="word-wrap:break-word;">
                            @if ($general_ledgers->voucher_no)
                                {{ \Carbon\Carbon::parse($general_ledgers->date)->format('d-m-Y') }}
                            @endif
                        </td>
                        @if ($isAllMode)
                            <td style="word-wrap:break-word;">{{ $general_ledgers->account_name ?? '-' }}</td>
                        @endif
                        <td style="word-wrap:break-word;">
                            @if (!$general_ledgers->voucher_no)
                                {{ $general_ledgers->narration }}
                            @else
                                {{ $general_ledgers->to_acc_name }}
                            @endif
                        </td>
                        <td style="word-wrap:break-word;">
                            @php
                                $type = '';
                                if ($general_ledgers->type === 'SV') {
                                    $type = $general_ledgers->balance_type === 'Dr' ? 'Sales' : 'Received';
                                } elseif ($general_ledgers->type === 'PV') {
                                    $type = $general_ledgers->balance_type === 'Cr' ? 'Purchase' : 'Payment';
                                } elseif ($general_ledgers->type === 'CR') {
                                    $type = 'Received';
                                } elseif ($general_ledgers->type === 'CP') {
                                    $type = 'Payment';
                                } else {
                                    $type = $general_ledgers->type;
                                }
                            @endphp
                            <span
                                style="font-size: 9px; font-style: italic; font-weight: bold">{{ $type }}</span>
                        </td>
                        <td style="word-wrap:break-word;">{{ $general_ledgers->voucher_no }}</td>
                        <td style="text-align: right; word-wrap:break-word;">
                            @if ($general_ledgers->balance_type == 'Dr')
                                @formatCurrency($general_ledgers->amount)
                                @php $dr_balance += $general_ledgers->amount @endphp
                            @else
                                @formatCurrency(0)
                            @endif
                        </td>
                        <td style="text-align: right; word-wrap:break-word;">
                            @if ($general_ledgers->balance_type == 'Cr')
                                @formatCurrency($general_ledgers->amount)
                                @php $cr_balance += $general_ledgers->amount @endphp
                            @else
                                @formatCurrency(0)
                            @endif
                        </td>
                        <td style="text-align: right; word-wrap:break-word;">
                            @php
                                $balance = $dr_balance - $cr_balance;
                                $balanceFormat =
                                    $balance >= 0
                                        ? formatCurrency($balance) . ' Dr'
                                        : '(' . formatCurrency(abs($balance)) . ') Cr';
                            @endphp
                            {{ $balanceFormat }}
                        </td>
                    </tr>
                    @php
                        $sl++;
                    @endphp
                @endforeach

                <tr>
                    <td colspan="{{ $isAllMode ? 6 : 5 }}" style="font-weight: bold; text-align: right;">Total:</td>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline">@formatCurrency($dr_balance)</span></td>
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline">@formatCurrency($cr_balance)</span></td>
                    @php
                        $balanceFormat =
                            $balance >= 0
                                ? formatCurrency($balance) . ' Dr'
                                : '(' . formatCurrency(abs($balance)) . ') Cr';
                    @endphp
                    <td style="font-weight: bold; text-align: right;"><span
                            class="double-underline">{{ $balanceFormat }}</span></td>
                </tr>
            </tbody>
        @else
            <tr class="text-center">
                <td colspan="{{ $isAllMode ? 8 : 7 }}">No Statistics History Found !!!</td>
            </tr>
        @endif
    </table>

 

</body>

</html>