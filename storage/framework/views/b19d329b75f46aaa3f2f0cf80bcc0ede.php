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
    <style>
        .dataTables_filter {
            float: right;
        }

        .dataTables_buttons {
            float: left;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
    </style>

    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container  d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h3>Leave Report</h3>
            </div>
        </div>
    </div>
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container ">
            <!--begin::Products-->
            <div class="card card-flush">
                <!--begin::Card header-->
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <!--begin::Card title-->
                    <div class="card-title">
                        
                        <div id="year_div">
                            <div class="card-body p-2">
                                <div class="product fv-row fv-plugins-icon-container">
                                    <select class="form-select form-select-sm" data-control="select2" id="year" name="year">
                                        <?php for($year = '2023'; $year <= date('Y') + 7; $year++): ?>
                                            <option value="<?php echo e($year); ?>" <?php echo e(date('Y') == $year ? 'selected' : ''); ?>><?php echo e($year); ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div id="month_div">
                            <div class="card-body p-2">
                                <div class="product fv-row fv-plugins-icon-container">
                                    <select class="form-select form-select-sm" data-control="select2" id="month" name="month">
                                        <option value="">Select Month</option>
                                        <option value="january" <?php echo e(date('F') == 'January' ? 'selected' : ''); ?>>January</option>
                                        <option value="february" <?php echo e(date('F') == 'February' ? 'selected' : ''); ?>>February</option>
                                        <option value="march" <?php echo e(date('F') == 'March' ? 'selected' : ''); ?>>March</option>
                                        <option value="april" <?php echo e(date('F') == 'April' ? 'selected' : ''); ?>>April</option>
                                        <option value="may" <?php echo e(date('F') == 'May' ? 'selected' : ''); ?>>May</option>
                                        <option value="june" <?php echo e(date('F') == 'June' ? 'selected' : ''); ?>>June</option>
                                        <option value="july" <?php echo e(date('F') == 'July' ? 'selected' : ''); ?>>July</option>
                                        <option value="august" <?php echo e(date('F') == 'August' ? 'selected' : ''); ?>>August</option>
                                        <option value="september" <?php echo e(date('F') == 'September' ? 'selected' : ''); ?>>September</option>
                                        <option value="october" <?php echo e(date('F') == 'October' ? 'selected' : ''); ?>>October</option>
                                        <option value="november" <?php echo e(date('F') == 'November' ? 'selected' : ''); ?>>November</option>
                                        <option value="december" <?php echo e(date('F') == 'December' ? 'selected' : ''); ?>>December</option>
                                    </select>                                    
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center position-relative my-1 ">
                            <div class="card-body p-2">
                                <div class="product fv-row fv-plugins-icon-container">
                                    <button type="submit" id="searchBtn"
                                        class="btn btn-sm btn-primary px-5"><?php echo e(__('Search')); ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-toolbar flex-row-fluid justify-content-end gap-5">

                        <a href="" id="downloadPdf" name="downloadPdf" type="button"
                            class="btn btn-sm btn-light-primary" target="_blank">
                            PDF Download
                        </a>

                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create attendance')): ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div id="tableDiv" class="card-body pt-0 table-responsive">
                    <table class="table table-striped table-bordered align-middle table-row-dashed fs-7 gy-5 mb-0"
                        id="kt_ecommerce_report_customer_orders_table">
                        <thead>
                            <tr class="text-start fs-7 text-uppercase gs-0">
                                
                                
                                <th class="min-w-50px">code</th>
                                <th class="min-w-100px">employee name</th>
                                <th class="min-w-50px">No of Late</th>
                                <th class="min-w-50px">Late Leave</th>
                                <th class="min-w-50px">Casual</th>
                                <th class="min-w-50px">Total Casual</th>
                                <th class="min-w-50px">Sick</th>
                                <th class="min-w-50px">Annual</th>
                                <th class="min-w-50px">Special</th>
                                <th class="min-w-100px">Leave Availed</th>
                                <th class="min-w-100px">Leave Balance</th>
                                <th class="min-w-100px">Total Leave</th>
                            </tr>
                        </thead>
                        <tbody class="fw-semibold text-gray-700" id="attendance_list">

                        </tbody>
                    </table>
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Products-->
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content-->
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $attributes = $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $component = $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<script>
    // var checkbox = document.querySelector("input[id=employeeCheck]");
    // var employeeWiseDiv = document.querySelector("#employee_wise_div");
    // var endDateDiv = document.querySelector("#end_date_div");

    var year = $('#year').val();
    var month = $('#month').val();

    var name = 'Perfume PLC.';
    name += `\n Leave Month of :  ${month} ${year}`;
    
    var reportTittle = name;

    // checkbox.addEventListener('change', function() {
    //     if (this.checked) {
    //         employeeWiseDiv.classList.remove("d-none");
    //         endDateDiv.classList.remove("d-none");
    //         employeeWiseDiv.style.display = "Flex";

    //     } else {
    //         employeeWiseDiv.classList.add("d-none");
    //         endDateDiv.classList.add("d-none");
    //     }
    //     console.log(reportTittle);
    // })

    var dataTableOptions = {
        dom: '<"top"fB>rt<"bottom"lip>',
        buttons: [{
            extend: 'collection',
            text: 'Export',
            className: 'btn btn-sm btn-light-primary',

            buttons: [
                {
                    extend: 'excel',
                    text: 'Excel',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'copy',
                    text: 'Copy',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'csv',
                    text: 'CSV',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'pdf',
                    text: 'PDF',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                },
                {
                    extend: 'print',
                    text: 'Print',
                    title: `${reportTittle}`,
                    className: 'btn btn-sm btn-light-primary'
                }
            ]
        }],
        paging: true,
        ordering: false,
        searching: true,
        responsive: false,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 25,
        language: {
            lengthMenu: 'Show _MENU_ entries',
            search: 'Search:',
            paginate: {
                first: 'First',
                last: 'Last',
                next: 'Next',
                previous: 'Previous'
            }
        }
    };
    var table = $('#kt_ecommerce_report_customer_orders_table').DataTable(dataTableOptions);

    function CallBack(pdfdata) {
        let url;
        var year = $('#year').val();
        var month = $('#month').val();

        // var employeeID = $('#selectEmployee').val();
        // var branchID = $('#selectBranch').val();

        url = '<?php echo e(route('leave_report_search', ['year' => ':year', 'month' => ':month', 'pdf' => ':pdf'])); ?>';

        url = url.replace(':year', year);
        url = url.replace(':month', month);
        url = url.replace(':pdf', pdfdata);

        // url = url.replace(':employeeID', employeeID);
        // url = url.replace(':branchID', branchID);

        if (pdfdata == 'list') {
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    "_token": "<?php echo e(csrf_token()); ?>"
                },
                dataType: "json",
                success: function(data) {
                    // console.log(data);
                    table.clear().draw();
                    if (data.length > 0) {
                        $('#jsdataerror').text('');
                        $.each(data, function(key, value) {
                            let d = data[key];
                            table.row.add([d.employee_code, d.employee_name, d.NoOfLate, d.LateOfLeave, d.casual, d.TotalCasual, d.sick, d.annual, d.special, d.LeaveAvailed, d.LeaveBalance, d.total_leave])
                            .draw();
                        });
                        table.buttons().enable();
                    } else {
                        $('#jsdataerror').text('No records found');
                        console.log('No records found');
                    }
                }
            });
        } else if (pdfdata == 'pdfurl') {
            $('#downloadPdf').attr('href', url);
        } else {
            $('#jsdataerror').text('Please select a date');
            console.log('Please select a date');
        }
    }

    CallBack("list");

    $('#searchBtn').on('click', function() {
        CallBack("list");
    });

    $('#downloadPdf').on('click', function() {
        CallBack("pdfurl");
    });

</script>
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/employee/leave_report/index.blade.php ENDPATH**/ ?>