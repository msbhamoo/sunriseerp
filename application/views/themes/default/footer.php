<?php $cookie_consent = $this->customlib->cookie_consent();
if (!empty($cookie_consent)) { ?>
<div id="cookieConsent" class="cookieConsent">
    <?php echo $cookie_consent; ?> <a href="<?php echo base_url() . 'page/cookie-policy'; ?>" target="_blank"></a> <a onclick="setsitecookies()" class="cookieConsentOK"><?php echo $this->lang->line('accept'); ?></a>
</div>
<?php } ?>

<?php
$sr_school_name = !empty($school_setting->name) ? $school_setting->name : 'Sunrise International Public School';
$sr_phone_raw   = !empty($school_setting->phone) ? $school_setting->phone : '9828512821';
$sr_phone_clean = preg_replace('/[^0-9+]/', '', preg_split('~[/,;|]~', $sr_phone_raw)[0]);
$sr_phone_tel   = (strlen($sr_phone_clean) === 10) ? '+91' . $sr_phone_clean : $sr_phone_clean;
$sr_email       = !empty($school_setting->email) ? $school_setting->email : 'sunriseschool33@gmail.com';
$sr_address     = !empty($school_setting->address) ? $school_setting->address : 'Nechhwa, Dist. Sikar, Rajasthan';
$sr_footer_text = !empty($front_setting->footer_text)
    ? $front_setting->footer_text
    : '&copy; ' . date('Y') . ' ' . htmlspecialchars($sr_school_name, ENT_QUOTES, 'UTF-8') . ', Nechhwa. All rights reserved.';
?>

