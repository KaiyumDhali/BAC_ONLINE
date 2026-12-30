<?php if (isset($component)) { $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e = $attributes; } ?>
<?php $component = App\View\Components\DefaultLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('default-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\DefaultLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

<h3>Stock Report</h3>

<form method="GET" action="<?php echo e(route('stock.report')); ?>">
    <div class="row mb-4">

        <div class="col-md-2">
            <label>Date</label>
            <input type="date" name="date" value="<?php echo e(request('date', date('Y-m-d'))); ?>" class="form-control">
        </div>

        <div class="col-md-2">
            <label>Category</label>
            <select name="category_id" id="categoryDropdown" class="form-control " data-control="select2">
                <option value="">All</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->category_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="col-md-2">
            <label>Sub Category</label>
            <select name="sub_category_id" id="subCategoryDropdown" class="form-control" data-control="select2">
                <option value="">All</option>
                <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($sub->id); ?>" <?php echo e(request('sub_category_id') == $sub->id ? 'selected' : ''); ?>>
                        <?php echo e($sub->sub_category_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div class="col-md-2">
            <label>Brand</label>
            <select name="brand_id" id="brandDropdown" class="form-control" data-control="select2">
                <option value="">All</option>
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($brand->id); ?>" <?php echo e(request('brand_id') == $brand->id ? 'selected' : ''); ?>>
                        <?php echo e($brand->brand_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <a href="<?php echo e(route('stock.report.pdf', request()->all())); ?>" class="btn btn-success" target="_blank">
        Download PDF
    </a>
        </div>
<div class="col-md-2 mt-4">
    <label>Show Per Page</label>
    <select name="per_page" class="form-control" onchange="this.form.submit()">
        <?php $__currentLoopData = [25, 50, 100, 200, 500, 1000]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($size); ?>" <?php echo e(request('per_page', 100) == $size ? 'selected' : ''); ?>>
                <?php echo e($size); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <option value="all" <?php echo e(request('per_page') == 'all' ? 'selected' : ''); ?>>All</option>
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
<?php $__currentLoopData = $report; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td>
        <?php if($products instanceof \Illuminate\Pagination\LengthAwarePaginator): ?>
            <?php echo e($key + 1 + ($products->currentPage()-1)*$products->perPage()); ?>

        <?php else: ?>
            <?php echo e($key + 1); ?>

        <?php endif; ?>
    </td>
    <td><?php echo e($row['product_name']); ?></td>
    <td><?php echo e($row['category']); ?></td>
    <td><?php echo e($row['sub_category']); ?></td>
    <td><?php echo e($row['brand']); ?></td>
    <td><?php echo e($row['previous_stock']); ?></td>
    <td><?php echo e($row['currentpurchase']); ?></td>
    <td><?php echo e($row['total_sale']); ?></td>
    <td><?php echo e($row['total_return']); ?></td>
    <td><?php echo e($row['client_replace'] ?? 0); ?></td>
    <!-- <td><?php echo e($row['supplier_replace'] ?? 0); ?></td> -->
    <td><strong><?php echo e($row['current_stock']); ?></strong></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
</table>


<?php if($products instanceof \Illuminate\Pagination\LengthAwarePaginator): ?>
    <div class="mt-3 mb-10">
        <?php echo e($products->appends(request()->all())->links('vendor.pagination.bootstrap-5')); ?>

    </div>
<?php endif; ?>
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
            url: '<?php echo e(route("stock.products.filter")); ?>',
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

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $attributes = $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $component = $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/product/stock/stock_report.blade.php ENDPATH**/ ?>