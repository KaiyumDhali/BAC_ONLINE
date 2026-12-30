<x-default-layout>

<h3>Stock Report</h3>

<form method="GET" action="{{ route('stock.report') }}">
    <div class="row mb-4">

        <div class="col-md-2">
            <label>Date</label>
            <input type="date" name="date" value="{{ request('date', date('Y-m-d')) }}" class="form-control">
        </div>

        <div class="col-md-2">
            <label>Category</label>
            <select name="category_id" id="categoryDropdown" class="form-control " data-control="select2">
                <option value="">All</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->category_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label>Sub Category</label>
            <select name="sub_category_id" id="subCategoryDropdown" class="form-control" data-control="select2">
                <option value="">All</option>
                @foreach($subCategories as $sub)
                    <option value="{{ $sub->id }}" {{ request('sub_category_id') == $sub->id ? 'selected' : '' }}>
                        {{ $sub->sub_category_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label>Brand</label>
            <select name="brand_id" id="brandDropdown" class="form-control" data-control="select2">
                <option value="">All</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                        {{ $brand->brand_name }}
                    </option>
                @endforeach
            </select>
        </div>
<div class="col-md-2">
    <label>Product</label>
    <select id="productDropdown" name="product_id" class="form-control" style="width: 100%;">
        <option value="">All</option>
    </select>
</div>



        <div class="col-md-2 mt-4">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('stock.report.pdf', request()->all()) }}" class="btn btn-success" target="_blank">
        Download PDF
    </a>
        </div>
<div class="col-md-2 mt-4">
    <label>Show Per Page</label>
    <select name="per_page" class="form-control" onchange="this.form.submit()">
        @foreach([25, 50, 100, 200, 500, 1000] as $size)
            <option value="{{ $size }}" {{ request('per_page', 100) == $size ? 'selected' : '' }}>
                {{ $size }}
            </option>
        @endforeach
        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>All</option>
    </select>
</div>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead class="table-secondary">
        <tr>
            <th>SL</th>
            <th>Product</th>
            <th>Category</th>
            <th>Sub Category</th>
            <th>Brand</th>
            <th>Previous Stock</th>
            <th>Current Purchase</th>
            <th>Current Sale</th>
            <th>Current Return</th>
            <th>New Product Replace delivery</th>
            <!-- <th>Current Supplier Replace Received</th> -->
            <th>Current Stock</th>
        </tr>
    </thead>
    <tbody>
@foreach($report as $key => $row)
<tr>
    <td>
        @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $key + 1 + ($products->currentPage()-1)*$products->perPage() }}
        @else
            {{ $key + 1 }}
        @endif
    </td>
    <td>{{ $row['product_name'] }}</td>
    <td>{{ $row['category'] }}</td>
    <td>{{ $row['sub_category'] }}</td>
    <td>{{ $row['brand'] }}</td>
    <td>{{ $row['previous_stock'] }}</td>
    <td>{{ $row['currentpurchase'] }}</td>
    <td>{{ $row['total_sale'] }}</td>
    <td>{{ $row['total_return'] }}</td>
    <td>{{ $row['client_replace'] ?? 0 }}</td>
    <!-- <td>{{ $row['supplier_replace'] ?? 0 }}</td> -->
    <td><strong>{{ $row['current_stock'] }}</strong></td>
</tr>
@endforeach
</tbody>
</table>

{{-- Pagination links --}}
@if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
    <div class="mt-3 mb-10">
        {{ $products->appends(request()->all())->links('vendor.pagination.bootstrap-5') }}
    </div>
@endif
<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const category = document.querySelector('select[name="category_id"]');
    const subCategory = document.querySelector('select[name="sub_category_id"]');
    const brand = document.querySelector('select[name="brand_id"]');

    $('#productDropdown').select2({
        placeholder: 'Select product',
        allowClear: true,
        ajax: {
            url: '{{ route("stock.products.filter") }}',
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return {
                    search: params.term || '',   // typed text
                    category_id: category.value,
                    sub_category_id: subCategory.value,
                    brand_id: brand.value
                };
            },
            processResults: function(data) {
                return {
                    results: data.map(function(product) {
                        return {
                            id: product.id,
                            text: product.product_name
                        };
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 1
    });

    // On category/subcategory/brand change → clear selection
    function filterProducts() {
        $('#productDropdown').val(null).trigger('change');
    }

    category.addEventListener('change', filterProducts);
    subCategory.addEventListener('change', filterProducts);
    brand.addEventListener('change', filterProducts);
});
</script>

</x-default-layout>