<footer class="sr-footer">
<?php if ($this->module_lib->hasModule('online_course') && $this->module_lib->hasActive('online_course')) { ?>
    <script src="<?php echo base_url(); ?>backend/js/online_course.js"></script>
<?php } ?>
    <div class="sr-container">
        <div class="sr-footer-grid">
            <div class="sr-footer-brand">
                <a class="sr-brand" href="<?php echo base_url(); ?>" style="padding:0;">
                    <img src="<?php echo base_url('backend/themes/default/images/sunrise/opt/logo-160.png'); ?>" alt="<?php echo htmlspecialchars($sr_school_name, ENT_QUOTES, 'UTF-8'); ?>" style="background:#fff;border-radius:50%;padding:4px;"/>
                    <span class="sr-brand-text">
                        <span class="sr-brand-name" style="color:#fff;">Sunrise School, Nechhwa</span>
                        <span class="sr-brand-sub" style="color:#facc15;">ESTD. 2009 &bull; Continuous Learning</span>
                    </span>
                </a>
                <p>Nurturing confident, disciplined, and future-ready learners in Nechhwa, Sikar through strong CBSE academics, modern labs, sports, and values-based education.</p>
                <ul class="sr-footer-social">
                    <?php
                    $has_social = (!empty($front_setting->whatsapp_url) || !empty($front_setting->fb_url) || !empty($front_setting->twitter_url) || !empty($front_setting->youtube_url) || !empty($front_setting->linkedin_url) || !empty($front_setting->instagram_url) || !empty($front_setting->pinterest_url));
                    if ($has_social) {
                        $this->view('/themes/default/social_media');
                    }
                    if (empty($front_setting->fb_url)) { ?>
                        <li><a href="https://www.facebook.com/sunriseeduhubnechhwa/" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a></li>
                    <?php }
                    if (empty($front_setting->whatsapp_url)) { ?>
                        <li><a href="https://wa.me/919828512821" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa fa-whatsapp"></i></a></li>
                    <?php } ?>
                    <li><a href="https://www.google.com/maps/place/Sunrise+International+Public+School/data=!4m2!3m1!1s0x0:0x6ccf70cd70a06601?sa=X&ved=1t:2428&ictx=111" target="_blank" rel="noopener" aria-label="Google Maps Location"><i class="fa fa-map-marker"></i></a></li>
                </ul>
            </div>

            <div>
                <h3>Explore</h3>
                <ul class="sr-footer-links">
                    <li><a href="<?php echo base_url(); ?>"><i class="fa fa-angle-right"></i> Home</a></li>
                    <li><a href="<?php echo site_url('page/about'); ?>"><i class="fa fa-angle-right"></i> About Us</a></li>
                    <li><a href="<?php echo site_url('page/academics'); ?>"><i class="fa fa-angle-right"></i> Academics</a></li>
                    <li><a href="<?php echo site_url('page/facilities'); ?>"><i class="fa fa-angle-right"></i> Campus Facilities</a></li>
                    <li><a href="<?php echo site_url('page/gallery'); ?>"><i class="fa fa-angle-right"></i> Photo Gallery</a></li>
                    <li><a href="<?php echo site_url('page/contact'); ?>"><i class="fa fa-angle-right"></i> Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h3>Quick Links</h3>
                <ul class="sr-footer-links">
                    <?php if (!empty($footer_menus)) {
                        foreach ($footer_menus as $fm) {
                            $top_new_tab = !empty($fm['open_new_tab']) ? "target='_blank' rel='noopener'" : '';
                            $url = !empty($fm['ext_url']) ? $fm['ext_url_link'] : site_url($fm['page_url']);
                            ?>
                            <li><a href="<?php echo $url; ?>" <?php echo $top_new_tab; ?>><i class="fa fa-angle-right"></i> <?php echo htmlspecialchars($fm['menu'], ENT_QUOTES, 'UTF-8'); ?></a></li>
                        <?php }
                    } else { ?>
                        <li><a href="<?php echo site_url('online_admission'); ?>"><i class="fa fa-angle-right"></i> Online Admission</a></li>
                        <li><a href="<?php echo site_url('page/fee-structure'); ?>"><i class="fa fa-angle-right"></i> Fee Structure</a></li>
                        <li><a href="<?php echo site_url('page/transport'); ?>"><i class="fa fa-angle-right"></i> Transport Routes</a></li>
                        <li><a href="<?php echo site_url('annual_calendar'); ?>"><i class="fa fa-angle-right"></i> Annual Calendar</a></li>
                        <li><a href="<?php echo site_url('examresult'); ?>"><i class="fa fa-angle-right"></i> Exam Results</a></li>
                        <li><a href="<?php echo site_url('cbse_disclosure'); ?>"><i class="fa fa-angle-right"></i> CBSE Disclosure</a></li>
                    <?php } ?>
                </ul>
            </div>

            <div>
                <h3>Contact Us</h3>
                <ul class="sr-footer-contact">
                    <li>
                        <i class="fa fa-map-marker"></i>
                        <a href="https://www.google.com/maps/place/Sunrise+International+Public+School/data=!4m2!3m1!1s0x0:0x6ccf70cd70a06601?sa=X&ved=1t:2428&ictx=111" target="_blank" rel="noopener"><?php echo htmlspecialchars($sr_address, ENT_QUOTES, 'UTF-8'); ?></a>
                    </li>
                    <li>
                        <i class="fa fa-phone"></i>
                        <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($sr_phone_raw, ENT_QUOTES, 'UTF-8'); ?></a>
                    </li>
                    <li>
                        <i class="fa fa-envelope-o"></i>
                        <a href="mailto:<?php echo htmlspecialchars($sr_email, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($sr_email, ENT_QUOTES, 'UTF-8'); ?></a>
                    </li>
                    <li>
                        <i class="fa fa-clock-o"></i>
                        <span>Mon &ndash; Sat: 8:00 AM &ndash; 2:30 PM</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="sr-footer-bottom">
        <div class="sr-container">
            <div class="sr-footer-bottom-inner">
                <div><?php echo $sr_footer_text; ?></div>
                <div>
                    <a href="<?php echo site_url('cbse_disclosure'); ?>">Mandatory Disclosure</a>
                    &nbsp;&bull;&nbsp;
                    <a href="<?php echo site_url('site/userlogin'); ?>">Portal Login</a>
                    &nbsp;&bull;&nbsp;
                    <a href="<?php echo site_url('page/complain'); ?>">Grievance / Feedback</a>
                </div>
            </div>
        </div>
    </div>
    <a class="scrollToTop" href="#" aria-label="Scroll back to top"><i class="fa fa-angle-up"></i></a>
