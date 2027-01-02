<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CBSE Mandatory Public Disclosure (Appendix - IX) | Sunrise International Public School</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png?v=2'); ?>">
    <link rel="shortcut icon" type="image/png" href="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png?v=2'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>backend/font-awesome/css/font-awesome.min.css">
    <style>
        :root {
            --sr-navy: #0b1a5c;
            --sr-navy-deep: #060e36;
            --sr-crimson: #d61f1f;
            --sr-gold: #facc15;
            --sr-surface: #f5f7fc;
            --sr-border: #e1e7f2;
            --sr-text: #1a2340;
            --sr-muted: #50607e;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--sr-surface);
            color: var(--sr-text);
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        h1, h2, h3 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }
        /* Matching Sunrise Header */
        .sr-disc-header {
            background: rgba(255, 255, 255, 0.98);
            border-bottom: 1px solid var(--sr-border);
            box-shadow: 0 4px 18px rgba(11, 26, 92, 0.06);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .sr-disc-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .sr-disc-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none !important;
        }
        .sr-disc-brand img {
            height: 46px;
            width: auto;
            display: block;
        }
        .sr-disc-brand strong {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: var(--sr-navy);
            line-height: 1.1;
        }
        .sr-disc-brand span {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: var(--sr-crimson);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .sr-disc-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .sr-pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: 999px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none !important;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .sr-pill-btn:hover { transform: translateY(-1px); }
        .sr-pill-outline {
            border: 1.5px solid var(--sr-navy);
            color: var(--sr-navy) !important;
            background: #ffffff;
        }
        .sr-pill-navy {
            background: var(--sr-navy);
            color: #ffffff !important;
        }
        /* Hero Banner */
        .header-title-box {
            text-align: center;
            margin: 32px 0 32px;
            padding: 40px 24px;
            background: linear-gradient(125deg, #060e36 0%, #0b1a5c 62%, #19296b 100%);
            border-radius: 22px;
            border-bottom: 4px solid var(--sr-crimson);
            box-shadow: 0 18px 44px rgba(11, 26, 92, 0.16);
            color: #ffffff;
        }
        .header-title-box .label-primary {
            display: inline-block;
            background: rgba(250, 204, 21, 0.18);
            border: 1px solid rgba(250, 204, 21, 0.5);
            color: var(--sr-gold);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.08em;
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .header-title-box h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--sr-gold);
            margin: 0 0 8px;
            letter-spacing: 0.05em;
        }
        .header-title-box h1 {
            font-size: clamp(1.5rem, 3vw, 2.2rem);
            font-weight: 800;
            color: #ffffff;
            margin: 0 0 8px;
        }
        .header-title-box .text-muted {
            color: rgba(255, 255, 255, 0.82) !important;
            font-size: 14.5px;
            margin: 0;
        }
        /* Cards & Tables */
        .disclosure-card {
            background-color: #ffffff;
            border: 1px solid var(--sr-border);
            border-radius: 18px;
            margin-bottom: 26px;
            box-shadow: 0 8px 26px rgba(11, 26, 92, 0.06);
            overflow: hidden;
        }
        .card-header-banner {
            background: var(--sr-navy);
            border-bottom: 3px solid var(--sr-crimson);
            padding: 15px 22px;
        }
        .card-header-banner h3 {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.04em;
            color: #ffffff;
            text-transform: uppercase;
        }
        .table-custom {
            margin-bottom: 0;
            color: var(--sr-text);
            background: #ffffff;
        }
        .table-custom th {
            background-color: #f1f5fb;
            color: var(--sr-navy);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 2px solid var(--sr-border) !important;
            padding: 13px 18px;
        }
        .table-custom td {
            border-top: 1px solid #edf1f7 !important;
            padding: 13px 18px;
            vertical-align: middle;
            font-size: 14px;
            color: var(--sr-text);
        }
        .table-custom tbody tr:nth-child(even) td {
            background-color: #fafbfe;
        }
        .btn-doc {
            background-color: var(--sr-crimson);
            color: #ffffff !important;
            border: none;
            border-radius: 999px;
            padding: 7px 16px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        .btn-doc:hover {
            background-color: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(214, 31, 31, 0.28);
        }
        .badge-pass {
            background-color: #dcfce7;
            color: #166534;
            padding: 4px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 12px;
        }
        .sr-disc-footer {
            background: var(--sr-navy-deep);
            color: rgba(255, 255, 255, 0.78);
            text-align: center;
            padding: 22px 16px;
            margin-top: 40px;
            font-size: 13px;
        }
        .sr-disc-footer a {
            color: var(--sr-gold);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <header class="sr-disc-header">
        <div class="container">
            <div class="sr-disc-nav">
                <a class="sr-disc-brand" href="<?php echo base_url(); ?>">
                    <img src="<?php echo base_url('backend/themes/default/images/sunrise/sunrise-logo.png'); ?>" alt="Sunrise School Crest">
                    <div>
                        <strong>SUNRISE</strong>
                        <span>School, Nechhwa</span>
                    </div>
                </a>
                <div class="sr-disc-actions">
                    <a href="<?php echo base_url(); ?>" class="sr-pill-btn sr-pill-outline"><i class="fa fa-arrow-left"></i> Back to Website</a>
                    <a href="<?php echo site_url('online_admission'); ?>" class="sr-pill-btn sr-pill-navy">Apply Online 2027&ndash;28</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="header-title-box">
            <span class="label label-primary">MANDATORY PUBLIC DISCLOSURE</span>
            <h2>APPENDIX - IX</h2>
            <h1><?php echo isset($disclosure_data['general_info']['school_name']['value']) && !empty($disclosure_data['general_info']['school_name']['value']) ? htmlspecialchars($disclosure_data['general_info']['school_name']['value']) : (isset($sch_setting->name) ? htmlspecialchars($sch_setting->name) : 'Sunrise International Public School'); ?></h1>
            <p class="text-muted" style="margin-bottom:0;"><?php echo isset($disclosure_data['general_info']['school_address']['value']) ? htmlspecialchars($disclosure_data['general_info']['school_address']['value']) : 'Sikar–Salasar Road, Nechhwa, Sikar, Rajasthan'; ?></p>
        </div>

        <!-- A: GENERAL INFORMATION -->
        <div class="disclosure-card">
            <div class="card-header-banner">
                <h3>A : GENERAL INFORMATION</h3>
            </div>
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 8%;">SL NO.</th>
                        <th style="width: 42%;">INFORMATION</th>
                        <th style="width: 50%;">DETAILS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>NAME OF THE SCHOOL</td><td><strong><?php echo isset($disclosure_data['general_info']['school_name']['value']) ? htmlspecialchars($disclosure_data['general_info']['school_name']['value']) : '-'; ?></strong></td></tr>
                    <tr><td>2</td><td>AFFILIATION NO. (IF APPLICABLE)</td><td><?php echo isset($disclosure_data['general_info']['affiliation_no']['value']) ? htmlspecialchars($disclosure_data['general_info']['affiliation_no']['value']) : '-'; ?></td></tr>
                    <tr><td>3</td><td>SCHOOL CODE (IF APPLICABLE)</td><td><?php echo isset($disclosure_data['general_info']['school_code']['value']) ? htmlspecialchars($disclosure_data['general_info']['school_code']['value']) : '-'; ?></td></tr>
                    <tr><td>4</td><td>COMPLETE ADDRESS WITH PIN CODE</td><td><?php echo isset($disclosure_data['general_info']['school_address']['value']) ? htmlspecialchars($disclosure_data['general_info']['school_address']['value']) : '-'; ?></td></tr>
                    <tr><td>5</td><td>PRINCIPAL NAME</td><td><?php echo isset($disclosure_data['general_info']['principal_name']['value']) ? htmlspecialchars($disclosure_data['general_info']['principal_name']['value']) : '-'; ?></td></tr>
                    <tr><td>6</td><td>PRINCIPAL QUALIFICATION</td><td><?php echo isset($disclosure_data['general_info']['principal_qualification']['value']) ? htmlspecialchars($disclosure_data['general_info']['principal_qualification']['value']) : '-'; ?></td></tr>
                    <tr><td>7</td><td>SCHOOL EMAIL ID</td><td><?php echo isset($disclosure_data['general_info']['school_email']['value']) ? htmlspecialchars($disclosure_data['general_info']['school_email']['value']) : '-'; ?></td></tr>
                    <tr><td>8</td><td>CONTACT DETAILS (LANDLINE/MOBILE)</td><td><?php echo isset($disclosure_data['general_info']['school_phone']['value']) ? htmlspecialchars($disclosure_data['general_info']['school_phone']['value']) : '-'; ?></td></tr>
                </tbody>
            </table>
        </div>

        <!-- B: DOCUMENTS AND INFORMATION -->
        <div class="disclosure-card">
            <div class="card-header-banner">
                <h3>B : DOCUMENTS AND INFORMATION</h3>
            </div>
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 8%;">SL NO.</th>
                        <th style="width: 62%;">DOCUMENTS/INFORMATION</th>
                        <th style="width: 30%; text-align: right;">LINKS OF UPLOADED DOCUMENTS ON YOUR SCHOOL WEBSITE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $doc_list = array(
                        'doc_affiliation' => 'COPIES OF AFFILIATION/UPGRADATION LETTER AND RECENT EXTENSION OF AFFILIATION, IF ANY',
                        'doc_society' => 'COPIES OF SOCIETIES/TRUST/COMPANY REGISTRATION/RENEWAL CERTIFICATE, AS APPLICABLE',
                        'doc_noc' => 'COPY OF NO OBJECTION CERTIFICATE (NOC) ISSUED, IF APPLICABLE, BY THE STATE GOVT./UT',
                        'doc_recognition' => 'COPIES OF RECOGNITION CERTIFICATE UNDER RTE ACT, 2009, AND IT\'S RENEWAL IF APPLICABLE',
                        'doc_building' => 'COPY OF VALID BUILDING SAFETY CERTIFICATE AS PER THE NATIONAL BUILDING CODE',
                        'doc_fire' => 'COPY OF VALID FIRE SAFETY CERTIFICATE ISSUED BY THE COMPETENT AUTHORITY',
                        'doc_deo' => 'COPY OF THE DEO CERTIFICATE SUBMITTED BY THE SCHOOL FOR AFFILIATION/UPGRADATION/EXTENSION OF AFFILIATION OR SELF CERTIFICATION BY SCHOOL',
                        'doc_water' => 'COPIES OF VALID WATER, HEALTH AND SANITATION CERTIFICATES'
                    );
                    $i = 1;
                    foreach ($doc_list as $doc_key => $doc_title):
                        $filePath = isset($disclosure_data['documents'][$doc_key]['file_path']) ? $disclosure_data['documents'][$doc_key]['file_path'] : '';
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $doc_title; ?></td>
                        <td style="text-align: right;">
                            <?php if (!empty($filePath)): ?>
                                <a href="<?php echo base_url($filePath); ?>" target="_blank" class="btn-doc"><i class="fa fa-external-link"></i> View Document</a>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:12px;">Under Process</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php
                    if (!empty($disclosure_data['documents'])) {
                        foreach ($disclosure_data['documents'] as $d_key => $d_item) {
                            if (!empty($d_item['is_custom'])) {
                                $doc_title = $d_item['value'];
                                $filePath  = $d_item['file_path'];
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars($doc_title); ?></td>
                                    <td style="text-align: right;">
                                        <?php if (!empty($filePath)): ?>
                                            <a href="<?php echo base_url($filePath); ?>" target="_blank" class="btn-doc"><i class="fa fa-external-link"></i> View Document</a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:12px;">Under Process</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- C: RESULT AND ACADEMICS -->
        <div class="disclosure-card">
            <div class="card-header-banner">
                <h3>C : RESULT AND ACADEMICS</h3>
            </div>
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 8%;">SL NO.</th>
                        <th style="width: 62%;">DOCUMENTS/INFORMATION</th>
                        <th style="width: 30%; text-align: right;">LINKS OF UPLOADED DOCUMENTS ON YOUR SCHOOL WEBSITE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $acad_docs = array(
                        'doc_fee_structure' => 'FEE STRUCTURE OF THE SCHOOL',
                        'doc_academic_calendar' => 'ANNUAL ACADEMIC CALENDAR',
                        'doc_smc' => 'LIST OF SCHOOL MANAGEMENT COMMITTEE (SMC)',
                        'doc_pta' => 'LIST OF PARENTS TEACHERS ASSOCIATION (PTA) MEMBERS',
                        'doc_three_year_result' => 'LAST THREE-YEAR RESULT OF THE BOARD EXAMINATION AS PER APPLICABILITY'
                    );
                    $i = 1;
                    foreach ($acad_docs as $acad_key => $acad_title):
                        $filePath = isset($disclosure_data['results'][$acad_key]['file_path']) ? $disclosure_data['results'][$acad_key]['file_path'] : '';
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo $acad_title; ?></td>
                        <td style="text-align: right;">
                            <?php if (!empty($filePath)): ?>
                                <a href="<?php echo base_url($filePath); ?>" target="_blank" class="btn-doc"><i class="fa fa-external-link"></i> View Document</a>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:12px;">Under Process</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php
                    if (!empty($disclosure_data['results'])) {
                        foreach ($disclosure_data['results'] as $r_key => $r_item) {
                            if (!empty($r_item['is_custom'])) {
                                $doc_title = $r_item['value'];
                                $filePath  = $r_item['file_path'];
                                ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars($doc_title); ?></td>
                                    <td style="text-align: right;">
                                        <?php if (!empty($filePath)): ?>
                                            <a href="<?php echo base_url($filePath); ?>" target="_blank" class="btn-doc"><i class="fa fa-external-link"></i> View Document</a>
                                        <?php else: ?>
                                            <span class="text-muted" style="font-size:12px;">Under Process</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                    }
                    ?>
                </tbody>
            </table>

            <div style="padding: 16px 24px; background-color: #111827; border-top: 1px solid #374151; border-bottom: 1px solid #374151;">
                <h4 style="margin: 0; font-size: 14px; font-weight: 700; color: #60a5fa;">RESULT CLASS: X</h4>
            </div>
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>S.NO.</th>
                        <th>YEAR</th>
                        <th>NO. OF REGISTERED STUDENTS</th>
                        <th>NO. OF STUDENTS PASSED</th>
                        <th>PASS PERCENTAGE</th>
                        <th>REMARKS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><?php echo isset($disclosure_data['results']['x_year']['value']) ? htmlspecialchars($disclosure_data['results']['x_year']['value']) : '-'; ?></td>
                        <td><?php echo isset($disclosure_data['results']['x_registered']['value']) ? htmlspecialchars($disclosure_data['results']['x_registered']['value']) : '-'; ?></td>
                        <td><?php echo isset($disclosure_data['results']['x_passed']['value']) ? htmlspecialchars($disclosure_data['results']['x_passed']['value']) : '-'; ?></td>
                        <td><span class="badge-pass"><?php echo isset($disclosure_data['results']['x_pass_percentage']['value']) ? htmlspecialchars($disclosure_data['results']['x_pass_percentage']['value']) : '-'; ?></span></td>
                        <td><?php echo isset($disclosure_data['results']['x_remarks']['value']) ? htmlspecialchars($disclosure_data['results']['x_remarks']['value']) : '-'; ?></td>
                    </tr>
                </tbody>
            </table>

            <div style="padding: 16px 24px; background-color: #111827; border-top: 1px solid #374151; border-bottom: 1px solid #374151;">
                <h4 style="margin: 0; font-size: 14px; font-weight: 700; color: #60a5fa;">RESULT CLASS: XII</h4>
            </div>
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th>S.NO.</th>
                        <th>YEAR</th>
                        <th>NO. OF REGISTERED STUDENTS</th>
                        <th>NO. OF STUDENTS PASSED</th>
                        <th>PASS PERCENTAGE</th>
                        <th>REMARKS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><?php echo isset($disclosure_data['results']['xii_year']['value']) ? htmlspecialchars($disclosure_data['results']['xii_year']['value']) : '-'; ?></td>
                        <td><?php echo isset($disclosure_data['results']['xii_registered']['value']) ? htmlspecialchars($disclosure_data['results']['xii_registered']['value']) : '-'; ?></td>
                        <td><?php echo isset($disclosure_data['results']['xii_passed']['value']) ? htmlspecialchars($disclosure_data['results']['xii_passed']['value']) : '-'; ?></td>
                        <td><span class="badge-pass"><?php echo isset($disclosure_data['results']['xii_pass_percentage']['value']) ? htmlspecialchars($disclosure_data['results']['xii_pass_percentage']['value']) : '-'; ?></span></td>
                        <td><?php echo isset($disclosure_data['results']['xii_remarks']['value']) ? htmlspecialchars($disclosure_data['results']['xii_remarks']['value']) : '-'; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- D: STAFF (TEACHING) -->
        <div class="disclosure-card">
            <div class="card-header-banner">
                <h3>D : STAFF (TEACHING)</h3>
            </div>
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 8%;">SL NO.</th>
                        <th style="width: 52%;">INFORMATION</th>
                        <th style="width: 40%;">DETAILS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>PRINCIPAL</td><td><?php echo isset($disclosure_data['staff']['principal_staff']['value']) ? htmlspecialchars($disclosure_data['staff']['principal_staff']['value']) : '1'; ?></td></tr>
                    <tr><td>2</td><td>TOTAL NO. OF TEACHERS</td><td><?php echo isset($disclosure_data['staff']['total_teachers']['value']) ? htmlspecialchars($disclosure_data['staff']['total_teachers']['value']) : '-'; ?></td></tr>
                    <tr><td></td><td>PGT</td><td><?php echo isset($disclosure_data['staff']['pgt_count']['value']) ? htmlspecialchars($disclosure_data['staff']['pgt_count']['value']) : '-'; ?></td></tr>
                    <tr><td></td><td>TGT</td><td><?php echo isset($disclosure_data['staff']['tgt_count']['value']) ? htmlspecialchars($disclosure_data['staff']['tgt_count']['value']) : '-'; ?></td></tr>
                    <tr><td></td><td>PRT</td><td><?php echo isset($disclosure_data['staff']['prt_count']['value']) ? htmlspecialchars($disclosure_data['staff']['prt_count']['value']) : '-'; ?></td></tr>
                    <tr><td>3</td><td>TEACHERS SECTION RATIO</td><td><?php echo isset($disclosure_data['staff']['teacher_section_ratio']['value']) ? htmlspecialchars($disclosure_data['staff']['teacher_section_ratio']['value']) : '1.5:1'; ?></td></tr>
                    <tr><td>4</td><td>DETAILS OF SPECIAL EDUCATOR</td><td><?php echo isset($disclosure_data['staff']['special_educator']['value']) ? htmlspecialchars($disclosure_data['staff']['special_educator']['value']) : '-'; ?></td></tr>
                    <tr><td>5</td><td>DETAILS OF COUNSELLOR AND WELLNESS TEACHER</td><td><?php echo isset($disclosure_data['staff']['counsellor_details']['value']) ? htmlspecialchars($disclosure_data['staff']['counsellor_details']['value']) : '-'; ?></td></tr>
                </tbody>
            </table>
        </div>

        <!-- E: SCHOOL INFRASTRUCTURE -->
        <div class="disclosure-card">
            <div class="card-header-banner">
                <h3>E : SCHOOL INFRASTRUCTURE</h3>
            </div>
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th style="width: 8%;">SL NO.</th>
                        <th style="width: 52%;">INFORMATION</th>
                        <th style="width: 40%;">DETAILS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>TOTAL CAMPUS AREA OF THE SCHOOL (IN SQ MTR)</td><td><?php echo isset($disclosure_data['infrastructure']['campus_area']['value']) ? htmlspecialchars($disclosure_data['infrastructure']['campus_area']['value']) : '-'; ?></td></tr>
                    <tr><td>2</td><td>NO. AND SIZE OF THE CLASS ROOMS (IN SQ MTR)</td><td><?php echo isset($disclosure_data['infrastructure']['classrooms_details']['value']) ? htmlspecialchars($disclosure_data['infrastructure']['classrooms_details']['value']) : '-'; ?></td></tr>
                    <tr><td>3</td><td>NO. AND SIZE OF LABORATORIES INCLUDING COMPUTER LABS (IN SQ MTR)</td><td><?php echo isset($disclosure_data['infrastructure']['labs_details']['value']) ? htmlspecialchars($disclosure_data['infrastructure']['labs_details']['value']) : '-'; ?></td></tr>
                    <tr><td>4</td><td>INTERNET FACILITY (Y/N)</td><td><?php echo isset($disclosure_data['infrastructure']['internet_facility']['value']) ? htmlspecialchars($disclosure_data['infrastructure']['internet_facility']['value']) : 'Yes'; ?></td></tr>
                    <tr><td>5</td><td>NO. OF GIRLS TOILETS</td><td><?php echo isset($disclosure_data['infrastructure']['girls_toilets']['value']) ? htmlspecialchars($disclosure_data['infrastructure']['girls_toilets']['value']) : '-'; ?></td></tr>
                    <tr><td>6</td><td>NO. OF BOYS TOILETS</td><td><?php echo isset($disclosure_data['infrastructure']['boys_toilets']['value']) ? htmlspecialchars($disclosure_data['infrastructure']['boys_toilets']['value']) : '-'; ?></td></tr>
                    <tr>
                        <td>7</td>
                        <td>LINK OF YOUTUBE VIDEO OF THE INSPECTION OF SCHOOL COVERING THE INFRASTRUCTURE OF THE SCHOOL</td>
                        <td>
                            <?php if (!empty($disclosure_data['infrastructure']['youtube_inspection_video']['value'])): ?>
                                <a href="<?php echo htmlspecialchars($disclosure_data['infrastructure']['youtube_inspection_video']['value']); ?>" target="_blank" class="text-danger" style="font-weight:600;"><i class="fa fa-youtube-play"></i> Watch Inspection Video</a>
                            <?php else: ?>
                                <span class="text-muted" style="font-size:12px;">Not Provided</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="sr-disc-footer">
        &copy; <?php echo date('Y'); ?> Sunrise International Public School, Nechhwa, Sikar. &nbsp;&bull;&nbsp;
        <a href="<?php echo base_url(); ?>">Home</a> &nbsp;&bull;&nbsp;
        <a href="<?php echo site_url('page/contact'); ?>">Contact Us</a>
    </footer>
</body>
</html>
