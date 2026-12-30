                  <style>
                    .menu-link i,
                    .menu-link .menu-title,
                    .menu-link .menu-arrow {
                        color: white !important;
                    }

                    .menu-link {
                        color: white !important;
                    }

                    .menu-bullet .bullet-dot {
                        background-color: white !important;
                    }

                    /* NRB Blue Metronic-style menu */
                    .menu-link {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        padding: 0.75rem 1rem;
                        border-radius: 0.65rem;
                        font-weight: 500;
                        color: #1d1d1d;
                        transition: all 0.25s ease;
                        /* background-color: #148FB8; */
                        /* background: linear-gradient(90deg, #1d439a 0%, #2b5fd3 100%); */
                    }

                    /* Hover state */
                    .menu-link:hover {
                        background-color: #148FB8;
                        /* light blue hover background */
                        color: #dbe6ff;
                        /* NRB primary blue */
                    }

                      /* Active state */
                        .menu-link.active {
                            background-color: #148FB8 !important;
                            color: #ffffff !important; /* white text for contrast */
                            box-shadow: 0 4px 12px rgba(20, 143, 184, 0.3); /* optional shadow with same tone */
                        }


                    /* Icon style */
                    .menu-icon {
                        width: 38px;
                        height: 38px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border-radius: 0.65rem;
                        background-color: #f2f3f8;
                        transition: all 0.25s ease;
                        font-size: 1.3rem;
                        color: #1d439a;
                    }

                    /* Hover and active icon color */
                    .menu-link:hover .menu-icon {
                        background-color: #dbe6ff;
                        color: #000000;
                    }

                    .menu-link.active .menu-icon {
                        background-color: rgba(255, 255, 255, 0.2);
                        color: #ffffff;
                    }

                    .menu-title {
                        font-size: 1rem;
                        letter-spacing: 0.2px;
                        color: #dbe6ff;
                    }

                    .menu-item>a {
                        margin: 0.15rem 0;
                    }

                    [data-kt-app-layout="dark-sidebar"] .app-sidebar .menu>.menu-item .menu-sub .menu-item .menu-link .menu-title {
                        color: #dbe6ff;
                    }

                    [data-kt-app-layout="dark-sidebar"] .app-sidebar {
                        background-color: #fff;
                        border-right: 0;
                        /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); */
                        /* box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25); */

                    }
                    /* Force all sidebar menu arrows to stay white */
                    .menu-item .menu-arrow::after {
                      background-color: white !important;
                      -webkit-mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='white'%3E%3Cpath d='M1 3l4 4 4-4'/%3E%3C/svg%3E");
                      mask-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' fill='white'%3E%3Cpath d='M1 3l4 4 4-4'/%3E%3C/svg%3E");
                      -webkit-mask-repeat: no-repeat;
                      mask-repeat: no-repeat;
                      -webkit-mask-position: center;
                      mask-position: center;
                      transition: none !important;
                      opacity: 1 !important;
                    }
                </style>


