<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>General Ledger Summary</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
        }

        /* ===== HEADER ===== */
        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .company-name {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .company-info {
            font-size: 11px;
            line-height: 1.4;
        }

        .report-title {
            margin-top: 8px;
            font-size: 13px;
            font-weight: bold;
            border: 1px solid #000;
            display: inline-block;
            padding: 3px 10px;
            text-transform: uppercase;
        }

        .date-range {
            margin-top: 5px;
            font-size: 11px;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
        }

        th {
            background: #f2f2f2;
            text-transform: uppercase;
        }

        .text-right {
            text-align: right;
        }

        .text-left {
            text-align: left;
        }

        /* ===== FOOTER TOTAL ===== */
        .total-row td {
            font-weight: bold;
            background: #f9f9f9;
        }

        .dr {
            color: green;
            font-weight: bold;
        }

        .cr {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

{{-- ================= HEADER ================= --}}
<div class="header">
    <div class="company-name">
        {{ $data['company_name'] ?? '' }}
    </div>

    <div class="company-info">
        {{ $data['company_address'] ?? '' }} <br>
        {{ $data['company_mobile'] ?? '' }}
    </div>

    <div class="report-title">
        General Ledger Summary
    </div>


</div>

{{-- ================= TABLE ================= --}}
<table>
    <thead>
        <tr>
            <th style="width:50px;">SL</th>
            <th style="width:50px;">AC. ID</th>
            <th class="text-left">Account Name</th>
            <th>Debit</th>
            <th>Credit</th>
            <th>Balance</th>
        </tr>
    </thead>

    <tbody>

        @php
            $totalDebit = 0;
            $totalCredit = 0;
            $totalBalance = 0;
        @endphp

        @foreach($data as $key => $row)

            @php
                $totalDebit += $row->total_debit;
                $totalCredit += $row->total_credit;
                $totalBalance += $row->balance;
            @endphp

            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $row->id }}</td>

                <td class="text-left">
                    {{ $row->account_name }} <span class="text-success">({{ $row->account_address }})</span>
                </td>

                <td class="text-right">
                    {{ number_format($row->total_debit, 2) }}
                </td>

                <td class="text-right">
                    {{ number_format($row->total_credit, 2) }}
                </td>

                <td class="text-right">
                    <span class="{{ $row->balance >= 0 ? 'dr' : 'cr' }}">
                        {{ number_format(abs($row->balance), 2) }}
                        {{ $row->balance >= 0 ? 'Dr' : 'Cr' }}
                    </span>
                </td>
            </tr>

        @endforeach

        {{-- ================= TOTAL ================= --}}
        <tr class="total-row">
            <td colspan="3" class="text-right">TOTAL</td>

            <td class="text-right">
                {{ number_format($totalDebit, 2) }}
            </td>

            <td class="text-right">
                {{ number_format($totalCredit, 2) }}
            </td>

            <td class="text-right">
                <span class="{{ $totalBalance >= 0 ? 'dr' : 'cr' }}">
                    {{ number_format(abs($totalBalance), 2) }}
                    {{ $totalBalance >= 0 ? 'Dr' : 'Cr' }}
                </span>
            </td>
        </tr>

    </tbody>
</table>

</body>
</html>