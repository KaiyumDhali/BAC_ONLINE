<!DOCTYPE html>
<html >

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purchase Invoice</title>

  <!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purchase Invoice</title>

<style>
.footer {
    position: fixed;
    bottom: 0;
    left: 10;
    right: 0;
}
    @page{
        margin: 12mm 10mm 12mm 10mm;
    }

    body{
        font-size: 10px;
        font-family: kalpurush, sans-serif !important;
        color:#000;
    }

    *{
        font-family: kalpurush, sans-serif !important;
    }

    h1,h2,h3,h4,h5,h6,p,span,td,th,div{
        font-family: kalpurush, sans-serif !important;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    .table{
        width:100%;
        margin-top:10px;
    }

    .table-bordered{
        border:1px solid #dee2e6;
    }

    .table-bordered th,
    .table-bordered td{
        border:1px solid #dee2e6;
    }

    .table-sm th,
    .table-sm td{
        padding:4px;
    }

    .table-striped tbody tr:nth-child(even){
        background-color:#f8f9fa;
    }

    thead th{
        background-color:#e9ecef;
        font-weight:bold;
        text-transform:uppercase;
    }

    th{
        text-align:center;
        vertical-align:middle;
    }

    td{
        vertical-align:middle;
    }

    .text-center{
        text-align:center;
    }

    .text-left{
        text-align:left;
    }

    .text-right{
        text-align:right;
    }

    .pdf_title{
        border:1px solid #000;
        display:inline-block;
        padding:4px 15px;
        font-size:18px;
        font-weight:bold;
        margin:8px 0 15px 0;
    }

    .report-header th{
        font-size:12px;
        padding:6px 4px;
    }

</style>

</head>

<body style="font-size:12px">

    {{-- @php
        echo '<pre>';
        print_r($stocks);
        echo '</pre>';
        die();
@endphp --}}

    {{-- include header --}}
    @include('pages.pdf.partials.header_pdf')
<div style="width:100%;border-top:3px solid #000;margin:8px 0;"></div>

    <div class="text-center">
    <span class="pdf_title">Purchase Invoice</span>
</div>

    <h2 class="my-0" >Supplier Details</h2>
    {{-- <table style="font-size: 14px; font-style:bold;">
        <thead class="">
            <tr class="">
                <td>Supplier ID</td>
                <td>:</td>
                <td>{{ $stocks[0]->supplier_finance_account->id }}</td>
            </tr>
            <tr class="">
                <td scope="col">Supplier Name</td>
                <td>:</td>
                <td>{{ $stocks[0]->supplier_finance_account->account_name }}</td>
            </tr>
            <tr class="">
                <td scope="col">Mobile No</td>
                <td>:</td>
                <td>{{ $stocks[0]->supplier_finance_account->account_mobile }}</td>
            </tr>
            <tr class="">
                <td scope="col">Address</td>
                <td>:</td>
                <div style="word-wrap: break-word; white-space: normal;">
                    {{ $stocks[0]->supplier_finance_account->account_address }}
                </div>
            </tr>
            
        </thead>
    </table>
    
    <table style="font-size: 12px; font-style:bold; margin-top: -50px;" align="right">
        <thead style="text-align: right;">
            <tr>
                <td>
                    Invoice No : ({{ $stocks[0]->invoice_no }})
                </td>
            </tr>
            <tr>
                <td scope="col" style="text-align: right; font-weight: bold;">Invoice Date :
                    {{ $stocks[0]->stock_date }}</td>
            </tr>
        </thead>

    </table> --}}

    <table style="font-size: 12px; font-weight: bold; width: 100%; border-collapse: collapse;">
    <tr>
        <td style="width: 65%; vertical-align: top;">
            <table style="width: 100%;">
                <tr>
                    <td>Supplier ID</td>
                    <td>: {{ optional($partyAccount)->id ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="width: 100px;">Supplier Name</td>
                    <td>: {{ optional($partyAccount)->account_name ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Mobile No</td>
                    <td>: {{ optional($partyAccount)->account_mobile ?? '-' }}</td>
                </tr>
            </table>
        </td>

        <td style="width: 35%; vertical-align: top; text-align: right;">
            <table style="width: 100%;">
                <tr>
                    <td>Invoice No :</td>
                    <td>({{ $stocks[0]->invoice_no }})</td>
                </tr>
                <tr>
                    <td style="font-weight: bold;">Invoice Date :</td>
                    <td>{{ $stocks[0]->stock_date }}</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="2">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 100px;">Address</td>
                    <td>: {{ optional($partyAccount)->account_address ?? '-' }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>


    {{-- <table style="font-size: 14px; font-weight: bold; width: 100%; border-collapse: collapse;">

        <tr>
            <td>Supplier ID</td>
            <td>: {{ $stocks[0]->supplier_finance_account->id }}</td>
            <td style="width: 50%"></td>
            <td>Invoice No :</td>
            <td>({{ $stocks[0]->invoice_no }})</td>
        </tr>
        <tr>
            <td>Supplier Name</td>
            <td colspan="2">: {{ $stocks[0]->supplier_finance_account->account_name }}</td>
            
            <td style="font-weight: bold;">Invoice Date :</td>
            <td>{{ $stocks[0]->stock_date }}</td>
        </tr>


    </table> --}}


    <table class="table table-bordered table-striped table-sm table-hover pt-3">
        <!--begin::Table head-->
        <thead >
            <tr class="text-start text-uppercase text-center report-header">
                <th class="min-w-50px">SL</th>
                <th class="min-w-175px">Product ID</th>
                <th class="min-w-175px">Product Name</th>
                <th class="min-w-70px">Unit</th>
                <th class="min-w-70px">Quantity</th>
                <th class="min-w-100px">Unit Price</th>
                <th class="min-w-100px">Discount</th>
                <th class="min-w-100px">Total (BDT)</th>
            </tr>
        </thead>
        <tbody class="fw-semibold text-gray-600">
            <!--begin::Products-->
            <span class="d-none">{{ $initialTotal = 0, $initialDiscount = 0 }}</span>
            @foreach ($stocks as $stock)
                <tr class="text-center">
                    <td class="">{{ $loop->iteration }}</td>
                    <td class="">{{ $stock->product_id }}</td>
                    <td class="text-left">{{ $stock->product->product_name }}</td>
                    <td class="text-center">{{ $stock->product->unit->unit_name }}</td>
                    <td class="">{{ $stock->stock_in_quantity }}</td>
                    <td class="text-right">
                        {{ formatCurrency($stock->stock_in_unit_price) }}</td>
                    <td class="text-right">
                        {{ formatCurrency($stock->stock_in_discount) }}</td>
                    <td class="text-right">
                        {{ formatCurrency($productTotal = $stock->stock_in_total_amount) }}
                    </td>
                    <span
                        class="d-none">{{ $initialTotal = $initialTotal + $productTotal, $initialDiscount = $initialDiscount + $stock->stock_in_discount }}</span>
                </tr>
            @endforeach
            <!--end::Products-->
            <!--begin::Subtotal-->
            <tr class="">
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Subtotal</td>
                <td  class="text-right" style="font-weight: bold; text-align: right;">
                    {{ formatCurrency($initialTotal) }}</td>
            </tr>
            <!--end::Subtotal-->
            <!--begin::VAT-->
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">VAT Amount
                    ({{ $stocks[0]->vat_rate }} %)</td>
                <td  class="text-right" style="font-weight: bold;">{{ $stocks[0]->vat_amount }}</td>
            </tr>
            <!--end::VAT-->
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Total With VAT</td>
                <td  class="text-right" style="font-weight: bold;">
                    {{ formatCurrency($initialTotal + $stocks[0]->vat_amount) }}
                </td>
            </tr>

            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">INV Discount</td>
                <td  class="text-right" style="font-weight: bold;">{{ $stocks[0]->inv_discount }}</td>
            </tr>



            <!--begin::Grand total-->
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">After Discount Net Payable</td>
                <td  class="text-right" style="font-weight: bold;">
                    {{ formatCurrency($net_amount = $initialTotal + $stocks[0]->vat_amount - $stocks[0]->inv_discount) }}
                </td>
            </tr>

               <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Transport Cost</td>
                <td  class="text-right" style="font-weight: bold;">{{ $stocks[0]->other_cost }}</td>
            </tr>

            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Net Payable</td>
                <td  class="text-right" style="font-weight: bold;">
                    {{ formatCurrency($net_amounts = $net_amount + $stocks[0]->other_cost) }}
                </td>
            </tr>
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Previous Blance</td>
                <td  class="text-right" style="font-weight: bold;">
                    {{ $prevBalance }}
                </td>
            </tr>
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Paid Amount</td>
                <td  class="text-right" style="font-weight: bold;">
                    {{ formatCurrency($supplierPayment) }}</td>
            </tr>
            <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Current Blance</td>
                <td  class="text-right" style="font-weight: bold;">
                    {{ $currentBalance }}</td>
            </tr>
            <!-- <tr>
                <td colspan="7" class="" style="text-align: right; font-weight: bold;">Due Amount</td>
                <td colspan="7" class="text-bold text-right" style="font-weight: bold;">
                    <span class="double-underline">{{ formatCurrency($net_amounts - $supplierPayment) }}</span>
                </td>
            </tr> -->
            <!--end::Grand total-->
        </tbody>

    </table>

    <!-- <p><b>In Word:</b> {{ numberToWord($net_amount) }}</p> -->

    {{-- @if ($supplierPayment)
        <p><b>Narration:</b> {{ $paymentNarration }}</p>
    @else
        @if ($stocks[0]->remarks)
            <p><b>Remarks: </b>{{ $stocks[0]->remarks }} </p>
        @endif
    @endif --}}

    {{-- <p><b>Narration:</b> {{ $paymentNarration ?: 'N/A' }}</p> --}}
    <p><b>Remarks:</b> {{ $stocks[0]->remarks ?: 'N/A' }}</p>


<table style="width: 100%; text-align: center; bottom: 0; margin-top: 300px;">
        <tr>
            <td style="padding: 10px; border-top: 1px solid #000; width: 150px;">Prepared By</td>
            <td></td>
            <td style="padding: 10px; border-top: 1px solid #000; width: 150px;">Checked By</td>
            <td></td>
            <td style="padding: 10px; border-top: 1px solid #000; width: 150px;">Authorized By</td>
        </tr>
    </table>


    {{-- include footer --}}
<div class="footer">
    @include('pages.pdf.partials.footer_pdf')
</div>

</body>

</html>
