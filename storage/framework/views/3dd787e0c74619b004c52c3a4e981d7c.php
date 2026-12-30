<a href="<?php echo e(route('total_supplier_payable_list')); ?>" class="card card-xl-stretch mb-5 mb-xl-8" style="background-color: #4535C1;">
    <!--begin::Body-->
    <div class="card-body">
		<i class="fa-solid fa-money-bill-trend-up fs-4x text-light"></i>
        <div class="text-white fw-bold fs-2 mb-2 mt-5" id="TotalPayableAmount">৳ <?php echo e(formatCurrency($todayReceivedAmount)); ?></div>
        <div class="fw-semibold text-white">Today Received Amount</div>
    </div>
    <!--end::Body-->
</a>


<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/partials/widgets/cards/today_received_amount.blade.php ENDPATH**/ ?>