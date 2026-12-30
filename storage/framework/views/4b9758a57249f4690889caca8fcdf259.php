<?php if(auth()->guard()->check()): ?>
    <?php
        $companySetting = \App\Models\CompanySetting::where('status', 1)
            ->orderBy('id', 'desc')
            ->first();

        $data['company_name']    = $companySetting->company_name;
        $data['company_address'] = $companySetting->company_address;
        $data['factory_address'] = $companySetting->factory_address;
        $data['company_mobile']  = $companySetting->company_mobile;
        $data['company_phone']  = $companySetting->company_phone;
        $data['company_logo_one'] = $companySetting->company_logo_two;
    ?>
<?php endif; ?>

<style>

    *{
        font-family: kalpurush, sans-serif !important;
    }
h1,h2,h3,h4,h5,h6{
    font-family: kalpurush, sans-serif !important;
}
    .pdf_title{
        font-size:14px !important;
        border:1px solid #000;
        display:inline-block;
        padding:2px 5px;
    }

</style>

<table width="100%">
    <tr>

        <td width="15%" >
            <img src="<?php echo e(public_path(Storage::url($data['company_logo_one']))); ?>"
                 height="85" width="136">
        </td>

        <td width="85%" align="right">

            <div style="
    font-family: kalpurush, sans-serif !important;
    font-size: 42px;
    
    margin: 0;
    padding: 0;
">
    <?php echo e($data['company_name']); ?>

</div>

            <p style="margin:0; padding:0; font-family: kalpurush, sans-serif !important; font-size:22px; ">
                 <?php echo e($data['company_mobile']); ?>, <?php echo e($data['company_phone']); ?>

                 <br>
                 এখানে অটো রিক্সার যাবতীয় যন্ত্রাংশ, মোটর সেট, চায়না ব্যাটারী পাইকারী ও খুচরা বিক্রয় করা হয়।
                 <br>
                <?php echo e($data['company_address']); ?>

                <br>
                <?php echo e($data['factory_address']); ?>

                <br>
               
            </p>

        </td>

    </tr>
</table><?php /**PATH /home/nrbsoftware/public_html/pos/bac/resources/views/pages/pdf/partials/header_pdf.blade.php ENDPATH**/ ?>