</footer>

<!-- Sticky Mobile Quick Action Bar (phones only) -->
<nav class="sr-mobile-action-bar" aria-label="Quick contact actions">
    <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" class="sr-mab-btn sr-mab-call">
        <i class="fa fa-phone"></i><span>Call</span>
    </a>
    <a href="https://wa.me/919828512821" target="_blank" rel="noopener" class="sr-mab-btn sr-mab-wa">
        <i class="fa fa-whatsapp"></i><span>WhatsApp</span>
    </a>
    <a href="<?php echo site_url('online_admission'); ?>" class="sr-mab-btn sr-mab-apply">
        <i class="fa fa-pencil-square-o"></i><span>Apply Now</span>
    </a>
</nav>

<?php if (!empty($setting_data[0]['front_side_whatsapp'])) {
    $waurl  = 'https://wa.me/';
    $mobile = $setting_data[0]['front_side_whatsapp_mobile'];
    $url    = $waurl . $mobile;
    $today  = strtotime(date('H:i:s'));

    $show_hide = 1;
    if (!empty($setting_data[0]['front_side_whatsapp_from']) && !empty($setting_data[0]['front_side_whatsapp_to'])) {
        $from = strtotime($setting_data[0]['front_side_whatsapp_from']);
        $to   = strtotime($setting_data[0]['front_side_whatsapp_to']);
        $show_hide = ($today >= $from && $today <= $to) ? 1 : 0;
    }
    if ($show_hide) { ?>
        <a href="<?php echo $url; ?>" class="bootom-whatsapp" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
            <svg height="38px" width="38px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                <path style="fill:#fff;" d="M0,512l35.31-128C12.359,344.276,0,300.138,0,254.234C0,114.759,114.759,0,255.117,0S512,114.759,512,254.234S395.476,512,255.117,512c-44.138,0-86.51-14.124-124.469-35.31L0,512z"></path>
                <path style="fill:#55CD6C;" d="M137.71,430.786l7.945,4.414c32.662,20.303,70.621,32.662,110.345,32.662c115.641,0,211.862-96.221,211.862-213.628S371.641,44.138,255.117,44.138S44.138,137.71,44.138,254.234c0,40.607,11.476,80.331,32.662,113.876l5.297,7.945l-20.303,74.152L137.71,430.786z"></path>
                <path style="fill:#fff;" d="M187.145,135.945l-16.772-0.883c-5.297,0-10.593,1.766-14.124,5.297c-7.945,7.062-21.186,20.303-24.717,37.959c-6.179,26.483,3.531,58.262,26.483,90.041s67.09,82.979,144.772,105.048c24.717,7.062,44.138,2.648,60.028-7.062c12.359-7.945,20.303-20.303,22.952-33.545l2.648-12.359c0.883-3.531-0.883-7.945-4.414-9.71l-55.614-25.6c-3.531-1.766-7.945-0.883-10.593,2.648l-22.069,28.248c-1.766,1.766-4.414,2.648-7.062,1.766c-15.007-5.297-65.324-26.483-92.69-79.448c-0.883-2.648-0.883-5.297,0.883-7.062l21.186-23.834c1.766-2.648,2.648-6.179,1.766-8.828l-25.6-57.379C193.324,138.593,190.676,135.945,187.145,135.945"></path>
            </svg>
        </a>
    <?php }
} ?>

<script>
    function setsitecookies() {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url(); ?>welcome/setsitecookies",
            data: {},
            success: function () {
                $('.cookieConsent').hide();
            }
        });
    }
    function check_cookie_name(name) {
        var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
        if (match) {
            $('.cookieConsent').hide();
        } else {
            $('.cookieConsent').show();
        }
    }
    check_cookie_name('sitecookies');
</script>
