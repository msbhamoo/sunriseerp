<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#0b1a5c" />
        <title>Student &amp; Parent Login : <?php echo $name; ?></title>
        <!-- Favicon -->
        <link rel="icon" type="image/png" href="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png?v=2'); ?>">
        <link rel="shortcut icon" type="image/png" href="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png?v=2'); ?>">
        <!-- CSS -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/usertemplate/assets/bootstrap/css/bootstrap.min.css">
        
        <style>
            :root {
                --sr-navy: #0b1a5c;
                --sr-navy-deep: #060e36;
                --sr-crimson: #d61f1f;
                --sr-crimson-dark: #b91c1c;
                --sr-gold: #facc15;
                --sr-surface: #f5f7fc;
                --sr-border: #dce3f0;
                --sr-muted: #50607e;
            }
            body, html { margin: 0; padding: 0; height: 100%; font-family: 'Inter', sans-serif; background-color: var(--sr-surface); }
            h1, h2, h3, h4 { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
            .new-login-wrapper {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background:
                    radial-gradient(circle at 12% 18%, rgba(250, 204, 21, 0.14) 0%, transparent 45%),
                    radial-gradient(circle at 90% 85%, rgba(214, 31, 31, 0.08) 0%, transparent 45%),
                    var(--sr-surface);
                padding: 24px;
                box-sizing: border-box;
            }
            .new-login-card {
                display: flex;
                flex-direction: row;
                width: 100%;
                max-width: 1040px;
                background: #ffffff;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 24px 60px rgba(11, 26, 92, 0.14);
                border: 1px solid #e4eaf5;
                min-height: 610px;
            }
            .new-login-left {
                flex: 1.05;
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                position: relative;
                color: #ffffff;
                padding: 40px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }
            .new-login-left::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(circle at 82% 20%, rgba(250, 204, 21, 0.24) 0%, transparent 52%),
                    linear-gradient(155deg, rgba(6, 14, 54, 0.88) 0%, rgba(11, 26, 92, 0.92) 60%, rgba(6, 14, 54, 0.96) 100%);
                z-index: 1;
            }
            .new-login-left-content { position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; }
            .new-login-logo { display: inline-flex; align-items: center; gap: 12px; }
            .new-login-logo img { width: 58px; height: 58px; object-fit: contain; background: #ffffff; border-radius: 50%; padding: 4px; box-shadow: 0 8px 22px rgba(0, 0, 0, 0.25); }
            .sr-brand-stack strong { display: block; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; font-weight: 800; color: #ffffff; letter-spacing: 0.02em; line-height: 1.1; }
            .sr-brand-stack span { display: block; font-size: 11px; font-weight: 700; color: var(--sr-gold); letter-spacing: 0.06em; text-transform: uppercase; margin-top: 2px; }
            .new-login-right { flex: 0.95; padding: 46px 52px; display: flex; flex-direction: column; justify-content: center; background-color: #ffffff; position: relative; }
            .sr-back-home {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 13px;
                font-weight: 600;
                color: var(--sr-navy);
                text-decoration: none !important;
                margin-bottom: 22px;
                align-self: flex-start;
                padding: 5px 12px;
                border-radius: 999px;
                background: var(--sr-surface);
                border: 1px solid var(--sr-border);
                transition: all 0.2s ease;
            }
            .sr-back-home:hover { background: var(--sr-navy); color: #ffffff !important; border-color: var(--sr-navy); }
            
            .new-login-right h2 { font-size: 28px; font-weight: 800; color: var(--sr-navy); margin-top: 0; margin-bottom: 6px; letter-spacing: -0.02em; }
            .new-login-right h2::after { content: ''; display: block; width: 44px; height: 4px; border-radius: 99px; background: var(--sr-crimson); margin-top: 8px; }
            .new-login-right p.subtitle { font-size: 14.5px; color: var(--sr-muted); margin-bottom: 26px; margin-top: 10px; }
            
            .new-form-group { margin-bottom: 18px; position: relative; }
            .new-form-group label { display: flex; justify-content: space-between; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 11.5px; font-weight: 700; color: var(--sr-navy); text-transform: uppercase; margin-bottom: 7px; letter-spacing: 0.05em; }
            .new-form-group label a { color: var(--sr-crimson); text-decoration: none; text-transform: none; font-size: 12.5px; font-weight: 600; }
            .new-form-group label a:hover { text-decoration: underline; }
            .new-form-control { width: 100%; padding: 13px 15px 13px 42px; font-size: 14.5px; color: #1a2340; background-color: #f8faff; border: 1.5px solid var(--sr-border); border-radius: 12px; box-sizing: border-box; transition: all 0.2s ease; }
            .new-form-control:focus { outline: none; border-color: var(--sr-navy); background-color: #ffffff; box-shadow: 0 0 0 3px rgba(11, 26, 92, 0.12); }
            .new-form-icon { position: absolute; left: 15px; top: 39px; color: var(--sr-navy); opacity: 0.55; font-size: 15px; }
            
            .new-btn-submit {
                width: 100%;
                padding: 14px;
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 15px;
                font-weight: 700;
                color: #ffffff;
                background: linear-gradient(135deg, #d61f1f 0%, #b91c1c 100%);
                border: none;
                border-radius: 999px;
                cursor: pointer;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-top: 12px;
                box-shadow: 0 10px 24px rgba(214, 31, 31, 0.28);
            }
            .new-btn-submit:hover { transform: translateY(-2px); box-shadow: 0 14px 28px rgba(214, 31, 31, 0.36); }
            .new-btn-submit i { margin-left: 10px; transition: transform 0.2s; }
            .new-btn-submit:hover i { transform: translateX(4px); }
            
            .new-login-footer { margin-top: auto; text-align: center; font-size: 12px; color: var(--sr-muted); padding-top: 24px; }
            .new-login-footer span { margin: 0 8px; }
            .password-toggle { position: absolute; right: 15px; top: 39px; color: #64748b; cursor: pointer; }
            
            .mockup-card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border-radius: 16px;
                padding: 22px;
                display: inline-flex;
                align-items: flex-start;
                gap: 16px;
                margin-right: 18px;
                border: 1px solid rgba(255, 255, 255, 0.18);
                box-shadow: 0 12px 28px rgba(0, 0, 0, 0.2);
                width: 340px;
                white-space: normal;
                vertical-align: top;
            }
            .mockup-card-icon {
                width: 44px;
                height: 44px;
                background: rgba(250, 204, 21, 0.18);
                border: 1px solid rgba(250, 204, 21, 0.45);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--sr-gold);
                font-size: 19px;
                flex-shrink: 0;
            }
            .mockup-card-content h4 { font-size: 15.5px; font-weight: 700; color: #ffffff; margin: 0 0 6px 0; }
            .mockup-card-content p { font-size: 13px; line-height: 1.5; color: rgba(255, 255, 255, 0.84); margin: 0; }
            .left-footer-text { margin-top: 22px; font-size: 11px; font-weight: 700; color: rgba(250, 204, 21, 0.88); letter-spacing: 0.08em; text-transform: uppercase; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
            .left-footer-text .dot { width: 4px; height: 4px; background: var(--sr-gold); border-radius: 50%; }
            .m-logo { display: none; text-align: center; margin-bottom: 20px; }
            .m-logo img { width: 64px; height: 64px; object-fit: contain; }
            .new-alert { font-size: 13px; border-radius: 10px; padding: 11px 15px; margin-bottom: 18px; }
            .mobile-header-text { display: none; }
            
            @media (max-width: 768px) {
                .new-login-wrapper { padding: 0; align-items: flex-start; background-color: var(--sr-navy-deep); }
                .new-login-card { flex-direction: column; border-radius: 0; box-shadow: none; background: transparent; border: 0; }
                .new-login-left { height: 270px; padding: 28px 20px; flex: none; }
                .new-login-right { flex: 1; background-color: #ffffff; border-top-left-radius: 28px; border-top-right-radius: 28px; padding: 34px 24px; margin-top: -34px; z-index: 10; }
                .desktop-logo { display: none; }
                .m-logo { display: block; }
                .mockup-card, .left-footer-text { display: none; }
                .mobile-header-text { display: block; text-align: center; margin-top: 16px; }
                .mobile-header-text span { display: inline-block; background: rgba(250, 204, 21, 0.18); border: 1px solid rgba(250, 204, 21, 0.45); color: var(--sr-gold); padding: 4px 14px; border-radius: 999px; font-size: 11.5px; font-weight: 700; margin-bottom: 12px; }
                .mobile-header-text h1 { font-size: 24px; font-weight: 800; margin: 0; line-height: 1.2; color: #fff; }
            }
        </style>
    </head>
    <body>
        <div class="new-login-wrapper">
            <div class="new-login-card">
                
                <!-- Left Pane (Top on mobile) -->
                <div class="new-login-left" style="background-image: url('<?php echo base_url(); ?>uploads/school_content/login_image/<?php echo $school['user_login_page_background']; ?>');">
                    <div class="new-login-left-content">
                        <!-- Desktop Logo -->
                        <div class="new-login-logo desktop-logo">
                            <img src="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png'); ?>" alt="Sunrise School Crest">
                            <div class="sr-brand-stack">
                                <strong>SUNRISE</strong>
                                <span>School, Nechhwa &bull; ESTD. 2009</span>
                            </div>
                        </div>
                        
                        <!-- Mobile Header Text -->
                        <div class="mobile-header-text">
                            <span><i class="fa fa-institution"></i> <?php echo $school['name']; ?></span>
                            <h1>Welcome to<br><?php echo $school['name']; ?></h1>
                        </div>

                        <?php 
                        $CI =& get_instance();
                        $CI->load->model('holiday_model');
                        $all_holidays = $CI->holiday_model->get(null, null, 1);
                        $upcoming_holidays = array();
                        if (!empty($all_holidays)) {
                            foreach($all_holidays as $h) {
                                if(strtotime($h['from_date']) >= strtotime(date('Y-m-d'))) {
                                    $upcoming_holidays[] = $h;
                                }
                            }
                        }
                        $upcoming_holidays = array_slice($upcoming_holidays, 0, 3);
                        ?>

                        <!-- Holidays/Cards (Desktop only) -->
                        <?php if (!empty($upcoming_holidays)) { ?>
                        <div class="desktop-logo" style="margin-top: auto; max-width: 100%; overflow: hidden;">
                            <marquee direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();" style="margin-bottom: 20px; white-space: nowrap;">
                                <?php foreach ($upcoming_holidays as $holiday) { ?>
                                <div class="mockup-card">
                                    <div class="mockup-card-icon">
                                        <i class="fa fa-graduation-cap"></i>
                                    </div>
                                    <div class="mockup-card-content">
                                        <h4>Upcoming Holiday: <?php echo $holiday['description']; ?></h4>
                                        <p>School will be closed from <strong><?php echo date('M d, Y', strtotime($holiday['from_date'])); ?></strong> 
                                        <?php if($holiday['from_date'] != $holiday['to_date']) { echo " to <strong>" . date('M d, Y', strtotime($holiday['to_date'])) . "</strong>"; } ?>.</p>
                                    </div>
                                </div>
                                <?php } ?>
                            </marquee>
                            
                            <div class="left-footer-text">
                                <?php echo strtoupper($school['name']); ?>
                                <span class="dot"></span>
                                EXCELLENCE IN EDUCATION
                            </div>
                        </div>
                        <?php } else { ?>
                            <div class="desktop-logo" style="margin-top: auto;">
                                <div class="mockup-card">
                                    <div class="mockup-card-icon">
                                        <i class="fa fa-graduation-cap"></i>
                                    </div>
                                    <div class="mockup-card-content">
                                        <h4>Welcome to <?php echo $school['name']; ?></h4>
                                        <p>Empowering students with best-in-class education. Keep your academic journey ahead with high-quality, specialized learning.</p>
                                    </div>
                                </div>
                                <div class="left-footer-text">
                                    <?php echo strtoupper($school['name']); ?>
                                    <span class="dot"></span>
                                    EXCELLENCE IN EDUCATION
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- Right Pane (Bottom on mobile) -->
                <div class="new-login-right">
                    
                    <!-- Mobile Logo (Inside form card) -->
                    <div class="m-logo">
                        <img src="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png'); ?>" alt="Sunrise School Crest">
                    </div>

                    <a href="<?php echo base_url(); ?>" class="sr-back-home"><i class="fa fa-arrow-left"></i> Back to Website</a>
                    
                    <!-- Top border handle for mobile -->
                    <div style="width: 40px; height: 4px; background: #e2e8f0; border-radius: 2px; margin: -20px auto 30px auto; display: none;" class="d-md-block d-sm-block d-lg-none"></div>

                    <h2><?php echo $this->lang->line('user_login'); ?></h2>
                    <p class="subtitle">Access your portal to continue learning.</p>

                    <!-- Alerts -->
                    <?php if (isset($error_message)) { echo "<div class='alert alert-danger new-alert'>" . $error_message . "</div>"; } ?>
                    <?php if ($this->session->flashdata('message')) { echo "<div class='alert alert-success new-alert'>" . $this->session->flashdata('message') . "</div>"; } ?>

                    <!-- Form -->
                    <form action="<?php echo site_url('site/userlogin') ?>" method="post">
                        <?php echo $this->customlib->getCSRF(); ?>
                        
                        <div class="new-form-group">
                            <label for="email"><?php echo $this->lang->line('username'); ?></label>
                            <i class="fa fa-envelope new-form-icon"></i>
                            <input type="text" name="username" value="<?php echo set_value("username"); ?>" class="new-form-control" id="email" placeholder="Enter username" autocomplete="off">
                            <span class="text-danger" style="font-size: 12px;"><?php echo form_error('username'); ?></span>
                        </div>
                        
                        <div class="new-form-group">
                            <label for="password">
                                <?php echo $this->lang->line('password'); ?>
                                <a href="<?php echo site_url('site/ufpassword') ?>"><?php echo $this->lang->line('forgot_password'); ?>?</a>
                            </label>
                            <i class="fa fa-lock new-form-icon"></i>
                            <input type="password" name="password" value="<?php echo set_value("password"); ?>" class="new-form-control" id="password" placeholder="Enter password" autocomplete="off">
                            <i class="fa fa-eye password-toggle" onclick="togglePassword()"></i>
                            <span class="text-danger" style="font-size: 12px;"><?php echo form_error('password'); ?></span>
                        </div>

                        <?php if ($is_captcha) { ?>
                        <div class="new-form-group" style="display: flex; gap: 15px; align-items: flex-end;">
                            <div style="flex: 1;">
                                <label><?php echo $this->lang->line('captcha'); ?></label>
                                <input type="text" name="captcha" placeholder="<?php echo $this->lang->line('captcha'); ?>" autocomplete="off" class="new-form-control" id="captcha">
                                <span class="text-danger" style="font-size: 12px;"><?php echo form_error('captcha'); ?></span>
                            </div>
                            <div style="flex: 1; display: flex; align-items: center; gap: 10px;">
                                <span id="captcha_image" style="background: #f7fafc; padding: 5px; border-radius: 8px; border: 1px solid #e2e8f0; display: inline-block;"><?php echo $captcha_image; ?></span>
                                <span class="fa fa-refresh" style="cursor: pointer; color: #fbc18c; font-size: 20px;" title="<?php echo $this->lang->line('refresh_captcha') ?>" onclick="refreshCaptcha()"></span>
                            </div>
                        </div>
                        <?php } ?>
                        
                        <button type="submit" class="new-btn-submit">
                            <?php echo $this->lang->line('sign_in'); ?> <i class="fa fa-arrow-right"></i>
                        </button>
                    </form>

                    <!-- Footer -->
                    <div class="new-login-footer">
                        <?php if(!empty($school['phone'])){ ?>
                        <span><i class="fa fa-phone"></i> <?php echo $school['phone']; ?></span>
                        <?php } ?>
                        <?php if(!empty($school['email'])){ ?>
                        <span><i class="fa fa-envelope"></i> <?php echo $school['email']; ?></span>
                        <?php } ?>
                        <div style="margin-top: 10px; font-size: 11px;">&copy; <?php echo date('Y'); ?> <?php echo $school['name']; ?>. All Rights Reserved.</div>
                    </div>
                </div>
            </div>
        </div>
        
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/js/jquery-1.11.1.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/usertemplate/assets/bootstrap/js/bootstrap.min.js"></script>
        <script>
            function togglePassword() {
                const passwordInput = document.getElementById('password');
                const toggleIcon = document.querySelector('.password-toggle');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            }
            function refreshCaptcha(){
                $.ajax({
                    type: "POST",
                    url: "<?php echo base_url('site/refreshCaptcha'); ?>",
                    data: {},
                    success: function(captcha){
                        $("#captcha_image").html(captcha);
                    }
                });
            }
            function copy(email, password) {
                document.getElementById("email").value = email;
                document.getElementById("password").value = password;
            }

            // Add loader on form submit
            $(document).ready(function() {
                $('form').on('submit', function() {
                    var btn = $(this).find('button[type="submit"]');
                    btn.prop('disabled', true);
                    btn.html('<i class="fa fa-spinner fa-spin"></i> Signing In...');
                });
            });
        </script>
    </body>
</html>