<!--begin::sidebar menu-->
<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
    <!--begin::Menu wrapper-->
    <div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper hover-scroll-overlay-y my-5" data-kt-scroll="true"
        data-kt-scroll-activate="true" data-kt-scroll-height="auto"
        data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer"
        data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">

        <?php if(\Spatie\Permission\PermissionServiceProvider::bladeMethodWrapper('hasRole', 'employee')): ?>
            <div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu"
                data-kt-menu="true" data-kt-menu-expand="false">

                <!--begin:Menu item-->
                <div class="menu-item menu-accordion <?php echo e(request()->routeIs('dashboard') ? 'here show' : ''); ?>">
                    <!--begin:Menu link-->
                    <a class="menu-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"
                        href="<?php echo e(route('dashboard')); ?>">
                        <i class="bi bi-grid-fill fs-2"></i>
                        <span class="menu-title ms-4">Dashboards</span>
                        
                    </a>
                    <!--end:Menu link-->
                    <!--begin:Menu sub-->
                    <div class="menu-sub menu-sub-accordion">
                        <!--begin:Menu item-->
                        <div class="menu-item">
                            <!--begin:Menu link-->

                            <!--end:Menu link-->
                        </div>
                        <!--end:Menu item-->
                    </div>
                    <!--end:Menu sub-->
                </div>
                <!--end:Menu item-->

                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link <?php echo e(request()->routeIs('employee_profile.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('employee_profile')); ?>">
                        <i class="bi bi-person-bounding-box fs-2"></i>
                        <span class="menu-title ms-4">Employee Profile</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->

                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link <?php echo e(request()->routeIs('single_employee_all_attendance_search.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('single_employee_all_attendance_search')); ?>">
                        
                        <i class="bi bi-card-list fs-2"></i>
                        <span class="menu-title ms-4">Attendance Report</span>
                    </a>
                    <!--end:Menu link-->
                </div>



                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link <?php echo e(request()->routeIs('employee_profile_leave_entry.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('employee_profile_leave_entry')); ?>">
                        <i class="bi bi-window-plus fs-2"></i>
                        <span class="menu-title ms-4">Employee Leave</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->

                <!--begin:Menu item-->
                <div class="menu-item">
                    <!--begin:Menu link-->
                    <a class="menu-link <?php echo e(request()->routeIs('employee_profile_ledger.*') ? 'active' : ''); ?>"
                        href="<?php echo e(route('employee_profile_ledger')); ?>">
                        <i class="bi bi-card-checklist fs-2"></i>
                        <span class="menu-title ms-4">Ledgers Details</span>
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->


            </div>
        <?php else: ?>
            <!--begin::Menu-->
            <div class="menu menu-column menu-rounded menu-sub-indention px-3 fw-semibold fs-6" id="#kt_app_sidebar_menu"
                data-kt-menu="true" data-kt-menu-expand="false">

                <style>
                    /* NRB Blue Metronic-style menu */
                    .menu-link {
                        display: flex;
                        align-items: center;
                        gap: 12px;
                        padding: 0.75rem 1rem;
                        border-radius: 0.65rem;
                        font-weight: 500;
                        color: #1d1d1d;
                        transition: all 0.25s ease;
                        background-color: #2b5fd3;
                        /* background: linear-gradient(90deg, #1d439a 0%, #2b5fd3 100%); */
                    }

                    /* Hover state */
                    .menu-link:hover {
                        background-color: #0d47b0;
                        /* light blue hover background */
                        color: #dbe6ff;
                        /* NRB primary blue */
                    }

                    /* Active state */
                    .menu-link.active {
                        background: linear-gradient(90deg, #1d439a 0%, #2b5fd3 100%);
                        color: #ffffff;
                        /* white text for contrast */
                        box-shadow: 0 4px 12px rgba(29, 67, 154, 0.3);
                    }

                    /* Icon style */
                    .menu-icon {
                        width: 38px;
                        height: 38px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        border-radius: 0.65rem;
                        background-color: #f2f3f8;
                        transition: all 0.25s ease;
                        font-size: 1.3rem;
                        color: #1d439a;
                    }

                    /* Hover and active icon color */
                    .menu-link:hover .menu-icon {
                        background-color: #dbe6ff;
                        color: #000000;
                    }

                    .menu-link.active .menu-icon {
                        background-color: rgba(255, 255, 255, 0.2);
                        color: #ffffff;
                    }

                    .menu-title {
                        font-size: 1rem;
                        letter-spacing: 0.2px;
                        color: #dbe6ff;
                    }

                    .menu-item>a {
                        margin: 0.15rem 0;
                    }

                    [data-kt-app-layout="dark-sidebar"] .app-sidebar .menu>.menu-item .menu-sub .menu-item .menu-link .menu-title {
                        color: #dbe6ff;
                    }

                    [data-kt-app-layout="dark-sidebar"] .app-sidebar {
                        background-color: #fff;
                        border-right: 0;
                        /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); */
                        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);

                    }
                </style>

                <!--begin:Menu Dashboards -->
                <div class="menu-item menu-accordion <?php echo e(request()->routeIs('dashboard') ? 'here show' : ''); ?>">
                    <!--begin:Menu link-->
                    <a class="menu-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"
                        href="<?php echo e(route('dashboard')); ?>">
                        <i class="bi bi-grid-fill fs-2"></i>
                        <span class="menu-title ms-4">Dashboards</span>
                        
                    </a>
                    <!--end:Menu link-->
                </div>
                <!--end:Menu item-->

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read company setting'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('emp_company*', 'emp_branch*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-gear fs-2"></i>
                            <span class="menu-title ms-4"> General Setting</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read company setting')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('emp_company.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('emp_company.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Company Setting</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                  
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read customer')): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('general_ledger*','received_voucher*','payment_voucher*','customers*', 'customer_type*', 'customer_ledgers*','suppliers.*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-person-vcard-fill fs-2"></i>
                            <span class="menu-title ms-4">Customer</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read supplier')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('suppliers.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('suppliers.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Supplier</span>
                                    </a>
                                <?php endif; ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read customer type')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('customer_type.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('customer_type.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Customer Type</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read customer')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('customers.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('customers.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Customer</span>
                                    </a>
                                <?php endif; ?>
                                
                                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read received voucher')): ?>
                                      <a class="menu-link <?php echo e(request()->routeIs('received_voucher*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('received_voucher')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Received Voucher</span>
                                </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read payment voucher')): ?>
                                <a class="menu-link <?php echo e(request()->routeIs('payment_voucher*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('payment_voucher')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Payment Voucher</span>
                                </a>
                                <?php endif; ?>
                                
                                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read general ledger')): ?>
                                   <a class="menu-link <?php echo e(request()->routeIs('general_ledger*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('general_ledger')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">General Ledger</span>
                                </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read product'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs(
                            'products*',
                            'product_type*',
                            'product_fragrance*',
                            'categories.*',
                            'sub_category*',
                            'brands*',
                            'colors*',
                            'sizes*',
                            'units*',
                        )
                            ? 'here show'
                            : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-bag-check fs-2"></i>
                            <span class="menu-title ms-4"> Product</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read product')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('products.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Product</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read product type')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('product_type.index*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('product_type.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Type</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read category')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('categories.index*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('categories.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Category</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read sub category')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('sub_category.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('sub_category.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sub Category</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read brand')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('brands.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('brands.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Brand</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                     
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read size')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('sizes.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('sizes.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Size</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read unit')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('units.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('units.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Unit</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read requisition'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('products*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-journal-text fs-2"></i>

                            <span class="menu-title ms-4"> Requisition</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read product requisition')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('product_requisition.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Requisition</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->



                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read purchase', 'read purchase report'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('report.purchase.details*','purchase*', 'purchase_invoice_return_list', 'purchase_invoice_edit', 'purchase_invoice_list*', 'supplier_wise_purchase_list*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-box fs-2"></i>

                            <span class="menu-title ms-4"> Purchase</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read purchase')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('purchase.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('purchase.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Purchase</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                
                                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read purchase invoice wise report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('purchase_invoice_list*', 'purchase_invoice_edit*', 'purchase_invoice_details*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('purchase_invoice_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Invoice Wise Purchase Report</span>
                                    </a>
                                <?php endif; ?>

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read purchase return report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('purchase_invoice_return_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('purchase_invoice_return_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Purchase Return Report</span>
                                    </a>
                                <?php endif; ?>
                               
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read purchase supplier wise report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('supplier_wise_purchase_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('supplier_wise_purchase_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Supplier Wise Purchase Register Report</span>
                                    </a>
                                <?php endif; ?>
                                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read purchase details report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('report.purchase.details*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('report.purchase.details')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Purchase Details Reports</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read sales', 'read sales report', 'sales report datewise', 'item wise profit'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('report.sales.return.details*','sales*', 'sales_invoice_return_list', 'sales_invoice_return_details', 'sales_invoice_edit', 'item_wise_profit_list', 'invoice_wise_profit_list', 'item_wise_sales_list', 'sales_invoice_list*', 'customer_wise_sales_list*','report.sales.details*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-cart fs-2"></i>

                            <span class="menu-title ms-4"> Sales</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read sales')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('sales.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('sales.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Sales</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read invoice wise sales report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('sales_invoice_list*', 'sales_invoice_edit*', 'sales_invoice_details*','read sales details report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('sales_invoice_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Invoice Wise Sales Reports</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                
                                
                                 <!--begin:Menu link-->
                                     
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read sales return report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('sales_invoice_return_list*', 'sales_invoice_return_details*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('sales_invoice_return_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Invoice Wise Sales Return Reports</span>
                                    </a>
                                <?php endif; ?>
                            
                                <!--end:Menu link-->
                                
                                
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read challan wise sales report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('sales_challan_list*', 'sales_challan_details*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('sales_challan_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Challan Wise Sales Reports</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->

                               

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read sales report customer wise')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('customer_wise_sales_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('customer_wise_sales_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Customer Wise Sales Reports</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read sales details report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('read sales details report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('report.sales.details')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sales Details Reports</span>
                                    </a>
                                <?php endif; ?>
                                
                                   <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read sales return details report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('report.sales.return.details*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('report.sales.return.details')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Sales Return Details Reports</span>
                                    </a>
                                <?php endif; ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read customer current due summary')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('read sales details report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('report.customer.wise.summary')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Customer Current Due Summary</span>
                                    </a>
                                <?php endif; ?>
                                 <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read due invoice list')): ?>
                                <a class="menu-link <?php echo e(request()->routeIs('due.invoices.*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('due.invoices.index')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Due Invoice List</span>
                                </a>
                                <?php endif; ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read retail due collection list')): ?>
                                <a class="menu-link <?php echo e(request()->routeIs('reatail_due_collection_list.*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('reatail_due_collection_list')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Retail Due Collection List</span>
                                </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                            </div>
                          
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read item wise profit')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('item_wise_profit_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('item_wise_profit_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Item Wise Profit Reports</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read invoice wise profit')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('invoice_wise_profit_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('invoice_wise_profit_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Invoice Wise Profit Reports</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                     

                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read replace'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion ">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-cart fs-2"></i>

                            <span class="menu-title ms-4">Replacement</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read product replacement')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('replace.index1*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('replace.index1')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Product Replacement</span>
                                </a>
                                <?php endif; ?>
                                
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read invoice wise replacement report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('invoice_list1*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('invoice_list1')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Replacement Report</span>
                                    </a>
                                    
                                    <?php endif; ?>
                                    
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read replacement details report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('read sales details report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('report.replace.details')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Replace Details Reports</span>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read party wise replacement report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('report.replace.details.customer.wise*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('report.replace.details.customer.wise')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Party Wise Replace Reports</span>
                                    </a>
                                    
                                    <?php endif; ?>
                                    
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read challan wise replacement report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('replace_challan_list*', 'sales_challan_details*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('replace_challan_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Challan Wise Replace Reports</span>
                                    </a>
                                <?php endif; ?>

                               

                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any([
                    'read product service',
                    'write product service',
                    'create product service',
                    'read pending product
                    service',
                    'read complete product service',
                    ])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('product_services*', 'pending_product_services*', 'complete_product_services*', 'service_invoice*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-gear fs-2"></i>
                            <span class="menu-title ms-4"> Service</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read product service')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('product_services') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('product_services')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Product Services</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read pending product service')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('pending_product_services*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('pending_product_services')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Pending Product Services</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read complete product service')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('complete_product_services*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('complete_product_services')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Complete Product Services</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                
                

                
                     
                

                
     
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read stock report'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs(
                            'stock_report*',
                            'finish_good_wise_stock_report*',
                            'material_wise_stock_report*',
                            'item_wise_stock_report*',
                            'stock.report*',
                            'replace.stock.report*',
                        )
                            ? 'here show'
                            : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-building fs-2"></i>

                            <span class="menu-title ms-4"> Product Stock</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read stock ledger report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('finish_good_wise_stock_report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('finish_good_wise_stock_report')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Stock ledger report</span>
                                    </a>
                                <?php endif; ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read current stock report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('stock.report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('stock.report')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Current Stock Report</span>
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read replace stock report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('replace.stock.report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('replace.stock.report')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Replace Stock Report</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <!--<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read stock report')): ?>-->
                                <!--    <a class="menu-link <?php echo e(request()->routeIs('material_wise_stock_report*') ? 'active' : ''); ?>"-->
                                <!--        href="<?php echo e(route('material_wise_stock_report')); ?>">-->
                                <!--        <span class="menu-bullet">-->
                                <!--            <span class="bullet bullet-dot"></span>-->
                                <!--        </span>-->
                                <!--        <span class="menu-title">RAW Material Stock</span>-->
                                <!--    </a>-->
                                <!--<?php endif; ?>-->
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read stock report')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('item_wise_stock_report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('item_wise_stock_report')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Item Wise Stock Ledger</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read warehouse'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('warehouse*', 'stock_transfer*', 'invoice_wise_stock_transfer_list*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-building fs-2"></i>

                            <span class="menu-title ms-4"> Warehouse</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read warehouse')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('warehouse*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('warehouse.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Warehouse</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read warehouse')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('stock_transfer*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('stock_transfer')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Warehouse Stock Transfer</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read warehouse')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('invoice_wise_stock_transfer_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('invoice_wise_stock_transfer_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Warehouse Stock Transfer List</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any([
                    'read billofmaterials',
                    'read requisition',
                    'read requisition list',
                    'read requisition approved
                    list',
                    ])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('cost_sheet*', 'product_order*', 'billofmaterials*', 'requisitions*', 'additional_requisition_add*', 'production.requisition_list*', 'production.requisition_approved_list*', 'finalproductions*', 'production.finalproduction_report*', 'finalproduction_report_search*', 'finish_product_receive', 'receive_invoice_list', 'raw_material_consume', 'raw_material_invoice_list', 'daily_production_entry') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-tools fs-2"></i>
                            <span class="menu-title">Production</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read billofmaterials')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('billofmaterials.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('billofmaterials.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Bill of Materials</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read requisition')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('additional_requisition_add*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('additional_requisition_add')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Additional Requisition</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read requisition')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('requisitions.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('requisitions.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Requisition Add</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read requisition list')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('production.requisition_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('production.requisition_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Requisition Pending List</span>
                                    </a>
                                <?php endif; ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read requisition approved list')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('production.requisition_approved_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('production.requisition_approved_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Requisition Final Approved List</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read requisition')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('production.finalproduction_report*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('production.finalproduction_report')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Requisition Stock Out Report</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create finish product receive')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('finish_product_receive') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('finish_product_receive')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Finish Product Receive</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read finish product receive')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('receive_invoice_list') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('receive_invoice_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Finish Product Receive Invoice List</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->


                                <!--begin:Menu link-->
                                
                                
                                <a class="menu-link <?php echo e(request()->routeIs('raw_material_consume') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('raw_material_consume')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Raw Material Consumed</span>
                                </a>
                                
                                <!--end:Menu link-->


                                <!--begin:Menu link-->
                                
                                
                                <a class="menu-link <?php echo e(request()->routeIs('raw_material_invoice_list') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('raw_material_invoice_list')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Raw Material Consumed Invoice List</span>
                                </a>
                                
                                <!--end:Menu link-->


                                <!--begin:Menu link-->
                                
                                
                                <a class="menu-link <?php echo e(request()->routeIs('daily_production_entry') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('daily_production_entry')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Daily Production Entry</span>
                                </a>
                                
                                <!--end:Menu link-->


                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read general ledger'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('journal_voucher', 'cash_book_ledger', 'cash_book_ledger_search', 'bank_book_ledger', 'bank_book_ledger_search', 'total_customer_receivable_list', 'total_supplier_payable_list', 'received_voucher*', 'payment_voucher*', 'finances.index*', 'accounts.index*', 'general_ledger*', 'summary_report', 'summary_report_full') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-currency-exchange fs-2"></i>


                            <span class="menu-title ms-4">Accounts</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">

                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read add group')): ?>
                                <!--begin:Menu link-->
                                <a class="menu-link <?php echo e(request()->routeIs('finances.index*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('finances.index')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Add Group</span>
                                </a>
                                
                                 <?php endif; ?>
                                 
                                 
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read add account')): ?>
                                <a class="menu-link <?php echo e(request()->routeIs('accounts.index*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('accounts.index')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Add Account</span>
                                </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                             
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read cash book ledger report')): ?>
                                <a class="menu-link <?php echo e(request()->routeIs('cash_book_ledger*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('cash_book_ledger')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Cash Book Ledger</span>
                                </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read bank book report')): ?>
                                <a class="menu-link <?php echo e(request()->routeIs('bank_book_ledger*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('bank_book_ledger')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Bank Book Ledger</span>
                                </a>
                                 <?php endif; ?>
                                 
                                 
                                 <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read all transection report')): ?>
                                   <a class="menu-link <?php echo e(request()->routeIs('all_transaction_ledger*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('all_transaction_ledger')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">All Transaction Ledger</span>
                                </a>
                                
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <!-- <a class="menu-link <?php echo e(request()->routeIs('total_customer_receivable_list*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('total_customer_receivable_list')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Total Customer Receivable List</span>
                                </a> -->
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <!-- <a class="menu-link <?php echo e(request()->routeIs('total_supplier_payable_list*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('total_supplier_payable_list')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Total Supplier Payable List</span>
                                </a> -->
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read journal voucher report')): ?>
                                <a class="menu-link <?php echo e(request()->routeIs('journal_voucher*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('journal_voucher')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Journal Voucher</span>
                                </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                          
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                <a class="menu-link <?php echo e(request()->routeIs('summary_report') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('summary_report')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Summary Report</span>
                                </a>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                <a class="menu-link <?php echo e(request()->routeIs('summary_report_full') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('summary_report_full')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Summary Report Full</span>
                                </a>
                                <!--end:Menu link-->

                                <a class="menu-link <?php echo e(request()->routeIs('report.income-expense-detail') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('report.income-expense-detail')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Income & Expense</span>
                                </a>
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read employee', 'read employee ledger'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('employee_type*', 'employees*', 'employee_ledger*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-people fs-2"></i>
                            <span class="menu-title ms-4"> Employee</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read employee')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('employee_type.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('employee_type.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Emp Master Setting</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <!--end:Menu link-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read employee')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('employees.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('employees.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Add Employee</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <!--end:Menu link-->
                            <!--begin:Menu link-->
                            <div class="menu-item">
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read employee ledger')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('employee_ledger.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('employee_ledger.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Employee Ledgers</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read leave setting', 'read leave entry'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs(
                            'leave_report*',
                            'late_of_leave*',
                            'employee_leave_setting*',
                            'employee_leave_entry*',
                            'employee_leave_approve_dept*',
                            'employee_leave_approve_hr*',
                            'employee_leave_approve_manag*',
                            'employee_leave_entry_list*',
                        )
                            ? 'here show'
                            : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-person-vcard fs-2"></i>
                            <span class="menu-title ms-4"> Employee Leave</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">


                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read leave setting')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('employee_leave_setting.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('employee_leave_setting.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Leave Setting</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read leave entry')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('employee_leave_entry.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('employee_leave_entry.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Leave Entry</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read leave entry')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('employee_leave_entry_list') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('employee_leave_entry_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Leave Entry List</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read leave approved department')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('employee_leave_approve_dept.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('employee_leave_approve_dept.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Leave Approved</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read leave entry')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('leave_report.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('leave_report.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Leave Report</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read leave entry')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('late_of_leave') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('late_of_leave')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Late of Leave</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->

                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read attendance', 'read delayin earlyout'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs(
                            'manual_attendance_input*',
                            'attendance*',
                            'present_attendance_list',
                            'absent_attendance_list',
                            'emp_delayin_earlyout*',
                            'daily_attendance_summary*',
                            'monthly_attendance_time_card*',
                        )
                            ? 'here show'
                            : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-card-list fs-2"></i>
                            <span class="menu-title ms-4"> Attendance</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read attendance')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('manual_attendance_input*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('manual_attendance_input')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Manual Attendance</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read attendance')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('attendance.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('attendance.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Attendance Report</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read attendance')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('present_attendance_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('present_attendance_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Present Report</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read attendance')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('absent_attendance_list*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('absent_attendance_list')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Absent Report</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read attendance')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('daily_attendance_summary*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('daily_attendance_summary')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Daily Attendance Summary</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read attendance')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('monthly_attendance_time_card*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('monthly_attendance_time_card')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Monthly Time Card</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read delayin earlyout')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('emp_delayin_earlyout.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('emp_delayin_earlyout.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Delay In Early Exit</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read timetable', 'read holiday'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('work_time*', 'promotion*', 'announcement*', 'holiday*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-card-list fs-2"></i>
                            <span class="menu-title ms-4">HR Admin Setup</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read timetable')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('work_time.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('work_time.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Set Timetable </span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read holiday')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('holiday.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('holiday.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Holiday</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['read monthly salary', 'read payroll head'])): ?>
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('payroll_formulas*', 'payroll*', 'set_salaries*', 'monthly_salaries*', 'payslips*', 'payslip_type*', 'income_head*', 'deduction_head*', 'allowance_option*', 'loan_option*', 'payroll_head*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-cash-stack fs-2"></i>
                            <span class="menu-title ms-4">Employee Payroll</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">

                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read set salaries')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('set_salaries.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('set_salaries.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Set Salaries</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read monthly salary')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('monthly_salaries.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('monthly_salaries.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Salary Sheet</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read payslip type')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('payslip_type.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('payslip_type.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Payslip Type</span>
                                    </a>
                                <?php endif; ?>
                                <!--end:Menu link-->

                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                
                                <!--end:Menu link-->
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read payroll head')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('payroll_head.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('payroll_head.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Payroll Head</span>
                                    </a>
                                <?php endif; ?>
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read payroll formula')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('payroll_formulas.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('payroll_formulas.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Payroll Formula</span>
                                    </a>
                                <?php endif; ?>
                                <!--begin:Menu link-->
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read payroll add')): ?>
                                    <a class="menu-link <?php echo e(request()->routeIs('payroll.*') ? 'active' : ''); ?>"
                                        href="<?php echo e(route('payroll.index')); ?>">
                                        <span class="menu-bullet">
                                            <span class="bullet bullet-dot"></span>
                                        </span>
                                        <span class="menu-title">Payroll Add</span>
                                    </a>
                                <?php endif; ?>

                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                <?php endif; ?>
                

                
                
                

                
                
                




                <!--begin:Menu item-->
                <!--<div class="menu-item pt-5">-->
                    <!--begin:Menu content-->
                <!--    <div class="menu-content">-->
                <!--        <span class="menu-heading fw-bold text-uppercase fs-7">Apps</span>-->
                <!--    </div>-->
                    <!--end:Menu content-->
                <!--</div>-->
                <!--end:Menu item-->

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write user management')): ?>
                    <!--begin:Menu item-->
                    <div data-kt-menu-trigger="click"
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('user-management.*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <span class="menu-link">
                            <i class="bi bi-person-fill-gear fs-2"></i>
                            <span class="menu-title ms-4">User Management</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <!--end:Menu link-->
                        <!--begin:Menu sub-->
                        <div class="menu-sub menu-sub-accordion">
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <a class="menu-link <?php echo e(request()->routeIs('user-management.users.*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('user-management.users.index')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Users</span>
                                </a>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <a class="menu-link <?php echo e(request()->routeIs('user-management.roles.*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('user-management.roles.index')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Roles</span>
                                </a>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                            <!--begin:Menu item-->
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <a class="menu-link <?php echo e(request()->routeIs('user-management.permissions.*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('user-management.permissions.index')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Permissions</span>
                                </a>
                                <!--end:Menu link-->
                            </div>
                            <div class="menu-item">
                                <!--begin:Menu link-->
                                <a class="menu-link <?php echo e(request()->routeIs('due.invoices.*') ? 'active' : ''); ?>"
                                    href="<?php echo e(route('due.invoices.index')); ?>">
                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>
                                    <span class="menu-title">Due Invoice List</span>
                                </a>
                                <!--end:Menu link-->
                            </div>
                            <!--end:Menu item-->
                        </div>
                        <!--end:Menu sub-->
                    </div>
                    <!--end:Menu item-->
                <?php endif; ?>
                <!--end:Menu item-->

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('write dbbackup')): ?>
                    <div
                        class="menu-item menu-accordion <?php echo e(request()->routeIs('our_backup_database.*') ? 'here show' : ''); ?>">
                        <!--begin:Menu link-->
                        <a class="menu-link <?php echo e(request()->routeIs('our_backup_database') ? 'active' : ''); ?>"
                            href="<?php echo e(route('our_backup_database')); ?>">
                            <i class="bi bi-database-check fs-2"></i>
                            <span class="menu-title ms-4">Database Backup</span>
                            
                        </a>
                        <!--end:Menu link-->
                    </div>

                    
                <?php endif; ?>
                

            </div>
        <?php endif; ?>
        <!--end::Menu-->
    </div>
    <!--end::Menu wrapper-->
</div>
<!--end::sidebar menu-->
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/layout/partials/sidebar-layout/sidebar/_menu.blade.php ENDPATH**/ ?>