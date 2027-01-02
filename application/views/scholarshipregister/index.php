<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($selected_exam['title']) ? htmlspecialchars($selected_exam['title']) : 'Scholarship Exam Registration'; ?></title>
    <meta name="description" content="Online registration for <?php echo isset($selected_exam['title']) ? htmlspecialchars($selected_exam['title']) : 'Sunrise Scholarship Exam'; ?>.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo isset($selected_exam['title']) ? htmlspecialchars($selected_exam['title']) : 'Scholarship Exam Registration'; ?>">
    <meta property="og:description" content="Apply online for <?php echo isset($selected_exam['title']) ? htmlspecialchars($selected_exam['title']) : 'Sunrise Scholarship Exam'; ?> (<?php echo isset($selected_exam['exam_code']) ? htmlspecialchars($selected_exam['exam_code']) : 'SSAT-2026'; ?>).">

    <link rel="icon" type="image/png" href="<?php echo base_url('backend/themes/default/images/sunrise/opt/logo-160.png'); ?>">
    <link rel="shortcut icon" type="image/png" href="<?php echo base_url('backend/themes/default/images/sunrise/opt/logo-160.png'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('backend/bootstrap/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0B1A5C;
            --primary-dark: #060E36;
            --primary-soft: #EEF2FF;
            --accent: #D61F1F;
            --bg: #F5F7FC;
            --surface: #FFFFFF;
            --border: #E1E7F2;
            --text: #1A2340;
            --muted: #50607E;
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
        .exam-banner-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }
        .exam-date-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #FFFFFF;
            color: #0F172A;
            font-size: 13px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
        }
        .exam-date-pill i {
            color: #0F4C81;
        }
        .exam-meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #FFFFFF;
            font-size: 12.5px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 8px;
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
        .reg-timer-wrap {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 10px;
            padding: 10px 14px;
            text-align: center;
        }
        .reg-timer-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #FDE68A;
            margin-bottom: 6px;
        }
        .reg-timer-grid {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .reg-timer-box {
            background: rgba(15, 23, 42, 0.45);
            border-radius: 7px;
            padding: 5px 9px;
            min-width: 46px;
        }
        .reg-timer-box strong {
            display: block;
            font-size: 17px;
            font-weight: 800;
            line-height: 1.1;
            color: #FFFFFF;
        }
        .reg-timer-box span {
            display: block;
            font-size: 10px;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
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
        .field-input:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 1px;
        }
        .field-input:is(:user-invalid, .user-invalid-fallback) {
            border-color: #DC2626;
            background-color: #FEF2F2;
        }
        .field-input:user-valid {
            border-color: #10B981;
        }
        .field-hint {
            display: block;
            font-size: 11.5px;
            color: var(--muted);
            margin-top: 4px;
        }
        .form-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .form-header-row .card-subtitle {
            margin-bottom: 0;
        }
        .instant-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #ECFDF5;
            color: #047857;
            border: 1px solid #A7F3D0;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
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
        .btn-submit:disabled {
            opacity: 0.75;
            cursor: not-allowed;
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
            width: 100%;
            background: transparent;
            border: none;
            text-align: left;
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
        .faq-q i {
            transition: transform 0.2s ease;
            flex-shrink: 0;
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

        /* Key Highlights Grid (Exam Date + Result Declaration) */
        .highlights-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }
        .highlight-card {
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }
        .exam-date-card {
            background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
            border: 1.5px solid #60A5FA;
        }
        .exam-date-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #0F4C81;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 7px;
        }
        .exam-date-big {
            font-size: 17px;
            font-weight: 800;
            color: #0F172A;
            margin: 0 0 6px;
            line-height: 1.3;
        }
        .exam-date-sub {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            font-size: 12.5px;
            color: #1E3A8A;
            font-weight: 600;
        }
        .exam-date-sub span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Result Declaration Highlight */
        .result-highlight-card {
            background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
            border: 1.5px solid #F59E0B;
        }
        .result-highlight-card.is-declared {
            background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
            border-color: #10B981;
        }
        .result-highlight-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .result-highlight-left {
            flex: 1 1 240px;
            min-width: 0;
        }
        .result-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #D97706;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 6px;
        }
        .result-highlight-card.is-declared .result-badge {
            background: #059669;
        }
        .result-highlight-title {
            font-size: 15.5px;
            font-weight: 700;
            color: #0F172A;
            margin: 0 0 4px;
        }
        .result-highlight-steps {
            font-size: 13px;
            color: #334155;
            margin: 0;
            line-height: 1.55;
        }
        .btn-check-result {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #0F4C81;
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
            padding: 10px 18px;
            border-radius: 9px;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.15s;
            flex-shrink: 0;
        }
        .btn-check-result:hover {
            background: #0A355C;
            color: #FFFFFF;
            text-decoration: none;
        }
        .result-highlight-card.is-declared .btn-check-result {
            background: #059669;
        }
        .result-highlight-card.is-declared .btn-check-result:hover {
            background: #047857;
        }

        @media (max-width: 991px) {
            .highlights-grid { grid-template-columns: 1fr; gap: 12px; margin-bottom: 16px; }
        }
        @media (max-width: 768px) {
            .page-main { padding: 14px 0 28px; }
            .exam-banner { padding: 16px; border-radius: 12px; margin-bottom: 14px; }
            .exam-banner h1 { font-size: 18px; }
            .highlight-card { padding: 14px 16px; border-radius: 12px; }
            .exam-date-big { font-size: 15.5px; }
            .card-box { padding: 18px 15px; border-radius: 12px; margin-bottom: 14px; }
            .field-input { font-size: 16px; height: 48px; }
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
    $exam_category = !empty($selected_exam['exam_category']) ? $selected_exam['exam_category'] : 'Scholarship / Olympiad';
    $exam_mode_label = (!empty($selected_exam['exam_mode']) && $selected_exam['exam_mode'] === 'online') ? 'Online (CBT)' : 'Offline (OMR)';
    $exam_center = !empty($selected_exam['exam_center']) ? $selected_exam['exam_center'] : 'Main School Campus & Designated District Centers';
    $exam_instructions = !empty($selected_exam['instructions']) ? $selected_exam['instructions'] : '';
    $is_paid = !empty($selected_exam['is_paid']) && $selected_exam['is_paid'] == 1;
    $fee_label = $is_paid ? ('Fee: Rs. ' . number_format((float)$selected_exam['registration_fee'], 0)) : 'Free Registration';

    $exam_date_label = 'TBA';
    $reg_start_label = '';
    $reg_close_label = '';
    $admit_release_label = '';
    $result_date_label = '';
    $duration_label = '';
    $marks_label = '';
    $eligible_classes_label = 'Classes 5th to 11th (All Boards)';
    $countdown_target_iso = '';

    if (!empty($selected_exam['schedules'])) {
        $all_class_names = array();
        foreach ($selected_exam['schedules'] as $sc) {
            if (!empty($sc['class_names_str'])) {
                $all_class_names[] = $sc['class_names_str'];
            }
            if ($exam_date_label === 'TBA' && !empty($sc['exam_date']) && strtotime($sc['exam_date'])) {
                $exam_date_label = date('d M Y (l), h:i A', strtotime($sc['exam_date']));
            }
            if ($reg_start_label === '' && !empty($sc['registration_start_date']) && strtotime($sc['registration_start_date'])) {
                $reg_start_label = date('d M Y', strtotime($sc['registration_start_date']));
            }
            if ($reg_close_label === '' && !empty($sc['registration_close_date']) && strtotime($sc['registration_close_date'])) {
                $reg_close_label = date('d M Y', strtotime($sc['registration_close_date']));
                $countdown_target_iso = date('Y-m-d', strtotime($sc['registration_close_date'])) . 'T23:59:59';
            }
            if ($admit_release_label === '' && !empty($sc['admit_card_release_date']) && strtotime($sc['admit_card_release_date'])) {
                $admit_release_label = date('d M Y', strtotime($sc['admit_card_release_date']));
            }
            if ($result_date_label === '' && !empty($sc['result_date']) && strtotime($sc['result_date'])) {
                $result_date_label = date('d M Y', strtotime($sc['result_date']));
            }
            if ($duration_label === '' && !empty($sc['duration_minutes'])) {
                $duration_label = intval($sc['duration_minutes']) . ' Minutes';
            }
            if ($marks_label === '' && !empty($sc['total_marks'])) {
                $marks_label = number_format((float)$sc['total_marks'], 0) . ' Marks';
                if (!empty($sc['passing_marks'])) {
                    $marks_label .= ' (Pass: ' . number_format((float)$sc['passing_marks'], 0) . ')';
                }
            }
        }
        if (!empty($all_class_names)) {
            $eligible_classes_label = 'Classes ' . implode(', ', array_unique($all_class_names));
        }
        if ($countdown_target_iso === '' && !empty($selected_exam['schedules'][0]['exam_date']) && strtotime($selected_exam['schedules'][0]['exam_date'])) {
            $countdown_target_iso = date('Y-m-d\TH:i:s', strtotime($selected_exam['schedules'][0]['exam_date']));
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
                <span class="exam-banner-tag"><?php echo htmlspecialchars($exam_code); ?> &bull; <?php echo htmlspecialchars($exam_category); ?></span>
                <h1><?php echo htmlspecialchars($exam_title); ?></h1>
                <div class="exam-banner-meta">
                    <span class="exam-date-pill">
                        <i class="fa fa-calendar"></i>
                        Exam Date: <?php echo htmlspecialchars($exam_date_label); ?>
                    </span>
                    <span class="exam-meta-chip"><i class="fa fa-desktop"></i> <?php echo htmlspecialchars($exam_mode_label); ?></span>
                    <span class="exam-meta-chip"><i class="fa fa-ticket"></i> <?php echo htmlspecialchars($fee_label); ?></span>
                </div>
            </div>
            <?php if ($countdown_target_iso !== '' && empty($registration_closed)) { ?>
                <div class="reg-timer-wrap" id="regTimerBox">
                    <div class="reg-timer-label"><i class="fa fa-clock-o"></i> Registration Ends In<?php echo $reg_close_label ? ' (' . htmlspecialchars($reg_close_label) . ')' : ''; ?></div>
                    <div class="reg-timer-grid">
                        <div class="reg-timer-box"><strong id="rt_days">00</strong><span>Days</span></div>
                        <div class="reg-timer-box"><strong id="rt_hours">00</strong><span>Hrs</span></div>
                        <div class="reg-timer-box"><strong id="rt_mins">00</strong><span>Min</span></div>
                        <div class="reg-timer-box"><strong id="rt_secs">00</strong><span>Sec</span></div>
                    </div>
                </div>
            <?php } else { ?>
                <div class="exam-fee-pill">
                    <i class="fa fa-check-circle"></i> <?php echo htmlspecialchars($fee_label); ?>
                </div>
            <?php } ?>
        </div>

        <!-- Highlighted Exam Schedule + Result Declaration -->
        <?php $is_result_declared = !empty($selected_exam['result_status_published']) && (int)$selected_exam['result_status_published'] === 1; ?>
        <div class="highlights-grid">
            <!-- Exam Date & Schedule Highlight -->
            <div class="highlight-card exam-date-card">
                <div>
                    <span class="exam-date-badge"><i class="fa fa-calendar-check-o"></i> Exam Date &amp; Schedule</span>
                    <div class="exam-date-big"><?php echo htmlspecialchars($exam_date_label); ?></div>
                    <div class="exam-date-sub">
                        <?php if ($duration_label !== '') { ?>
                            <span><i class="fa fa-hourglass-half"></i> <?php echo htmlspecialchars($duration_label); ?></span>
                        <?php } ?>
                        <?php if ($reg_close_label !== '') { ?>
                            <span><i class="fa fa-clock-o"></i> Reg. Closes: <?php echo htmlspecialchars($reg_close_label); ?></span>
                        <?php } ?>
                        <?php if ($admit_release_label !== '') { ?>
                            <span><i class="fa fa-id-card-o"></i> Admit Card: <?php echo htmlspecialchars($admit_release_label); ?></span>
                        <?php } ?>
                    </div>
                </div>
                <div style="font-size: 12.5px; color: #334155;">
                    <i class="fa fa-map-marker" style="color: #0F4C81;"></i> <strong>Venue:</strong> <?php echo htmlspecialchars($exam_center); ?>
                </div>
            </div>

            <!-- Result Declaration & How to Check Result -->
            <div class="highlight-card result-highlight-card <?php echo $is_result_declared ? 'is-declared' : ''; ?>">
                <div class="result-highlight-top">
                    <div class="result-highlight-left">
                        <span class="result-badge">
                            <i class="fa <?php echo $is_result_declared ? 'fa-check-circle' : 'fa-bullhorn'; ?>"></i>
                            <?php echo $is_result_declared ? 'Result Declared' : 'Result Declaration'; ?>
                        </span>
                        <div class="result-highlight-title">
                            <?php if ($is_result_declared) { ?>
                                Results are now live for <?php echo htmlspecialchars($exam_title); ?>!
                            <?php } elseif ($result_date_label !== '') { ?>
                                Result Date: <?php echo htmlspecialchars($result_date_label); ?>
                            <?php } else { ?>
                                Result Declaration &amp; How to Check
                            <?php } ?>
                        </div>
                        <p class="result-highlight-steps">
                            <strong>How to Check:</strong> Open <strong>Student Portal</strong> &rarr; Log in with <strong>Roll No. or Mobile</strong> &amp; <strong>4-digit PIN</strong> &rarr; View <strong>Scorecard &amp; Rank</strong>.
                        </p>
                    </div>
                </div>
                <div>
                    <a href="<?php echo site_url('scholarshipregister/portal'); ?>" class="btn-check-result">
                        <i class="fa fa-trophy"></i> <?php echo $is_result_declared ? 'Check Result Now' : 'Student Result Portal'; ?> <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Registration Form (First on Mobile, Left on Desktop) -->
            <div class="col-md-7">
                <div class="card-box" id="register">
                    <div class="form-header-row">
                        <div>
                            <h2 class="card-title">Student Registration Form</h2>
                            <p class="card-subtitle">Fill in your details below to generate your Roll Number and Admit Card immediately.</p>
                        </div>
                        <span class="instant-badge"><i class="fa fa-bolt"></i> Instant Roll No.</span>
                    </div>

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
                                        <input type="text" id="form_candidate_name" name="candidate_name" class="field-input" placeholder="Enter student full name" autocomplete="name" enterkeyhint="next" required>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="field-label" for="form_father_name">Father's Name <span class="req">*</span></label>
                                        <input type="text" id="form_father_name" name="father_name" class="field-input" placeholder="Enter father's name" enterkeyhint="next" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="field-label" for="form_candidate_mobile">Mobile Number (WhatsApp) <span class="req">*</span></label>
                                        <input type="tel" id="form_candidate_mobile" name="mobile" inputmode="numeric" maxlength="10" pattern="\d{10}" class="field-input" placeholder="10-digit mobile number" autocomplete="tel-national" enterkeyhint="next" aria-describedby="mobile-hint" required>
                                        <span id="mobile-hint" class="field-hint">Used for Roll No., Admit Card &amp; Result alerts.</span>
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

                            <button type="submit" class="btn-submit" id="submitRegBtn">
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
                            <div class="info-icon"><i class="fa fa-tag"></i></div>
                            <div>
                                <div class="info-meta">Exam Code &amp; Mode</div>
                                <div class="info-val"><?php echo htmlspecialchars($exam_code); ?> &bull; <?php echo htmlspecialchars($exam_mode_label); ?> &bull; <?php echo htmlspecialchars($fee_label); ?></div>
                            </div>
                        </li>
                        <li>
                            <div class="info-icon"><i class="fa fa-calendar"></i></div>
                            <div>
                                <div class="info-meta">Exam Date &amp; Time</div>
                                <div class="info-val"><?php echo htmlspecialchars($exam_date_label); ?><?php echo $duration_label ? ' (' . htmlspecialchars($duration_label) . ')' : ''; ?></div>
                            </div>
                        </li>
                        <li>
                            <div class="info-icon"><i class="fa fa-graduation-cap"></i></div>
                            <div>
                                <div class="info-meta">Eligibility</div>
                                <div class="info-val"><?php echo htmlspecialchars($eligible_classes_label); ?></div>
                            </div>
                        </li>
                        <?php if ($marks_label !== '') { ?>
                        <li>
                            <div class="info-icon"><i class="fa fa-check-square-o"></i></div>
                            <div>
                                <div class="info-meta">Total Marks</div>
                                <div class="info-val"><?php echo htmlspecialchars($marks_label); ?></div>
                            </div>
                        </li>
                        <?php } ?>
                        <?php if ($reg_start_label !== '' || $reg_close_label !== '' || $admit_release_label !== '' || $result_date_label !== '') { ?>
                        <li>
                            <div class="info-icon"><i class="fa fa-clock-o"></i></div>
                            <div>
                                <div class="info-meta">Important Dates</div>
                                <div class="info-val" style="font-size: 13px; line-height: 1.55;">
                                    <?php if ($reg_start_label !== '') { ?>Reg. Opens: <?php echo htmlspecialchars($reg_start_label); ?><br><?php } ?>
                                    <?php if ($reg_close_label !== '') { ?>Reg. Closes: <span style="color: #DC2626;"><?php echo htmlspecialchars($reg_close_label); ?></span><br><?php } ?>
                                    <?php if ($admit_release_label !== '') { ?>Admit Card: <?php echo htmlspecialchars($admit_release_label); ?><br><?php } ?>
                                    <?php if ($result_date_label !== '') { ?>Result Date: <?php echo htmlspecialchars($result_date_label); ?><?php } ?>
                                </div>
                            </div>
                        </li>
                        <?php } ?>
                        <li>
                            <div class="info-icon"><i class="fa fa-map-marker"></i></div>
                            <div>
                                <div class="info-meta">Exam Center / Venue</div>
                                <div class="info-val"><?php echo htmlspecialchars($exam_center); ?></div>
                            </div>
                        </li>
                        <?php if ($exam_instructions !== '') { ?>
                        <li>
                            <div class="info-icon"><i class="fa fa-info-circle"></i></div>
                            <div>
                                <div class="info-meta">Instructions</div>
                                <div class="info-val" style="font-size: 13px; font-weight: 500;"><?php echo htmlspecialchars($exam_instructions); ?></div>
                            </div>
                        </li>
                        <?php } ?>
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
                        <button type="button" class="faq-q" aria-expanded="true" onclick="var p=$(this).parent(); p.toggleClass('open'); $(this).attr('aria-expanded', p.hasClass('open'));">
                            <span>Who can apply for this exam?</span>
                            <i class="fa fa-chevron-down"></i>
                        </button>
                        <div class="faq-a">
                            Students currently studying in Classes 5th to 11th in any Government or Private school (CBSE, RBSE, or ICSE) can apply.
                        </div>
                    </div>
                    <div class="faq-item">
                        <button type="button" class="faq-q" aria-expanded="false" onclick="var p=$(this).parent(); p.toggleClass('open'); $(this).attr('aria-expanded', p.hasClass('open'));">
                            <span>What is the syllabus and paper pattern?</span>
                            <i class="fa fa-chevron-down"></i>
                        </button>
                        <div class="faq-a">
                            Questions are based on NCERT textbooks of your current class (Science, Maths, and Mental Ability). Both English and Hindi medium papers are available.
                        </div>
                    </div>
                    <div class="faq-item">
                        <button type="button" class="faq-q" aria-expanded="false" onclick="var p=$(this).parent(); p.toggleClass('open'); $(this).attr('aria-expanded', p.hasClass('open'));">
                            <span>How do I get my Admit Card?</span>
                            <i class="fa fa-chevron-down"></i>
                        </button>
                        <div class="faq-a">
                            Your Roll Number is generated right after submitting the form. You can also log in anytime via the Student Portal using your Roll Number and PIN.
                        </div>
                    </div>
                    <div class="faq-item">
                        <button type="button" class="faq-q" aria-expanded="false" onclick="var p=$(this).parent(); p.toggleClass('open'); $(this).attr('aria-expanded', p.hasClass('open'));">
                            <span>When will the result be declared &amp; how to check it?</span>
                            <i class="fa fa-chevron-down"></i>
                        </button>
                        <div class="faq-a">
                            <?php if ($is_result_declared) { ?>
                                Results for <?php echo htmlspecialchars($exam_title); ?> have been declared.
                            <?php } elseif ($result_date_label !== '') { ?>
                                Results are scheduled to be declared on <strong><?php echo htmlspecialchars($result_date_label); ?></strong>.
                            <?php } else { ?>
                                The result declaration date will be announced on this page and via SMS/WhatsApp.
                            <?php } ?>
                            To check your result, click <strong>Student Portal</strong>, log in using your <strong>Roll Number or Registered Mobile Number</strong> and <strong>4-digit PIN</strong>, and open your scorecard.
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
    $('#scholarship_register_form').on('submit', function() {
        if (this.checkValidity && !this.checkValidity()) {
            return;
        }
        var btn = $('#submitRegBtn');
        btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting Registration...');
    });
    var targetIso = '<?php echo htmlspecialchars($countdown_target_iso); ?>';
    if (targetIso) {
        var targetTs = new Date(targetIso).getTime();
        function tickRegTimer() {
            var diff = targetTs - Date.now();
            if (isNaN(diff) || diff <= 0) {
                $('#regTimerBox').html('<div class="reg-timer-label" style="margin:0;color:#FCA5A5;"><i class="fa fa-exclamation-circle"></i> Registration Deadline Reached</div>');
                return;
            }
            var d = Math.floor(diff / 86400000);
            var h = Math.floor((diff % 86400000) / 3600000);
            var m = Math.floor((diff % 3600000) / 60000);
            var s = Math.floor((diff % 60000) / 1000);
            $('#rt_days').text(String(d).padStart(2, '0'));
            $('#rt_hours').text(String(h).padStart(2, '0'));
            $('#rt_mins').text(String(m).padStart(2, '0'));
            $('#rt_secs').text(String(s).padStart(2, '0'));
        }
        tickRegTimer();
        setInterval(tickRegTimer, 1000);
    }
})();
</script>
</body>
</html>
