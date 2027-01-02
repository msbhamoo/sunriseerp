<?php
$sr_school_name = !empty($school_setting->name) ? $school_setting->name : 'Sunrise Education Group, Nechhwa';
$sr_active      = isset($active_menu) ? $active_menu : '';
$sr_logo        = base_url('backend/themes/default/images/sunrise/opt/logo-160.png');

$sr_menu_groups = array(
    array(
        'label' => 'About Us',
        'slugs' => array('about', 'gallery', 'contact', 'cbse_disclosure'),
        'items' => array(
            array('label' => 'Our Vision, Mission & Values', 'url' => site_url('page/about')),
            array('label' => 'Photo Gallery & Events',       'url' => site_url('page/gallery')),
            array('label' => 'CBSE Mandatory Disclosure',    'url' => site_url('cbse_disclosure')),
            array('label' => 'Annual Calendar',              'url' => site_url('annual_calendar')),
            array('label' => 'Contact & Campus Visit',       'url' => site_url('page/contact')),
        ),
    ),
    array(
        'label' => 'Facilities',
        'slugs' => array('facilities', 'transport', 'academics'),
        'items' => array(
            array('label' => 'Campus & Smart Classrooms',    'url' => site_url('page/facilities')),
            array('label' => 'Academics & CBSE Wings',       'url' => site_url('page/academics')),
            array('label' => 'Science, Coding & Robotics',   'url' => site_url('page/facilities')),
            array('label' => 'Safe GPS Transport',           'url' => site_url('page/transport')),
        ),
    ),
    array(
        'label' => 'Results',
        'slugs' => array('examresult', 'cbseexam'),
        'items' => array(
            array('label' => 'CLAT 2027 Historic Results',   'url' => base_url() . '#clat-2027'),
            array('label' => 'Exam Results Portal',          'url' => site_url('examresult')),
            array('label' => 'Press & News Highlights',      'url' => base_url() . '#in-the-news'),
        ),
    ),
    array(
        'label' => 'Admission',
        'slugs' => array('admission', 'fee-structure'),
        'items' => array(
            array('label' => 'Apply Online (2027-28)',       'url' => site_url('online_admission')),
            array('label' => 'Apply for SSAT Scholarship',   'url' => site_url('scholarshipregister')),
            array('label' => 'Admission Process & Docs',     'url' => site_url('page/admission')),
            array('label' => 'Fee Structure 2027-28',        'url' => site_url('page/fee-structure')),
        ),
    ),
    array(
        'label' => 'Login',
        'slugs' => array(),
        'items' => array(
            array('label' => 'Student Login',                'url' => site_url('site/userlogin')),
            array('label' => 'Parent Login',                 'url' => site_url('site/userlogin')),
        ),
    ),
);
?>
<header class="sr-header">
    <link href="<?php echo base_url(); ?>backend/toast-alert/toastr.css" rel="stylesheet"/>
    <script src="<?php echo base_url(); ?>backend/toast-alert/toastr.js"></script>
    <style type="text/css">
        form .form-bottom button.btn { min-width: 105px; }
        form .form-bottom .input-error { border-color: #d03e3e; color: #d03e3e; }
        form.gauthenticate-form { display: none; }
    </style>

    <div class="sr-container">
        <div class="sr-header-inner">
            <a class="sr-brand" href="<?php echo base_url(); ?>" aria-label="<?php echo htmlspecialchars($sr_school_name, ENT_QUOTES, 'UTF-8'); ?> Home">
                <img src="<?php echo $sr_logo; ?>" alt="<?php echo htmlspecialchars($sr_school_name, ENT_QUOTES, 'UTF-8'); ?> Crest"/>
                <span class="sr-brand-text">
                    <span class="sr-brand-name">SUNRISE</span>
                    <span class="sr-brand-sub">SCHOOL, NECHHWA</span>
                </span>
            </a>

            <nav aria-label="Main navigation" class="sr-mega-nav">
                <a href="<?php echo base_url(); ?>" class="sr-nav-link <?php echo ($sr_active === 'home' || empty($sr_active)) ? 'is-active' : ''; ?>">Home</a>

                <?php foreach ($sr_menu_groups as $group) {
                    $g_active = in_array($sr_active, $group['slugs'], true);
                    ?>
                    <div class="sr-dd" data-sr-dd>
                        <button type="button" class="sr-dd-trigger <?php echo $g_active ? 'is-active' : ''; ?>" aria-haspopup="true" aria-expanded="false">
                            <span><?php echo htmlspecialchars($group['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="sr-dd-caret" aria-hidden="true">&#9660;</span>
                        </button>
                        <div class="sr-dd-panel" role="menu">
                            <?php foreach ($group['items'] as $sub) { ?>
                                <a href="<?php echo $sub['url']; ?>" role="menuitem"><?php echo htmlspecialchars($sub['label'], ENT_QUOTES, 'UTF-8'); ?></a>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>
            </nav>

            <div class="sr-nav-cta-wrap">
                <a href="<?php echo site_url('scholarshipregister'); ?>" class="sr-btn sr-btn-outline-navy sr-btn-sm sr-btn-hide-mobile">
                    Apply for SSAT
                </a>
                <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn sr-btn-navy sr-btn-sm sr-btn-sheen sr-btn-hide-mobile" style="background:#0b1a5c;color:#ffffff !important;">
                    <span style="position:relative;z-index:2;color:#ffffff !important;">Enroll Now</span>
                    <span class="sr-sheen-bar" aria-hidden="true"></span>
                </a>
                <button type="button" class="sr-burger" id="srMobileToggle" aria-expanded="false" aria-controls="srMobileNav" aria-label="Toggle navigation menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>

    <div class="sr-mobile-nav" id="srMobileNav">
        <ul>
            <li class="<?php echo ($sr_active === 'home' || empty($sr_active)) ? 'active' : ''; ?>">
                <a href="<?php echo base_url(); ?>"><span>Home</span><i class="fa fa-angle-right"></i></a>
            </li>
            <?php foreach ($sr_menu_groups as $group) { ?>
                <li class="sr-mob-group-label"><?php echo htmlspecialchars($group['label'], ENT_QUOTES, 'UTF-8'); ?></li>
                <?php foreach ($group['items'] as $sub) { ?>
                    <li>
                        <a href="<?php echo $sub['url']; ?>" class="sr-mob-sublink">
                            <span><?php echo htmlspecialchars($sub['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <i class="fa fa-angle-right"></i>
                        </a>
                    </li>
                <?php } ?>
            <?php } ?>
        </ul>
        <div class="sr-mobile-nav-actions">
            <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn sr-btn-crimson">
                Enroll Now &mdash; 2027-28
            </a>
            <a href="<?php echo site_url('site/userlogin'); ?>" class="sr-btn sr-btn-outline-navy">
                <i class="fa fa-user-circle"></i> Student / Parent Login
            </a>
        </div>
    </div>
</header>

<!---   Guest Signup  --->
<div id="myModal" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-header-small">
                <button type="button" class="close closebtnmodal" data-dismiss="modal">&times;</button>
                <h4><?php echo $this->lang->line('guest_registration'); ?></h4>
            </div>
            <form action="<?php echo base_url() . 'course/guestsignup'; ?>" method="post" class="signupform" id="signupform">
                <div class="modal-body">
                    <div class="form-group">
                        <label><?php echo $this->lang->line('name'); ?></label><small class="req"> *</small>
                        <input type="text" class="form-control reg_name" name="name" id="name" autocomplete="off">
                        <span class="text-danger" id="error_refno"></span>
                    </div>
                    <div class="form-group mb10">
                        <label><?php echo $this->lang->line('email_id'); ?></label><small class="req"> *</small>
                        <input type="text" class="form-control reg_email" name="email" id="email" autocomplete="off">
                        <span class="text-danger" id="error_dob"></span>
                    </div>
                    <div class="form-group mb10">
                        <label><?php echo $this->lang->line('password'); ?></label><small class="req"> *</small>
                        <input type="password" class="form-control reg_password" name="password" id="password" autocomplete="off">
                        <span class="text-danger" id="error_dob"></span>
                    </div>
                    <div id="load_signup_captcha"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="modalclosebtn btn mdbtn" onclick="openmodal()"><?php echo $this->lang->line('login'); ?></button>
                    <button type="submit" id="signupformbtn" class="onlineformbtn mdbtn" data-loading-text="<i class='fa fa-spinner fa-spin '></i> wait..."><?php echo $this->lang->line('signup'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!---   Guest Login  --->
<div id="loginmodal" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-header-small">
                <button type="button" class="close closebtnmodal" data-dismiss="modal">&times;</button>
                <h4><?php echo $this->lang->line('guest') . ' ' . $this->lang->line('login'); ?></h4>
            </div>
            <div>
                <form action="<?php echo site_url('course/guestlogin'); ?>" method="post" class="loginform" id="loginform" autocomplete="off">
                    <div class="modal-body">
                        <div class="form-group mb10">
                            <label><?php echo $this->lang->line('email_id'); ?></label><small class="req"> *</small>
                            <input type="text" class="form-control login_email" name="username" id="username" autocomplete="off">
                            <span class="text-danger" id="error_dob"></span>
                        </div>
                        <div class="form-group mb10">
                            <label><?php echo $this->lang->line('password'); ?></label><small class="req"> *</small>
                            <input type="password" class="form-control login_password" name="password" id="password" autocomplete="off">
                            <input type="hidden" class="form-control" name="checkout_status" id="checkout_status" autocomplete="off">
                            <span class="text-danger" id="error_dob"></span>
                        </div>
                        <div id="load_login_captcha"></div>
                    </div>
                    <div class="modal-footer">
                        <a href="#" class="pull-left forgotbtn" data-toggle="modal" data-target="#forgotmodal"><i class="fa fa-key"></i> <?php echo $this->lang->line('forgot_password'); ?></a>
                        <button type="button" class="signup modalclosebtn btn mdbtn" data-dismiss="modal"><?php echo $this->lang->line('signup'); ?></button>
                        <button type="submit" id="loginformbtn" class="onlineformbtn mdbtn" data-loading-text="<i class='fa fa-spinner fa-spin '></i> wait..."><?php echo $this->lang->line('submit'); ?></button>
                        <div class="col-lg-12 col-md-12">
                            <div class="admin-text">
                                <a href="<?php echo site_url('site/userlogin'); ?>" target="_blank"><i class="fa fa-users"></i> <?php echo $this->lang->line('student_parent_login'); ?></a>
                            </div>
                        </div>
                    </div>
                </form>

                <form action="<?php echo site_url('course/user_submit_login'); ?>" method="post" class="gauthenticate-form" id="gauthenticate-form">
                    <div class="modal-body">
                        <div class="form-group mb10">
                            <label><?php echo $this->lang->line('verification_code'); ?></label><small class="req"> *</small>
                            <input type="text" class="form-control gauth_code" name="gauth_code" id="gauth_code" autocomplete="off">
                            <span class="text-danger" id="error_gauth_code"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="#" class="pull-left forgotbtn" data-toggle="modal" data-target="#forgotmodal"><i class="fa fa-key"></i> <?php echo $this->lang->line('forgot_password'); ?></a>
                        <button type="button" class="signup modalclosebtn btn mdbtn" data-dismiss="modal"><?php echo $this->lang->line('signup'); ?></button>
                        <button type="submit" id="loginformbtn" class="onlineformbtn mdbtn" data-loading-text="<i class='fa fa-spinner fa-spin '></i> wait..."><?php echo $this->lang->line('submit'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="forgotmodal" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header modal-header-small">
                <button type="button" class="close closebtnmodal" data-dismiss="modal">&times;</button>
                <h4><?php echo $this->lang->line('forgot_password'); ?></h4>
            </div>
            <form action="#" method="post" class="forgotform" id="forgotform">
                <div class="modal-body">
                    <div class="form-group mb10">
                        <label><?php echo $this->lang->line('email_id'); ?></label><small class="req"> *</small>
                        <input type="email" class="form-control" name="username" id="email" autocomplete="off">
                        <span class="text-danger" id="error_email"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="modalclosebtn btn mdbtn" onclick="openmodal()"><?php echo $this->lang->line('login'); ?></button>
                    <button type="submit" id="forgotformbtn" class="onlineformbtn mdbtn" data-loading-text="<i class='fa fa-spinner fa-spin '></i> wait..."><?php echo $this->lang->line('submit'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
$(document).ready(function () {
    $('#myModal,#forgotmodal,#loginmodal').modal({
        backdrop: 'static',
        keyboard: false,
        show: false
    });
});
</script>
