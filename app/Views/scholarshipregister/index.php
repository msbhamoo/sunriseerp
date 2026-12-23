<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($selected_exam['title']) ? htmlspecialchars($selected_exam['title']) : 'Scholarship Exam Registration'; ?></title>
    <meta name="description" content="Online registration for <?php echo isset($selected_exam['title']) ? htmlspecialchars($selected_exam['title']) : 'Sunrise Scholarship Exam'; ?>.">

    <link rel="stylesheet" href="<?php echo base_url('backend/bootstrap/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0F4C81;
            --primary-dark: #0A355C;
            --primary-soft: #EFF6FF;
            --accent: #059669;
            --bg: #F1F5F9;
            --surface: #FFFFFF;
            --border: #E2E8F0;
            --text: #0F172A;
            --muted: #64748B;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            max-width: 100%;
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        /* Header */
        .site-header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text);
            min-width: 0;
        }
        .brand-wrap:hover, .brand-wrap:focus { text-decoration: none; color: var(--text); }
        .brand-logo {
            height: 38px;
            max-width: 100px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .brand-text {
            min-width: 0;
        }
        .brand-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .brand-sub {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
            display: block;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }
        .btn-portal {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--primary);
            background: var(--primary-soft);
            border: 1px solid #BFDBFE;
            text-decoration: none;
            transition: background 0.15s;
        }
        .btn-portal:hover {
            background: #DBEAFE;
            color: var(--primary-dark);
            text-decoration: none;
        }

        /* Main Container */
        .page-main {
            padding: 24px 0 40px;
        }

        /* Compact Exam Banner (Top) */
        .exam-banner {
            background: linear-gradient(135deg, #0F4C81 0%, #1E3A8A 100%);
            color: #FFFFFF;
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }
        .exam-banner-tag {
            display: inline-block;
            background: rgba(255, 255, 255, 0.18);
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 6px;
        }
        .exam-banner h1 {
            margin: 0 0 4px;
            font-size: 22px;
            font-weight: 800;
            color: #FFFFFF;
            line-height: 1.25;
        }
        .exam-banner p {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.88);
        }
        .exam-fee-pill {
            background: #10B981;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            padding: 7px 14px;
            border-radius: 8px;
            white-space: nowrap;
        }

        /* Cards */
        .card-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            margin-bottom: 20px;
        }
        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin: 0 0 4px;
        }
        .card-subtitle {
            font-size: 13.5px;
            color: var(--muted);
            margin: 0 0 20px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 16px;
        }
        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .field-label .req {
            color: #DC2626;
        }
        .field-input {
            width: 100%;
            height: 46px;
            padding: 10px 14px;
            font-size: 15px;
            color: var(--text);
            background: #FFFFFF;
            border: 1.5px solid #CBD5E1;
            border-radius: 9px;
            transition: border-color 0.15s, box-shadow 0.15s;
            box-shadow: none;
            -webkit-appearance: none;
        }
        .field-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 76, 129, 0.14);
        }
        select.field-input {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23475569' d='M6 8.8L1.2 4l1.1-1.1L6 6.6l3.7-3.7L10.8 4z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 34px;
        }
        .btn-submit {
            width: 100%;
            height: 50px;
            background: var(--primary);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 6px;
            transition: background 0.15s;
        }
        .btn-submit:hover {
            background: var(--primary-dark);
        }

        /* Info List (Sidebar) */
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .info-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px solid #F1F5F9;
        }
        .info-list li:last-child { border-bottom: none; padding-bottom: 0; }
        .info-list li:first-child { padding-top: 0; }
        .info-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }
        .info-meta {
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
        }
        .info-val {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        /* Help Box */
        .help-box {
            background: #F8FAFC;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
            margin-top: 16px;
        }
        .help-links {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }
        .btn-help {
            flex: 1;
            min-width: 120px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .btn-help:hover { text-decoration: none; }
        .btn-call { background: #FFFFFF; color: var(--text); border: 1px solid var(--border); }
        .btn-wa { background: #059669; color: #FFFFFF; }
        .btn-wa:hover { color: #FFFFFF; background: #047857; }

        /* FAQ Accordion */
        .faq-item {
            border: 1px solid var(--border);
            border-radius: 10px;
            margin-bottom: 10px;
            background: var(--surface);
            overflow: hidden;
        }
        .faq-q {
            padding: 14px 16px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .faq-a {
            display: none;
            padding: 0 16px 14px;
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.55;
        }
        .faq-item.open .faq-a { display: block; }
        .faq-item.open .faq-q i { transform: rotate(180deg); }

        .site-footer {
            text-align: center;
            padding: 20px 15px 30px;
            font-size: 12.5px;
            color: var(--muted);
        }

        @media (max-width: 768px) {
            .page-main { padding: 14px 0 28px; }
            .exam-banner { padding: 16px; border-radius: 12px; margin-bottom: 14px; }
            .exam-banner h1 { font-size: 18px; }
            .card-box { padding: 18px 15px; border-radius: 12px; margin-bottom: 14px; }
            .field-input { font-size: 16px; height: 46px; }
            .brand-sub { display: none; }
            .brand-name { font-size: 13.5px; }
        }
        @media (max-width: 420px) {
            .brand-text { display: none; }
        }
    </style>
</head>
<body>

<?php
    $exam_title = !empty($selected_exam['title']) ? $selected_exam['title'] : 'Sunrise Scholarship & Admission Test';
    $exam_code  = !empty($selected_exam['exam_code']) ? $selected_exam['exam_code'] : 'SSAT-2026';
    $exam_center = !empty($selected_exam['exam_center']) ? $selected_exam['exam_center'] : 'Main School Campus & Designated District Centers';
    $is_paid = !empty($selected_exam['is_paid']) && $selected_exam['is_paid'] == 1;
    $fee_label = $is_paid ? ('Fee: Rs. ' . number_format((float)$selected_exam['registration_fee'], 0)) : 'Free Registration';

    $exam_date_label = '20 December 2026 (Sunday), 11:00 AM - 1:00 PM';
    if (!empty($selected_exam['schedules'])) {
        foreach ($selected_exam['schedules'] as $sc) {
            if (!empty($sc['exam_date']) && strtotime($sc['exam_date'])) {
                $exam_date_label = date('d M Y (l), h:i A', strtotime($sc['exam_date']));
                break;
            }
        }
    }
    $school_display_name = !empty($sch_setting[0]['name']) ? $sch_setting[0]['name'] : 'Sunrise International Public School';
?>

<!-- Clean Header -->
<header class="site-header">
    <div class="container">
        <div class="header-inner">
            <a href="<?php echo base_url(); ?>" class="brand-wrap">
                <img src="<?php echo base_url('uploads/scholarship_materials/ssat_logo.png'); ?>" alt="Exam Logo" class="brand-logo">
                <div class="brand-text">
                    <div class="brand-name"><?php echo htmlspecialchars($school_display_name); ?></div>
                    <span class="brand-sub">Sunrise Career Academy &bull; <?php echo htmlspecialchars($exam_code); ?></span>
                </div>
            </a>
            <div class="header-actions">
                <a href="<?php echo site_url('scholarshipregister/portal'); ?>" class="btn-portal">
                    <i class="fa fa-user-circle"></i> Student Portal
                </a>
            </div>
        </div>
    </div>
</header>

<main class="page-main">
    <div class="container">

        <!-- Compact Exam Banner -->
        <div class="exam-banner">
            <div>
                <span class="exam-banner-tag"><?php echo htmlspecialchars($exam_code); ?> &bull; Online Application</span>
                <h1><?php echo htmlspecialchars($exam_title); ?></h1>
                <p><i class="fa fa-calendar"></i> <?php echo htmlspecialchars($exam_date_label); ?> &nbsp;&bull;&nbsp; Eligible: Classes 5th to 11th</p>
            </div>
            <div class="exam-fee-pill">
                <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($fee_label); ?>
            </div>
        </div>

        <div class="row">
            <!-- Registration Form (First on Mobile, Left on Desktop) -->
            <div class="col-md-7">
                <div class="card-box" id="register">
                    <h2 class="card-title">Student Registration Form</h2>
                    <p class="card-subtitle">Fill in the details below to generate your Roll Number and Admit Card immediately.</p>

                    <?php if (isset($registration_closed) && $registration_closed) { ?>
                        <div class="alert alert-danger text-center" style="border-radius: 10px; padding: 20px;">
                            <h4 style="margin: 0 0 6px; font-weight: 700;"><i class="fa fa-ban"></i> Registrations Closed</h4>
                            <p style="margin: 0;">Online registration for <?php echo htmlspecialchars($exam_title); ?> has concluded.</p>
                        </div>
                    <?php } else { ?>

                        <div id="sibling_notice_box" style="display: none; margin-bottom: 16px;"></div>

                        <form id="scholarship_register_form" action="<?php echo site_url('scholarshipregister/submit'); ?>" method="POST">
                            <?php if (!empty($selected_exam) && isset($is_direct_link) && $is_direct_link) { ?>
                                <input type="hidden" name="exam_id" value="<?php echo $selected_exam['id']; ?>">
                            <?php } else { ?>
                                <div class="form-group">
                                    <label class="field-label">Select Exam <span class="req">*</span></label>
                                    <select name="exam_id" class="field-input" required>
                                        <?php if (!empty($exams)) {
                                            foreach ($exams as $e) { ?>
                                                <option value="<?php echo $e['id']; ?>" <?php echo ($selected_exam_id == $e['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($e['title']); ?> (<?php echo htmlspecialchars($e['exam_code']); ?>)
                                                </option>
                                            <?php }
                                        } ?>
                                    </select>
                                </div>
                            <?php } ?>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="field-label" for="form_candidate_name">Student Full Name <span class="req">*</span></label>
                                        <input type="text" id="form_candidate_name" name="candidate_name" class="field-input" placeholder="Enter student full name" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="field-label" for="form_father_name">Father's Name <span class="req">*</span></label>
                                        <input type="text" id="form_father_name" name="father_name" class="field-input" placeholder="Enter father's name" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="field-label" for="form_candidate_mobile">Mobile Number (WhatsApp) <span class="req">*</span></label>
                                        <input type="tel" id="form_candidate_mobile" name="mobile" inputmode="numeric" maxlength="10" pattern="\d{10}" class="field-input" placeholder="10-digit mobile number" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="field-label" for="form_class_id">Present Class <span class="req">*</span></label>
                                        <select id="form_class_id" name="class_id" class="field-input" required>
                                            <option value="">Select Class</option>
                                            <?php foreach ($classList as $c) { ?>
                                                <option value="<?php echo $c['id']; ?>">Class <?php echo htmlspecialchars($c['class']); ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-5">
                                    <div class="form-group">
                                        <label class="field-label" for="form_school_type">School Type <span class="req">*</span></label>
                                        <select name="school_type" id="form_school_type" class="field-input" required>
                                            <option value="">Select Type</option>
                                            <option value="Private">Private</option>
                                            <option value="Government">Government</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-7">
                                    <div class="form-group">
                                        <label class="field-label" for="form_school_name">School Name <span class="req">*</span></label>
                                        <input type="text" id="form_school_name" name="school_name" class="field-input" placeholder="Type your school name" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="field-label" for="form_district">District <span class="req">*</span></label>
                                        <select name="city" id="form_district" class="field-input" required>
                                            <option value="">Select District</option>
                                            <option value="Jodhpur">Jodhpur</option>
                                            <option value="Barmer">Barmer</option>
                                            <option value="Sikar">Sikar</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="field-label" for="form_tehsil">Tehsil</label>
                                        <input type="text" id="form_tehsil" name="tehsil" class="field-input" placeholder="Enter Tehsil">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="field-label" for="form_village">Village / Town</label>
                                        <input type="text" id="form_village" name="village" class="field-input" placeholder="Enter Village / Town">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit">
                                <i class="fa fa-check-circle"></i> Submit Registration
                            </button>
                        </form>
                    <?php } ?>
                </div>

                <!-- Concise Scholarship Details Below Form -->
                <div class="card-box">
                    <h3 class="card-title" style="font-size: 16px; margin-bottom: 4px;">Scholarship Benefits &amp; Highlights</h3>
                    <p class="card-subtitle" style="margin-bottom: 14px;">Key rewards and exam pattern for participating students.</p>
                    <div class="row">
                        <div class="col-sm-6">
                            <div style="background: #F8FAFC; border: 1px solid var(--border); border-radius: 10px; padding: 12px 14px; margin-bottom: 12px;">
                                <div style="font-size: 13.5px; font-weight: 700; color: var(--primary);"><i class="fa fa-graduation-cap"></i> Up to 100% Scholarship</div>
                                <div style="font-size: 12.5px; color: var(--muted); margin-top: 3px;">Merit-based tuition fee concession for admission in Classes 6th to 12th.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div style="background: #F8FAFC; border: 1px solid var(--border); border-radius: 10px; padding: 12px 14px; margin-bottom: 12px;">
                                <div style="font-size: 13.5px; font-weight: 700; color: var(--accent);"><i class="fa fa-trophy"></i> Cash Awards &amp; Medals</div>
                                <div style="font-size: 12.5px; color: var(--muted); margin-top: 3px;">Attractive cash prizes, trophies, and medals for top-ranking students.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div style="background: #F8FAFC; border: 1px solid var(--border); border-radius: 10px; padding: 12px 14px; margin-bottom: 12px;">
                                <div style="font-size: 13.5px; font-weight: 700; color: #D97706;"><i class="fa fa-certificate"></i> Certificates for All</div>
                                <div style="font-size: 12.5px; color: var(--muted); margin-top: 3px;">Official certificate of participation and performance report for every student.</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div style="background: #F8FAFC; border: 1px solid var(--border); border-radius: 10px; padding: 12px 14px; margin-bottom: 12px;">
                                <div style="font-size: 13.5px; font-weight: 700; color: #7C3AED;"><i class="fa fa-book"></i> NCERT Syllabus</div>
                                <div style="font-size: 12.5px; color: var(--muted); margin-top: 3px;">Objective paper (Maths, Science &amp; Reasoning) in English &amp; Hindi medium.</div>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($selected_exam['description'])) { ?>
                        <div style="background: var(--primary-soft); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: #1E3A8A; margin-top: 4px;">
                            <?php echo nl2br(htmlspecialchars($selected_exam['description'])); ?>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- Key Exam Details & Help (Right on Desktop, Below Form on Mobile) -->
            <div class="col-md-5">
                <div class="card-box">
                    <h3 class="card-title" style="font-size: 16px; margin-bottom: 14px;">Exam Information</h3>
                    <ul class="info-list">
                        <li>
                            <div class="info-icon"><i class="fa fa-calendar"></i></div>
                            <div>
                                <div class="info-meta">Exam Date &amp; Time</div>
                                <div class="info-val"><?php echo htmlspecialchars($exam_date_label); ?></div>
                            </div>
                        </li>
                        <li>
                            <div class="info-icon"><i class="fa fa-graduation-cap"></i></div>
                            <div>
                                <div class="info-meta">Eligibility</div>
                                <div class="info-val">Students in Classes 5th to 11th (All Boards)</div>
                            </div>
                        </li>
                        <li>
                            <div class="info-icon"><i class="fa fa-map-marker"></i></div>
                            <div>
                                <div class="info-meta">Exam Mode &amp; Centers</div>
                                <div class="info-val"><?php echo htmlspecialchars($exam_center); ?></div>
                            </div>
                        </li>
                        <li>
                            <div class="info-icon"><i class="fa fa-trophy"></i></div>
                            <div>
                                <div class="info-meta">Scholarship &amp; Prizes</div>
                                <div class="info-val">Up to 100% Fee Concession + Cash Awards &amp; Certificates</div>
                            </div>
                        </li>
                    </ul>

                    <?php if (!empty($selected_exam['id'])) { ?>
                        <div style="margin-top: 16px;">
                            <a href="<?php echo site_url('admin/scholarshipexam/brochure/' . $selected_exam['id']); ?>" target="_blank" class="btn-help btn-call" style="width: 100%;">
                                <i class="fa fa-download"></i> Download Official Brochure &amp; Syllabus
                            </a>
                        </div>
                    <?php } ?>

                    <div class="help-box">
                        <div style="font-size: 13px; font-weight: 700; color: var(--text);">Need Help with Registration?</div>
                        <div style="font-size: 12.5px; color: var(--muted); margin-top: 2px;">Call or message our helpline team: 9828512821 / 9783200821</div>
                        <div class="help-links">
                            <a href="tel:9828512821" class="btn-help btn-call"><i class="fa fa-phone"></i> Call Helpline</a>
                            <a href="https://wa.me/919828512821?text=Hello%20Sunrise%20Team%2C%20I%20need%20help%20with%20scholarship%20registration." target="_blank" class="btn-help btn-wa"><i class="fa fa-whatsapp"></i> WhatsApp Help</a>
                        </div>
                    </div>
                </div>

                <!-- Compact FAQs -->
                <div class="card-box">
                    <h3 class="card-title" style="font-size: 16px; margin-bottom: 12px;">Quick FAQs</h3>
                    <div class="faq-item open">
                        <div class="faq-q" onclick="$(this).parent().toggleClass('open');">
                            <span>Who can apply for this exam?</span>
                            <i class="fa fa-chevron-down"></i>
                        </div>
                        <div class="faq-a">
                            Students currently studying in Classes 5th to 11th in any Government or Private school (CBSE, RBSE, or ICSE) can apply.
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q" onclick="$(this).parent().toggleClass('open');">
                            <span>What is the syllabus and paper pattern?</span>
                            <i class="fa fa-chevron-down"></i>
                        </div>
                        <div class="faq-a">
                            Questions are based on NCERT textbooks of your current class (Science, Maths, and Mental Ability). Both English and Hindi medium papers are available.
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q" onclick="$(this).parent().toggleClass('open');">
                            <span>How do I get my Admit Card?</span>
                            <i class="fa fa-chevron-down"></i>
                        </div>
                        <div class="faq-a">
                            Your Roll Number is generated right after submitting the form. You can also log in anytime via the Student Portal using your Roll Number and PIN.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="site-footer">
    &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($school_display_name); ?>. All Rights Reserved.
</footer>

<script src="<?php echo base_url('backend/custom/jquery.min.js'); ?>"></script>
<script src="<?php echo base_url('backend/bootstrap/js/bootstrap.min.js'); ?>"></script>
<script>
(function() {
    var leadCaptured = false;
    $('#form_candidate_mobile').on('blur input', function() {
        var val = $(this).val().replace(/\D/g, '');
        if (val.length === 10 && !leadCaptured) {
            leadCaptured = true;
            $.post('<?php echo site_url("scholarshipregister/capture_lead"); ?>', {
                exam_id: $('input[name="exam_id"], select[name="exam_id"]').val() || '',
                mobile: val,
                candidate_name: $('#form_candidate_name').val() || '',
                class_id: $('#form_class_id').val() || ''
            });
        }
    });
})();
</script>
</body>
</html>
