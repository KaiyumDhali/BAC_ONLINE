<!--begin::Navbar-->
<div class="app-navbar flex-shrink-0">
    <!--begin::Search-->
    
    <!--end::Search-->
    <!--begin::Activities-->
	
    <!--end::Activities-->
    <!--begin::Notifications-->
	<div class="app-navbar-item ms-1 ms-md-4">
        <!--begin::Menu- wrapper-->
        
        <?php echo $__env->make('partials/menus/_notifications-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <!--end::Menu wrapper-->
    </div>
    <!--end::Notifications-->
    <!--begin::Chat-->
	
    <!--end::Chat-->
    <!--begin::My apps links-->
	
    <!--end::My apps links-->
    <!--begin::User menu-->
	<div class="app-navbar-item ms-1 ms-md-4" id="kt_header_user_menu_toggle">
        <!--begin::Menu wrapper-->
		<div class="cursor-pointer symbol symbol-35px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
            <?php if(Auth::user()->profile_photo_url): ?>
                <img src="<?php echo e(\Auth::user()->profile_photo_url); ?>" class="rounded-3" alt="user" />
            <?php else: ?>
                <div class="symbol-label fs-3 <?php echo e(app(\App\Actions\GetThemeType::class)->handle('bg-light-? text-?', Auth::user()->name)); ?>">
                    <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                </div>
            <?php endif; ?>
        </div>
        <?php echo $__env->make('partials/menus/_user-account-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <!--end::Menu wrapper-->
    </div>
    <!--end::User menu-->
    <!--begin::Header menu toggle-->
	<div class="app-navbar-item d-lg-none ms-2 me-n2" title="Show header menu">
		<div class="btn btn-flex btn-icon btn-active-color-primary w-30px h-30px" id="kt_app_header_menu_toggle"><?php echo getIcon('element-4', 'fs-1'); ?></div>
    </div>
    <!--end::Header menu toggle-->
	<!--begin::Aside toggle-->
	<!--end::Header menu toggle-->
</div>
<!--end::Navbar-->
<?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/layout/partials/sidebar-layout/header/_navbar.blade.php ENDPATH**/ ?>