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
    <?php if(\Spatie\Permission\PermissionServiceProvider::bladeMethodWrapper('hasRole', 'employee')): ?>
        <?php
            $employeeData = \App\Models\Employee::where('user_id', auth()->user()->id)->first();
            if ($employeeData) {
                $employeeID = $employeeData->id;
                $employeeCode = $employeeData->employee_code;
                $employeeName = $employeeData->employee_name;
                $employeeBranch = $employeeData->branch_id;
                $employeePhoto = $employeeData->photo;
            } else {
                $employeeID = null;
                $employeeCode = null;
                $employeeName = null;
                $employeeBranch = null;
                $employeePhoto = null;
            }
        ?>

        
        <?php echo $__env->make('pages/dashboards/employee', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php else: ?>
        <?php
            $currentDate = now()->toDateString();
            // $coustomerCount = \App\Models\Customer::where('status', 1)->get()->count();
            // $supplierCount = \App\Models\Supplier::where('status', 1)->get()->count();
            $coustomerCount = \App\Models\FinanceAccount::where('account_status', 1)
                ->where('account_group_code', '100020001')
                ->get()
                ->count();
            $supplierCount = \App\Models\FinanceAccount::where('account_status', 1)
                ->where('account_group_code', '400010001')
                ->get()
                ->count();
            $employeeCount = \App\Models\Employee::where('status', 1)->get()->count();
            $productCount = \App\Models\Product::where('status', 1)->count();

            // $totalSalesCount = \App\Models\Stock::sum('stock_out_total_amount');
            $todaySalesCount = \App\Models\Stock::whereDate('stock_date', $currentDate)->sum('stock_out_total_amount');

            $total_stock_out_amount = DB::table('stocks')
                ->where('invoice_no', 'like', 'INV%')
                ->sum('stock_out_total_amount');

            $today_stock_out_amount = DB::table('stocks')
                ->where('stock_date', $currentDate)
                ->where('invoice_no', 'like', 'INV%')
                ->sum('stock_out_total_amount');

            // dd($today_stock_out_amount);

            $currentMonthSalesCount = \App\Models\Stock::whereYear('stock_date', now()->year)
                ->whereMonth('stock_date', now()->month)
                ->sum('stock_out_total_amount');

            // $salesData = \App\Models\Stock::selectRaw('DAY(stock_date) as day, SUM(stock_out_total_amount) as total')
            //     ->whereYear('stock_date', now()->year)
            //     ->whereMonth('stock_date', now()->month)
            //     ->groupBy('day')
            //     ->orderBy('day')
            //     ->get();
            //     $days = $salesData->pluck('day');
            //     $totals = $salesData->pluck('total');

            $salesData = \App\Models\Stock::selectRaw(
                'MONTH(stock_date) as month, SUM(stock_out_total_amount) as total',
            )
                ->whereYear('stock_date', now()->year)
                ->where('invoice_no', 'LIKE', 'INV%')
                ->groupBy(DB::raw('MONTH(stock_date)'))
                ->orderBy('month')
                ->get();

            // dd($salesData);

            $months = $salesData->pluck('month');
            $totals = $salesData->pluck('total');

            // $totalPurchaseCount = \App\Models\Stock::sum('stock_in_total_amount');

            $total_stock_in_amount = DB::table('stocks')
                ->where('invoice_no', 'LIKE', 'PUR%')
                ->sum('stock_in_total_amount');

            // dd($total_stock_in_amount);

            $pur_vat_amount = DB::table('stocks')
                ->select('invoice_no', 'vat_amount')
                ->where('invoice_no', 'LIKE', 'PUR%')
                ->groupBy('invoice_no', 'vat_amount')
                ->get();

            $total_pur_vat = 0;

            foreach ($pur_vat_amount as $value) {
                $total_pur_vat += $value->vat_amount;
            }

            // $todayPurchaseCount = \App\Models\Stock::whereDate('stock_date', $currentDate)->sum(
            //     'stock_in_total_amount',
            // );

            $today_stock_in_amount = DB::table('stocks')
                ->where('stock_date', $currentDate)
                ->where('invoice_no', 'like', 'PUR%')
                ->sum('stock_in_total_amount');

            $today_pur_vat_amount = DB::table('stocks')
                ->select('invoice_no', 'vat_amount')
                ->where('stock_date', $currentDate)
                ->where('invoice_no', 'LIKE', 'PUR%')
                ->groupBy('invoice_no', 'vat_amount')
                ->get();

            $today_pur_vat = 0;

            foreach ($today_pur_vat_amount as $value) {
                $today_pur_vat += $value->vat_amount;
            }

            // dd($today_pur_vat);

            $orderCount = \App\Models\Order::count();
            $orderPendingCount = \App\Models\Order::where('status', 0)->count();
            $orderApprovedCount = \App\Models\Order::where('status', 1)->count();
            $orderList = \App\Models\Order::leftJoin(
                'finance_accounts',
                'finance_accounts.id',
                '=',
                'orders.customer_id',
            )
                ->select('orders.*', 'finance_accounts.account_name')
                ->orderby('id', 'desc')
                ->limit(5)
                ->get();

            $orderData = \App\Models\Order::selectRaw(
                'DAY(orders.order_date) as day, SUM(order_details.stock_out_total_amount) as total',
            )
                ->join('order_details', 'orders.id', '=', 'order_details.order_id') // Adjust the join condition as needed
                ->whereYear('orders.order_date', now()->year) // Specify the table name
                ->whereMonth('orders.order_date', now()->month) // Specify the table name
                ->groupBy('day')
                ->orderBy('day')
                ->get();
            $orderDays = $orderData->pluck('day');
            $orderTotals = $orderData->pluck('total');

            $today = \Carbon\Carbon::today()->toDateString();
            $todayReceivedAmount = DB::table('finance_transactions')
                ->where('type', 'CR')
                ->where('balance_type', 'Cr')
                ->whereDate('voucher_date', $today)
                ->sum('amount');

            $todayPaymentAmount = DB::table('finance_transactions')
                ->where('type', 'CP')
                ->where('balance_type', 'Dr')
                ->whereDate('voucher_date', $today)
                ->sum('amount');

        ?>


        <?php $__env->startSection('title'); ?>
            Dashboard
        <?php $__env->stopSection(); ?>

        

        <!--begin::Row-->
        
        <!--end::Row-->

        <!--begin::Row-->
        <div class="row g-5 g-xl-8">
            <div class="col-xl-2">
                <?php echo $__env->make('partials/widgets/cards/total_customer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-xl-2">
                <?php echo $__env->make('partials/widgets/cards/total_supplier', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-xl-2">
                <?php echo $__env->make('partials/widgets/cards/total_products', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>

            
            <div class="col-xl-2">
                <?php echo $__env->make('partials/widgets/cards/total_order', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-xl-2">
                <?php echo $__env->make('partials/widgets/cards/pending_order', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-xl-2">
                <?php echo $__env->make('partials/widgets/cards/approved_order', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>

            

            
            <div class="col-xl-3">
                <?php echo $__env->make('partials/widgets/cards/today_purchase', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-xl-3">
                <?php echo $__env->make('partials/widgets/cards/total_purchase', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>

            
            <div class="col-xl-3">
                <?php echo $__env->make('partials/widgets/cards/today_sales', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-xl-3">
                <?php echo $__env->make('partials/widgets/cards/total_sales', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>

            
            <div class="col-xl-3">
                <?php echo $__env->make('partials/widgets/cards/total_payable_amount', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-xl-3">
                <?php echo $__env->make('partials/widgets/cards/total_receivable_amount', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>

            
            <div class="col-xl-3">
                <?php echo $__env->make('partials/widgets/cards/today_received_amount', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            
            <div class="col-xl-3">
                <?php echo $__env->make('partials/widgets/cards/today_payment_amount', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
        <!--end::Row-->

        <!--begin::Row-->
        
        <!--end::Row-->

        <!--begin::Row-->
        <div class="row g-5 g-xl-10 mb-5 mt-2 mb-xl-10 mt-xl-4">
            <div class="col-xxl-6">
                
                <?php echo $__env->make('partials/widgets/charts/product_sales_this_month', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div class="col-xxl-6">
                <?php echo $__env->make('partials/widgets/charts/product_order_charts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
        <!--end::Row-->

        <!--begin::Row-->
        <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
            <div class="col-xl-12">
                <?php echo $__env->make('partials/widgets/tables/product_order_list', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                
                
            </div>
            <!--begin::Col-->
            
            <!--end::Col-->
        </div>
        <!--end::Row-->

    <?php endif; ?>


    <?php $__env->startPush('scripts'); ?>
        <script>
            const orderctx = document.getElementById('orderChart').getContext('2d');
            const orderChart = new Chart(orderctx, {
                type: 'line', // Type of chart (line chart)
                data: {
                    labels: <?php echo json_encode($orderDays, 15, 512) ?>, // X-axis labels (Days of the month)
                    datasets: [{
                        label: 'Order Total (in currency)', // Label for the dataset
                        data: <?php echo json_encode($orderTotals, 15, 512) ?>, // Y-axis data (Order Totals)
                        borderColor: 'rgba(0, 123, 255, 0.9)', // Line color
                        backgroundColor: 'rgba(0, 123, 255, 0.2)', // Primary color with 20% opacity
                        borderWidth: 2, // Line thickness
                        fill: true, // Fill the area under the line
                        pointBackgroundColor: 'rgba(0, 123, 255, 0.9)', // Point color
                        pointBorderColor: '#fff', // Point border color
                        pointHoverRadius: 7, // Point size when hovered
                        pointHoverBackgroundColor: 'rgba(0, 123, 255, 0.9)', // Point background color when hovered
                        pointHoverBorderColor: 'rgba(0, 123, 255, 0.9)', // Point border color when hovered
                        pointRadius: 5, // Point size
                        pointHitRadius: 10, // Area around the point that can be hovered
                    }]
                },
                options: {
                    responsive: true, // Make the chart responsive
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Day of the Month' // X-axis title
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Order Total (in currency)' // Y-axis title
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true, // Show the legend
                            position: 'top', // Position of the legend
                        },
                        title: {
                            display: true, // Display a title on the chart
                            text: 'Daily Order Totals for the Current Month', // Title text
                        },
                        tooltip: {
                            callbacks: {
                                // Tooltip label callback to display both day and amount
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += context.raw.toLocaleString(); // Convert number to string with commas
                                    return label;
                                },
                                title: function(tooltipItems) {
                                    return 'Day ' + tooltipItems[0].label; // Customize title to show 'Day X'
                                }
                            }
                        }
                    },
                    hover: {
                        mode: 'nearest', // Set hover mode to nearest point
                        intersect: true // Hover intersects only the points, not the lines
                    }
                }
            });
        </script>




        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const ctx = document.getElementById('barChart').getContext('2d');
                const myBarChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August',
                            'September', 'October', 'November', 'December'
                        ],
                        datasets: [{
                            label: 'Revenue',
                            data: <?php echo json_encode($totals, 15, 512) ?>,
                            backgroundColor: '#5d78ff',
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            });
        </script>


        <script>
            // Initialize the chart
            const ctx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(ctx, {
                type: 'line', // Type of chart (line chart)
                data: {
                    labels: <?php echo json_encode($months, 15, 512) ?>, // X-axis labels (Days of the month)
                    datasets: [{
                        label: 'Sales Amount (in currency)', // Label for the dataset
                        data: <?php echo json_encode($totals, 15, 512) ?>, // Y-axis data (Sales Amount)
                        borderColor: 'rgba(75, 192, 192, 1)', // Line color
                        backgroundColor: 'rgba(75, 192, 192, 0.2)', // Fill under the line
                        borderWidth: 2, // Line thickness
                        fill: true, // Fill the area under the line
                    }]
                },
                options: {
                    responsive: true, // Make the chart responsive
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Day of the Month' // X-axis title
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Sales Amount (in currency)' // Y-axis title
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true, // Show the legend
                            position: 'top', // Position of the legend
                        },
                        title: {
                            display: true, // Display a title on the chart
                            text: 'Daily Sales Amount for the Current Month', // Title text
                        },
                    },
                }
            });
        </script>

        <script>
            am5.ready(function() {

                // Create root element
                // https://www.amcharts.com/docs/v5/getting-started/#Root_element
                var root = am5.Root.new("kt_amcharts_1");

                // Set themes
                // https://www.amcharts.com/docs/v5/concepts/themes/
                root.setThemes([
                    am5themes_Animated.new(root)
                ]);

                // Create chart
                // https://www.amcharts.com/docs/v5/charts/xy-chart/
                var chart = root.container.children.push(am5xy.XYChart.new(root, {
                    panX: false,
                    panY: false,
                    wheelX: "panX",
                    wheelY: "zoomX",
                    layout: root.verticalLayout
                }));

                // Add legend
                // https://www.amcharts.com/docs/v5/charts/xy-chart/legend-xy-series/
                var legend = chart.children.push(
                    am5.Legend.new(root, {
                        centerX: am5.p50,
                        x: am5.p50
                    })
                );

                var data = [...]

                // Create axes
                // https://www.amcharts.com/docs/v5/charts/xy-chart/axes/
                var xAxis = chart.xAxes.push(am5xy.CategoryAxis.new(root, {
                    categoryField: "year",
                    renderer: am5xy.AxisRendererX.new(root, {
                        cellStartLocation: 0.1,
                        cellEndLocation: 0.9
                    }),
                    tooltip: am5.Tooltip.new(root, {})
                }));

                xAxis.data.setAll(data);

                var yAxis = chart.yAxes.push(am5xy.ValueAxis.new(root, {
                    renderer: am5xy.AxisRendererY.new(root, {})
                }));

                // Add series
                // https://www.amcharts.com/docs/v5/charts/xy-chart/series/
                function makeSeries(name, fieldName) {
                    var series = chart.series.push(am5xy.ColumnSeries.new(root, {
                        name: name,
                        xAxis: xAxis,
                        yAxis: yAxis,
                        valueYField: fieldName,
                        categoryXField: "year"
                    }));

                    series.columns.template.setAll({
                        tooltipText: "{name}, {categoryX}:{valueY}",
                        width: am5.percent(90),
                        tooltipY: 0
                    });

                    series.data.setAll(data);

                    // Make stuff animate on load
                    // https://www.amcharts.com/docs/v5/concepts/animations/
                    series.appear();

                    series.bullets.push(function() {
                        return am5.Bullet.new(root, {
                            locationY: 0,
                            sprite: am5.Label.new(root, {
                                text: "{valueY}",
                                fill: root.interfaceColors.get("alternativeText"),
                                centerY: 0,
                                centerX: am5.p50,
                                populateText: true
                            })
                        });
                    });

                    legend.data.push(series);
                }

                makeSeries("Europe", "europe");
                makeSeries("North America", "namerica");
                makeSeries("Asia", "asia");
                makeSeries("Latin America", "lamerica");
                makeSeries("Middle East", "meast");
                makeSeries("Africa", "africa");


                // Make stuff animate on load
                // https://www.amcharts.com/docs/v5/concepts/animations/
                chart.appear(1000, 100);

            }); // end am5.ready()
        </script>
    <?php $__env->stopPush(); ?>


    

    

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
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/dashboards/index.blade.php ENDPATH**/ ?>