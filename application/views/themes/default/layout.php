<!DOCTYPE html>
<html dir="<?php echo (!empty($front_setting->is_active_rtl)) ? 'rtl' : 'ltr'; ?>" lang="<?php echo (!empty($front_setting->is_active_rtl)) ? 'ar' : 'en'; ?>">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <?php
        $sr_school_name = !empty($school_setting->name) ? $school_setting->name : 'Sunrise International Public School';
        $sr_is_home     = isset($sr_is_home) ? (bool) $sr_is_home : (!empty($page['is_homepage']));
        $sr_fullbleed   = !empty($sr_fullbleed) || $sr_is_home;
        $sr_page_title  = !empty($page['title']) ? $page['title'] : $sr_school_name;
        if ($sr_is_home) {
            $sr_suffix = (stripos($sr_school_name, 'nechhwa') !== false) ? ', Sikar' : ', Nechhwa, Sikar';
            $sr_doc_title = $sr_school_name . $sr_suffix . ' | Best CBSE English Medium School';
        } elseif (stripos($sr_page_title, 'sunrise') === false) {
            $sr_doc_title = $sr_page_title . ' | ' . $sr_school_name;
        } else {
            $sr_doc_title = $sr_page_title;
        }
        $sr_meta_desc = !empty($page['meta_description'])
            ? $page['meta_description']
            : 'Sunrise International Public School, Nechhwa (Sikar, Rajasthan) — a premier CBSE English medium school offering smart classrooms, strong academic foundation, sports, robotics, safe GPS transport, and holistic development.';
        $sr_meta_keys = !empty($page['meta_keyword'])
            ? $page['meta_keyword']
            : 'Sunrise International Public School Nechhwa, best CBSE school in Nechhwa, top school in Sikar, English medium school Nechhwa, CBSE admission 2027-28 Sikar, Sunrise Education Group';
        $sr_canonical = current_url();
        $sr_og_image  = base_url('backend/themes/default/images/sunrise/opt/og-sunrise-nechhwa.jpg');
        ?>
        <title><?php echo htmlspecialchars($sr_doc_title, ENT_QUOTES, 'UTF-8'); ?></title>
        <meta name="title" content="<?php echo htmlspecialchars(!empty($page['meta_title']) ? $page['meta_title'] : $sr_doc_title, ENT_QUOTES, 'UTF-8'); ?>">
        <meta name="keywords" content="<?php echo htmlspecialchars($sr_meta_keys, ENT_QUOTES, 'UTF-8'); ?>">
        <meta name="description" content="<?php echo htmlspecialchars($sr_meta_desc, ENT_QUOTES, 'UTF-8'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="<?php echo htmlspecialchars($sr_canonical, ENT_QUOTES, 'UTF-8'); ?>">

        <!-- Open Graph / Social SEO -->
        <meta property="og:type" content="website">
        <meta property="og:title" content="<?php echo htmlspecialchars($sr_doc_title, ENT_QUOTES, 'UTF-8'); ?>">
        <meta property="og:description" content="<?php echo htmlspecialchars($sr_meta_desc, ENT_QUOTES, 'UTF-8'); ?>">
        <meta property="og:url" content="<?php echo htmlspecialchars($sr_canonical, ENT_QUOTES, 'UTF-8'); ?>">
        <meta property="og:image" content="<?php echo htmlspecialchars($sr_og_image, ENT_QUOTES, 'UTF-8'); ?>">
        <meta property="og:site_name" content="<?php echo htmlspecialchars($sr_school_name, ENT_QUOTES, 'UTF-8'); ?>">

        <!-- Structured Data (Schema.org School) -->
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "School",
          "name": "<?php echo addslashes($sr_school_name); ?>",
          "url": "<?php echo rtrim(base_url(), '/'); ?>",
          "logo": "<?php echo base_url($front_setting->logo ?? 'backend/themes/default/images/sunrise/hero-campus.jpg'); ?>",
          "image": "<?php echo $sr_og_image; ?>",
          "description": "<?php echo addslashes($sr_meta_desc); ?>",
          "telephone": "<?php echo addslashes(!empty($school_setting->phone) ? $school_setting->phone : '+91-9828512821'); ?>",
          "email": "<?php echo addslashes(!empty($school_setting->email) ? $school_setting->email : 'sunriseschool33@gmail.com'); ?>",
          "sameAs": [
            "https://www.facebook.com/sunriseeduhubnechhwa/"
          ],
          "hasMap": "https://www.google.com/maps/place/Sunrise+International+Public+School/data=!4m2!3m1!1s0x0:0x6ccf70cd70a06601?sa=X&ved=1t:2428&ictx=111",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?php echo addslashes(!empty($school_setting->address) ? $school_setting->address : 'Nechhwa'); ?>",
            "addressLocality": "Nechhwa, Sikar",
            "addressRegion": "Rajasthan",
            "addressCountry": "IN"
          }
        }
        </script>

        <link rel="icon" type="image/png" href="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png?v=2'); ?>">
        <link rel="shortcut icon" type="image/png" href="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png?v=2'); ?>">
        <link rel="apple-touch-icon" href="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png?v=2'); ?>">

        <!-- Google Fonts: Plus Jakarta Sans & Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

        <link href="<?php echo $base_assets_url; ?>css/bootstrap.min.css" rel="stylesheet">
        <link href="<?php echo $base_assets_url; ?>css/owl.carousel.css" rel="stylesheet">
        <link href="<?php echo $base_assets_url; ?>css/font-awesome.min.css" rel="stylesheet">
        <link href="<?php echo $base_assets_url; ?>css/style.css" rel="stylesheet">
        <link href="<?php echo $base_assets_url; ?>css/sunrise-modern.css?v=6.6" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo base_url(); ?>backend/dist/css/ss-print.css">
        <link rel="stylesheet" href="<?php echo $base_assets_url; ?>datepicker/bootstrap-datepicker3.css"/>
        <script src="<?php echo base_url(); ?>backend/dist/js/moment.min.js"></script>
        <link href="<?php echo $base_assets_url; ?>css/dropify.min.css" rel="stylesheet">
        <script src="<?php echo base_url(); ?>backend/custom/jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>backend/dist/js/dropify.min.js"></script>
        <script type="text/javascript">
            var base_url = "<?php echo base_url() ?>";
        </script>
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>backend/dist/css/bootstrap-select.min.css">
        <script type="text/javascript" src="<?php echo base_url(); ?>backend/dist/js/bootstrap-select.min.js"></script>
        <script type="text/javascript">
        $(function () {
            $('.languageselectpicker').selectpicker();
        });
        </script>
        <?php if (!empty($front_setting->is_active_rtl)) { ?>
            <link href="<?php echo $base_assets_url; ?>rtl/bootstrap-rtl.min.css" rel="stylesheet">
            <link href="<?php echo $base_assets_url; ?>rtl/style-rtl.css" rel="stylesheet">
        <?php } ?>

        <?php if ($this->module_lib->hasModule('online_course') && $this->module_lib->hasActive('online_course')) { ?>
            <link rel="stylesheet" href="<?php echo $base_assets_url; ?>css/online-course.css"/>
        <?php } ?>

        <?php echo $front_setting->google_analytics ?? ''; ?>
        <?php $currency_symbol = $this->customlib->getSchoolCurrencyFormat(); ?>
    </head>
    <body class="sr-body">
        <div class="sr-scroll-progress" id="srScrollProgress" aria-hidden="true"></div>
        <?php
        $sr_phone_raw   = !empty($school_setting->phone) ? $school_setting->phone : '9828512821';
        $sr_phone_clean = preg_replace('/[^0-9+]/', '', preg_split('~[/,;|]~', $sr_phone_raw)[0]);
        if (strlen($sr_phone_clean) === 10) {
            $sr_phone_tel = '+91' . $sr_phone_clean;
        } else {
            $sr_phone_tel = $sr_phone_clean;
        }
        $sr_email = !empty($school_setting->email) ? $school_setting->email : 'sunriseschool33@gmail.com';
        ?>

        <!-- Top Utility Bar -->
        <div class="sr-topbar">
            <div class="sr-container">
                <div class="sr-topbar-inner">
                    <div class="sr-topbar-left">
                        <span class="sr-topbar-badge"><i class="fa fa-star"></i> Admissions Open 2027-28</span>
                        <a href="mailto:<?php echo htmlspecialchars($sr_email, ENT_QUOTES, 'UTF-8'); ?>">
                            <i class="fa fa-envelope-o"></i> <?php echo htmlspecialchars($sr_email, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                        <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>">
                            <i class="fa fa-phone"></i> <?php echo htmlspecialchars($sr_phone_raw, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </div>
                    <div class="sr-topbar-right">
                        <ul class="sr-topbar-social">
                            <?php $this->view('/themes/default/social_media'); ?>
                        </ul>

                        <?php if ($this->module_lib->hasModule('online_course') && $this->module_lib->hasActive('online_course')) { ?>
                            <?php if ($active_menu == 'online_course' && !empty($currencies)) { ?>
                                <div class="currency-icon-list">
                                    <select class="languageselectpicker currency_list" id="currencySwitcher" name="currency">
                                        <?php foreach ($currencies as $currencie_value) { ?>
                                            <option value="<?php echo $currencie_value->id; ?>" <?php echo ($currencie_value->id == $this->customlib->getSchoolCurrency()) ? 'selected' : ''; ?>>
                                                <?php echo $currencie_value->short_name . ' (' . $currencie_value->symbol . ')'; ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            <?php } ?>
                            <?php if ($active_menu == 'online_course') { ?>
                                <div class="dropdown" style="display:inline-block;">
                                    <div class="shop-chart" data-toggle="dropdown">
                                        <a href="#" class="dropdown-toggle">
                                            <i class="fa fa-shopping-cart"></i>
                                            <?php
                                            $cartdata = $this->cart->contents();
                                            if (!empty($cartdata)) {
                                                echo '<span id="item_count_replace">' . count($cartdata) . '</span>';
                                            }
                                            ?>
                                            <span id="item_count_replace_show" class="hide"></span>
                                        </a>
                                    </div>
                                    <div class="dropdown-menu shop-chart-top13">
                                        <div class="cart-wrapper cart-list" id="card_data_list_hide">
                                            <ul><div id="card_data_list"></div></ul>
                                        </div>
                                        <div class="cart-wrapper cart-list" id="card_data_list_show">
                                            <ul>
                                                <?php
                                                if (!empty($cartdata)) {
                                                    foreach ($cartdata as $cvalue) {
                                                        $course_data = $this->customlib->getCourseDetail($cvalue['id']);
                                                        if (!empty($course_data)) {
                                                            $course_price = amountFormat($cvalue['price']);
                                                            $thumbnail = ($course_data['course_thumbnail'] != '')
                                                                ? base_url('uploads/course/course_thumbnail/' . $course_data['course_thumbnail'])
                                                                : base_url('backend/images/wordicon.png');
                                                            ?>
                                                            <li>
                                                                <div class="cartitem">
                                                                    <div class="item-image">
                                                                        <a href="<?php echo base_url('course/coursedetail/' . $course_data['slug']); ?>"><img src="<?php echo $thumbnail; ?>" alt="" class="img-responsive"></a>
                                                                    </div>
                                                                    <div class="cartdetail">
                                                                        <a href="<?php echo base_url('course/coursedetail/' . $course_data['slug']); ?>">
                                                                            <div class="course-name"><?php echo $course_data['title']; ?></div>
                                                                            <div class="courseprice"><?php echo $currency_symbol . $course_price; ?></div>
                                                                        </a>
                                                                        <a class="btn btn-warning btn-xs pull-right" title="<?php echo $this->lang->line('delete'); ?>" onclick="removecartheader('<?php echo $cvalue['rowid']; ?>')"><i class="fa fa-trash-o"></i></a>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <?php
                                                        }
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        </div>
                                        <div class="cart-footer">
                                            <div class="focarttotal-price">
                                                <b id="card_total_amount">
                                                    <?php
                                                    $course_total = amountFormat($this->cart->total());
                                                    echo $this->lang->line('total') . ' ' . $currency_symbol . $course_total;
                                                    if (empty($cartdata)) {
                                                        echo '<p><small>' . $this->lang->line('your_cart_is_empty_please_add_courses') . '</small></p>';
                                                    }
                                                    ?>
                                                </b>
                                                <span id="total_course"><?php echo !empty($cartdata) ? ($this->cart->total_items() . ' ' . $this->lang->line('item')) : ''; ?></span>
                                            </div>
                                            <a href="<?php echo base_url('cart'); ?>" class="gotocartbtn btn btn-success"><?php echo $this->lang->line('go_to_cart'); ?></a>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>

                        <?php
                        $guest_login = !empty($course_setting->guest_login) ? $course_setting->guest_login : 0;
                        if ($this->module_lib->hasModule('online_course') && $this->module_lib->hasActive('online_course')) {
                            if ($guest_login == 0) {
                                if (!empty($setting_data[0]['student_panel_login'])) { ?>
                                    <a class="sr-portal-link" href="<?php echo base_url('site/userlogin'); ?>"><i class="fa fa-user-circle"></i> Parent / Student Login</a>
                                <?php }
                            } else {
                                if (!$this->session->userdata('student')) { ?>
                                    <a class="sr-portal-link" onclick="openmodal()"><i class="fa fa-user-circle"></i> <?php echo $this->lang->line('login'); ?></a>
                                <?php } else { ?>
                                    <a class="sr-portal-link" href="<?php echo base_url('course/logout'); ?>"><?php echo $this->lang->line('logout'); ?></a>
                                <?php }
                            }
                        } else {
                            if (!empty($setting_data[0]['student_panel_login'])) { ?>
                                <a class="sr-portal-link" href="<?php echo base_url('site/userlogin'); ?>"><i class="fa fa-user-circle"></i> Parent / Student Login</a>
                            <?php }
                        } ?>
                    </div>
                </div>
            </div>
        </div>

        <?php echo $header; ?>

        <?php if (!$sr_fullbleed) { echo $slider; } ?>

        <?php if ($sr_fullbleed): ?>
            <main class="sr-fullbleed-main" id="main-content">
                <?php echo $content; ?>
            </main>
        <?php else: ?>
            <main class="container sr-inner-main" id="main-content">
                <div class="row">
                    <?php
                    $page_colomn = !empty($page_side_bar) ? 'col-md-9 col-sm-9' : 'col-md-12';
                    ?>
                    <div class="<?php echo $page_colomn; ?>">
                        <?php echo $content; ?>
                    </div>
                    <?php if (!empty($page_side_bar)) { ?>
                        <div class="col-md-3 col-sm-3">
                            <div class="sidebar">
                                <?php
                                $sidebar_opts = json_decode($front_setting->sidebar_options ?? '[]');
                                if (is_array($sidebar_opts) && in_array('news', $sidebar_opts)) { ?>
                                    <div class="catetab"><?php echo $this->lang->line('latest_news'); ?></div>
                                    <div class="newscontent">
                                        <div class="tickercontainer">
                                            <div class="mask">
                                                <ul id="ticker01" class="newsticker">
                                                    <?php if (!empty($banner_notices)) {
                                                        foreach ($banner_notices as $banner_notice_value) { ?>
                                                            <li><a href="<?php echo site_url('read/' . $banner_notice_value['slug']); ?>">
                                                                <div class="datenews"><?php echo date('d', strtotime($banner_notice_value['date'])); ?><span><?php echo date('M', strtotime($banner_notice_value['date'])); ?></span></div>
                                                                <?php echo htmlspecialchars($banner_notice_value['title'], ENT_QUOTES, 'UTF-8'); ?>
                                                            </a></li>
                                                        <?php }
                                                    } ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <?php if (is_array($sidebar_opts) && in_array('complain', $sidebar_opts)) { ?>
                                    <div class="complain">
                                        <a href="<?php echo site_url('page/complain'); ?>"><i class="fa fa-pencil-square"></i> <?php echo $this->lang->line('complain'); ?></a>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </main>
        <?php endif; ?>

        <?php echo $footer; ?>

        <!-- Lightbox Modal for Gallery -->
        <div class="sr-lightbox" id="srLightbox" role="dialog" aria-modal="true" aria-label="Image preview">
            <button type="button" class="sr-lightbox-close" id="srLightboxClose" aria-label="Close image preview">&times;</button>
            <img src="" alt="Campus preview" id="srLightboxImg">
        </div>

        <script src="<?php echo $base_assets_url; ?>js/bootstrap.min.js"></script>
        <script src="<?php echo $base_assets_url; ?>js/owl.carousel.min.js"></script>
        <script type="text/javascript" src="<?php echo $base_assets_url; ?>js/jquery.waypoints.min.js"></script>
        <script type="text/javascript" src="<?php echo $base_assets_url; ?>js/jquery.counterup.min.js"></script>
        <script src="<?php echo $base_assets_url; ?>js/ss-lightbox.js"></script>
        <script src="<?php echo $base_assets_url; ?>js/custom.js"></script>
        <script type="text/javascript" src="<?php echo $base_assets_url; ?>datepicker/bootstrap-datepicker.min.js"></script>
        <script type="text/javascript">
            (function () {
                var toggle = document.getElementById('srMobileToggle');
                var panel  = document.getElementById('srMobileNav');
                if (toggle && panel) {
                    toggle.addEventListener('click', function () {
                        var isOpen = panel.classList.toggle('is-open');
                        toggle.classList.toggle('is-open', isOpen);
                        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                        document.body.classList.toggle('sr-menu-open', isOpen);
                    });
                }

                // Animated dropdown menu click / keyboard support
                var dropdowns = document.querySelectorAll('[data-sr-dd]');
                dropdowns.forEach(function (dd) {
                    var btn = dd.querySelector('.sr-dd-trigger');
                    if (!btn) return;
                    btn.addEventListener('click', function (e) {
                        e.stopPropagation();
                        var willOpen = !dd.classList.contains('is-open');
                        dropdowns.forEach(function (other) {
                            other.classList.remove('is-open');
                            var ob = other.querySelector('.sr-dd-trigger');
                            if (ob) ob.setAttribute('aria-expanded', 'false');
                        });
                        if (willOpen) {
                            dd.classList.add('is-open');
                            btn.setAttribute('aria-expanded', 'true');
                        }
                    });
                });
                document.addEventListener('click', function () {
                    dropdowns.forEach(function (dd) {
                        dd.classList.remove('is-open');
                        var b = dd.querySelector('.sr-dd-trigger');
                        if (b) b.setAttribute('aria-expanded', 'false');
                    });
                });

                var lightbox = document.getElementById('srLightbox');
                var lbImg    = document.getElementById('srLightboxImg');
                var lbClose  = document.getElementById('srLightboxClose');
                if (lightbox && lbImg) {
                    document.addEventListener('click', function (e) {
                        var trigger = e.target.closest ? e.target.closest('[data-sr-lightbox]') : null;
                        if (trigger) {
                            e.preventDefault();
                            lbImg.src = trigger.getAttribute('data-sr-lightbox');
                            lbImg.alt = trigger.getAttribute('data-sr-caption') || 'Campus gallery photo';
                            lightbox.classList.add('is-open');
                        }
                    });
                    if (lbClose) {
                        lbClose.addEventListener('click', function () {
                            lightbox.classList.remove('is-open');
                            lbImg.src = '';
                        });
                    }
                    lightbox.addEventListener('click', function (e) {
                        if (e.target === lightbox) {
                            lightbox.classList.remove('is-open');
                            lbImg.src = '';
                        }
                    });
                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
                            lightbox.classList.remove('is-open');
                            lbImg.src = '';
                        }
                    });
                }

                // Scroll progress bar & sticky header state
                var progressBar = document.getElementById('srScrollProgress');
                var headerEl    = document.querySelector('header.sr-header');
                function onScrollUI() {
                    var scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
                    var docHeight = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
                    if (progressBar) {
                        progressBar.style.width = Math.min(100, (scrollTop / docHeight) * 100) + '%';
                    }
                    if (headerEl) {
                        if (scrollTop > 18) headerEl.classList.add('is-scrolled');
                        else headerEl.classList.remove('is-scrolled');
                    }
                }
                window.addEventListener('scroll', onScrollUI, { passive: true });
                onScrollUI();

                // Full-page multi-directional scroll reveal animation
                var revealItems = document.querySelectorAll('.sr-reveal, .sr-reveal-left, .sr-reveal-right, .sr-reveal-scale');
                if ('IntersectionObserver' in window && revealItems.length) {
                    var io = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                io.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
                    revealItems.forEach(function (el) { io.observe(el); });
                } else {
                    revealItems.forEach(function (el) { el.classList.add('is-visible'); });
                }

                // CLAT 2027 Auto-scroll Pause / Play toggle
                var clatMarquee = document.getElementById('srClatMarquee');
                var clatToggle  = document.getElementById('srClatToggle');
                if (clatMarquee && clatToggle) {
                    clatToggle.addEventListener('click', function () {
                        var paused = clatMarquee.classList.toggle('is-paused');
                        clatToggle.setAttribute('aria-pressed', paused ? 'true' : 'false');
                        clatToggle.innerHTML = paused
                            ? '<i class="fa fa-play"></i> <span>Play</span>'
                            : '<i class="fa fa-pause"></i> <span>Pause</span>';
                    });
                }

                // Interactive Top Performers Showcase
                var perfSlides = [
                    { img: base_url + 'backend/themes/default/images/sunrise/opt/clat-kavita.webp',       cat: 'CLAT 2027 Result',             stat: 'AIR 799',   sub: '108/120 • All India OBC Rank 103',       title: 'Kavita Doot',      desc: 'Achieved alongside Class XII with just 6 months of dedicated preparation at Sunrise Education Group, Nechhwa.' },
                    { img: base_url + 'backend/themes/default/images/sunrise/opt/clat-karishma.webp',     cat: 'CLAT 2027 Result',             stat: 'SC Rank 289', sub: '99.25/120 • Rajasthan Category Rank 35', title: 'Karishma Mew',     desc: 'Ganeri, Sikar — balancing board preparation with focused law entrance mentoring.' },
                    { img: base_url + 'backend/themes/default/images/sunrise/opt/award-shweta-rank1.webp',cat: 'Sarvodaya Vichar Exam 2026',   stat: 'Raj. Rank 1', sub: 'RBSE Ajmer • First in Rajasthan',        title: 'Shweta (Class XI)',desc: 'Topped the entire state of Rajasthan while Meenal (VIII) & Navya (VII) took Sikar District 1st & 3rd.' },
                    { img: base_url + 'backend/themes/default/images/sunrise/opt/award-sewa-boys.webp',   cat: 'Ideathon / Startup Quest 2026',stat: '₹25,000',   sub: 'Block 1st • District 3rd • State Sel.',  title: 'Team VOLTGUARD',   desc: 'Pritam Singh, Kartik Dhaka & Yuvraj — electrical live-wire safety innovation qualifying for State.' },
                    { img: base_url + 'backend/themes/default/images/sunrise/opt/alumni-omprakash-icg.webp',cat: 'Alumni Pride',               stat: 'Asst. Cmdt',sub: 'Indian Coast Guard (ICG) • 2020 Batch',  title: 'Omprakash Thalor', desc: 'From Sunrise classrooms in Nechhwa to serving the nation as a commissioned defence officer.' }
                ];
                var perfImg = document.getElementById('srPerfImg');
                if (perfImg) {
                    var perfIdx = 0;
                    function setPerf(i) {
                        perfIdx = i;
                        var s = perfSlides[i];
                        perfImg.style.opacity = '0.35';
                        setTimeout(function () {
                            perfImg.src = s.img;
                            perfImg.alt = s.title;
                            perfImg.style.opacity = '1';
                        }, 120);
                        document.getElementById('srPerfCat').textContent = s.cat;
                        document.getElementById('srPerfStat').textContent = s.stat;
                        document.getElementById('srPerfStatSub').textContent = s.sub;
                        document.getElementById('srPerfTitle').textContent = s.title;
                        document.getElementById('srPerfDesc').textContent = s.desc;
                        document.querySelectorAll('.sr-perf-tab').forEach(function (t) {
                            t.classList.toggle('is-active', parseInt(t.getAttribute('data-perf-idx'), 10) === i);
                        });
                        document.querySelectorAll('.sr-perf-dot').forEach(function (d) {
                            d.classList.toggle('is-active', parseInt(d.getAttribute('data-perf-idx'), 10) === i);
                        });
                    }
                    document.querySelectorAll('[data-perf-idx]').forEach(function (el) {
                        el.addEventListener('click', function () {
                            setPerf(parseInt(el.getAttribute('data-perf-idx'), 10));
                        });
                    });
                    setInterval(function () {
                        setPerf((perfIdx + 1) % perfSlides.length);
                    }, 5200);
                }

                // Interactive Facilities Tabbed Switcher
                var facSlides = [
                    { kicker: '01 / Academics',  title: 'Smart Classrooms & Mentoring',   desc: 'Digital interactive boards, well-ventilated rooms, and structured CBSE English medium mentoring designed for clear concepts.', pill: '86 Experienced Educators', img: base_url + 'backend/themes/default/images/sunrise/about-classroom.jpg' },
                    { kicker: '02 / Innovation', title: 'Modern Science Laboratories',    desc: 'Hands-on Physics, Chemistry, and Biology labs where students learn by doing experiments safely under faculty supervision.', pill: 'Practical CBSE Labs',     img: base_url + 'backend/themes/default/images/sunrise/opt/science-lab.webp' },
                    { kicker: '03 / Technology', title: 'Coding & STEM Robotics Studio',  desc: 'Introducing logical thinking, programming basics, and real-world innovation models like our State-qualifying VOLTGUARD team.', pill: 'State-Level Innovators',  img: base_url + 'backend/themes/default/images/sunrise/opt/coding-robotics.webp' },
                    { kicker: '04 / Athletics',  title: 'Sports Grounds & Fitness',       desc: 'Expansive grounds for football, cricket, and track events—proud host of the 6th State-Level Para Volleyball Championship 2027.', pill: 'State Host Campus',       img: base_url + 'backend/themes/default/images/sunrise/opt/sports-athletics.webp' },
                    { kicker: '05 / Culture',    title: 'Music, Fine Arts & Speaking',    desc: 'Dedicated spaces fostering painting, music, stage confidence, and inter-school English extempore excellence.', pill: 'Holistic Growth',         img: base_url + 'backend/themes/default/images/sunrise/opt/music-arts.webp' }
                ];
                var facImg = document.getElementById('srFacImg');
                if (facImg) {
                    document.querySelectorAll('[data-fac-idx]').forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            var i = parseInt(btn.getAttribute('data-fac-idx'), 10);
                            var f = facSlides[i];
                            document.getElementById('srFacKicker').textContent = f.kicker;
                            document.getElementById('srFacTitle').textContent  = f.title;
                            document.getElementById('srFacDesc').textContent   = f.desc;
                            document.getElementById('srFacPill').textContent   = f.pill;
                            facImg.src = f.img;
                            facImg.alt = f.title;
                            document.querySelectorAll('[data-fac-idx]').forEach(function (b) {
                                b.classList.toggle('is-active', b === btn);
                            });
                        });
                    });
                }

                // Animated trust counters
                var counters = document.querySelectorAll('[data-sr-count]');
                if ('IntersectionObserver' in window && counters.length) {
                    var cio = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (!entry.isIntersecting) return;
                            var el = entry.target;
                            var target = parseInt(el.getAttribute('data-sr-count'), 10);
                            var suffix = el.getAttribute('data-sr-suffix') || '';
                            var start = null;
                            var dur = 900;
                            function step(ts) {
                                if (!start) start = ts;
                                var p = Math.min((ts - start) / dur, 1);
                                var val = Math.floor(target * (1 - Math.pow(1 - p, 3)));
                                el.innerHTML = val + (suffix ? '<span>' + suffix + '</span>' : '');
                                if (p < 1) requestAnimationFrame(step);
                            }
                            requestAnimationFrame(step);
                            cio.unobserve(el);
                        });
                    }, { threshold: 0.4 });
                    counters.forEach(function (c) { cio.observe(c); });
                }
            })();

            $(document).on('change', '.currency_list', function () {
                let currency_id = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: base_url + 'welcome/changeCurrencyFormat',
                    data: {'currency_id': currency_id},
                    dataType: 'json',
                    success: function () {
                        window.location.reload();
                    }
                });
            });
        </script>
    </body>
</html>
