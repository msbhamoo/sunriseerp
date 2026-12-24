<?php
$theme_color = !empty($sch_setting[0]['theme_color']) ? $sch_setting[0]['theme_color'] : '#0c563e';
$titleCase = function ($str) {
    $str = trim((string) $str);
    if ($str === '') {
        return '';
    }
    return function_exists('mb_convert_case')
        ? mb_convert_case($str, MB_CASE_TITLE, 'UTF-8')
        : ucwords(strtolower($str));
};
$school_name = $titleCase(!empty($sch_setting[0]['name']) ? $sch_setting[0]['name'] : 'School');
$full_name = $titleCase(trim(($candidate['firstname'] ?? '') . ' ' . ($candidate['lastname'] ?? '')));
$father_display = $titleCase($candidate['father_name'] ?: ($candidate['guardian_name'] ?? ''));
$exam_title_display = $titleCase($candidate['exam_title'] ?? '');
$exam_center_display = $titleCase($candidate['exam_center'] ?? '');
$phase_display = $titleCase($candidate['phase_name'] ?? 'Phase 1');
$dob_formatted = !empty($candidate['dob']) && $candidate['dob'] !== '0000-00-00' ? date('d-M-Y', strtotime($candidate['dob'])) : '';
$exam_date_formatted = !empty($candidate['exam_date']) ? date('d-M-Y (l) \a\t h:i A', strtotime($candidate['exam_date'])) : 'Schedule TBA';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admit Card - <?php echo htmlspecialchars($candidate['roll_no'] ?? ''); ?></title>
    <style>
        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            margin: 0;
            padding: 0;
            background: #f3f4f6;
        }

        body {
            font-family: 'Times New Roman', serif;
            color: #222;
            padding: 15px 10px 30px 10px;
        }

        .no-print {
            text-align: center;
            margin-bottom: 15px;
        }

        .btn-print {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-block-size: 44px;
            background: <?php echo $theme_color; ?>;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 22px;
            font-family: system-ui, -apple-system, Arial, sans-serif;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.16);
        }

        .btn-print:hover {
            opacity: 0.92;
        }

        .cert-border {
            border: 2px solid #222;
            border-radius: 10px;
            padding: 0;
            margin: 0 auto;
            max-width: 820px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 6px 22px rgba(0, 0, 0, 0.08);
            container: admitcard / inline-size;
        }

        .cert-inner {
            padding: 18px 24px 24px 24px;
            position: relative;
            background-color: #fcfcfc;
            width: 100%;
        }

        .header-banner {
            text-align: center;
            margin-bottom: 20px;
        }

        .header-banner img {
            max-width: 100%;
            height: auto;
        }

        .header-fallback {
            text-align: center;
            border-bottom: 1px solid #ccc;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .header-fallback h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #111;
        }

        .title-block {
            position: relative;
            margin-bottom: 20px;
            text-align: center;
            min-height: 110px;
        }

        .student-photo {
            width: 100px;
            height: 125px;
            border: 1px solid #aaa;
            padding: 4px;
            background: #fff;
            position: absolute;
            right: 0;
            top: 0;
            object-fit: cover;
        }

        .student-photo-placeholder {
            width: 100px;
            height: 125px;
            border: 1px solid #aaa;
            padding: 4px;
            background: #fff;
            position: absolute;
            right: 0;
            top: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 11px;
            color: #777;
            font-family: Arial, sans-serif;
        }

        .title-center {
            padding: 0 115px;
        }

        .cert-title-container {
            border-bottom: 2px solid <?php echo $theme_color; ?>;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }

        .cert-title {
            color: <?php echo $theme_color; ?>;
            font-size: 20px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .exam-subtitle {
            font-size: 16px;
            font-weight: bold;
            color: #111;
            margin-bottom: 6px;
        }

        .cert-meta {
            font-size: 15px;
            color: #444;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 18px;
            font-size: 15px;
        }

        .details-table td {
            padding: 7px 10px;
            border: 1px solid #d1d5db;
            vertical-align: middle;
        }

        .details-label {
            width: 24%;
            font-weight: bold;
            color: #333;
            background-color: #f3f4f6;
        }

        .details-val {
            width: 26%;
            color: #111;
        }

        .roll-highlight {
            font-weight: bold;
            font-size: 16px;
            color: <?php echo $theme_color; ?>;
        }

        .section-heading {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: <?php echo $theme_color; ?>;
            border-bottom: 1px solid #d1d5db;
            padding-bottom: 4px;
            margin: 16px 0 8px 0;
        }

        .instructions-box {
            border: 1px solid #d1d5db;
            border-left: 3px solid <?php echo $theme_color; ?>;
            background: #fff;
            padding: 10px 14px;
            font-size: 13px;
            line-height: 1.6;
            color: #222;
        }

        .instructions-box ol {
            margin: 4px 0 0 0;
            padding-left: 18px;
        }

        .footer-table {
            width: 100%;
            margin-top: 38px;
            border-collapse: collapse;
        }

        .footer-table td {
            vertical-align: bottom;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #222;
            width: 82%;
            margin: 0 auto 5px auto;
        }

        .signature-title {
            font-size: 14px;
            font-weight: bold;
            color: #222;
        }

        .issue-date {
            text-align: left;
            font-size: 14px;
            color: #222;
        }

        @media screen {
            @container admitcard (inline-size < 600px) {
                .cert-inner {
                    padding: 14px 14px 20px 14px;
                }

                .header-fallback h1 {
                    font-size: 18px;
                }

                .title-block {
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 12px;
                    min-height: 0;
                }

                .student-photo,
                .student-photo-placeholder {
                    position: static;
                    order: 2;
                }

                .title-center {
                    padding: 0;
                    order: 1;
                    width: 100%;
                }

                .cert-title {
                    font-size: 17px;
                }

                .details-table,
                .details-table tbody {
                    display: block;
                    width: 100%;
                }

                .details-table tr {
                    display: grid;
                    grid-template-columns: minmax(110px, 38%) 1fr;
                }

                .details-label,
                .details-val {
                    width: auto;
                    font-size: 13.5px;
                    overflow-wrap: anywhere;
                }

                .footer-table,
                .footer-table tbody {
                    display: block;
                    width: 100%;
                    margin-top: 24px;
                }

                .footer-table tr {
                    display: flex;
                    flex-direction: column;
                    gap: 24px;
                    align-items: center;
                }

                .footer-table td {
                    width: 100% !important;
                    display: block;
                }

                .issue-date {
                    text-align: center;
                }

                .signature-line {
                    width: 70%;
                }
            }
        }

        @media print {
            html, body {
                margin: 0;
                padding: 5px;
                width: 100%;
                background: #fff;
            }

            .no-print {
                display: none !important;
            }

            .cert-border {
                margin: 10px 20px;
                max-width: 100%;
                border: 2px solid #222 !important;
                border-radius: 8px;
                box-shadow: none;
                page-break-after: avoid;
            }

            .cert-inner {
                background-color: #fcfcfc !important;
                padding: 15px 20px 20px 20px;
            }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" class="btn-print">&#128424; Print Candidate Admit Card</button>
</div>

<div class="cert-border">
    <div class="cert-inner">

        <?php if (!empty($general_purpose_header)) { ?>
            <div class="header-banner" style="margin-bottom: 12px;">
                <img src="<?php echo base_url('uploads/print_headerfooter/general_purpose/' . $general_purpose_header); ?>" alt="<?php echo htmlspecialchars($school_name); ?>">
                <div style="font-size: 13px; font-weight: bold; color: #222; margin-top: 4px;">Mob: 9783200821, 8696512821</div>
            </div>
        <?php } else { ?>
            <div class="header-fallback">
                <h1><?php echo htmlspecialchars($school_name); ?></h1>
                <?php if (!empty($sch_setting[0]['address'])) { ?>
                    <div style="font-size: 13px; color: #555; margin-top: 4px;"><?php echo htmlspecialchars($sch_setting[0]['address']); ?></div>
                <?php } ?>
                <div style="font-size: 13px; font-weight: bold; color: #222; margin-top: 4px;">Mob: 9783200821, 8696512821</div>
            </div>
        <?php } ?>

        <div class="title-block">
            <?php if (!empty($candidate['image'])) { ?>
                <img src="<?php echo base_url($candidate['image']); ?>" class="student-photo" alt="Candidate Photo">
            <?php } else { ?>
                <div class="student-photo-placeholder">PASSPORT<br>PHOTO</div>
            <?php } ?>

            <div class="title-center">
                <div class="cert-title-container">
                    <span class="cert-title">Official Admit Card</span>
                </div>
                <div class="exam-subtitle">
                    <?php echo htmlspecialchars($exam_title_display); ?>
                </div>
            </div>
        </div>

        <div class="section-heading">Candidate &amp; Examination Details</div>
        <table class="details-table">
            <tr>
                <td class="details-label">Candidate Name</td>
                <td class="details-val"><strong><?php echo htmlspecialchars($full_name); ?></strong></td>
                <td class="details-label">Roll Number</td>
                <td class="details-val"><span class="roll-highlight"><?php echo htmlspecialchars($candidate['roll_no'] ?? ''); ?></span></td>
            </tr>
            <tr>
                <td class="details-label">Father's Name</td>
                <td class="details-val"><?php echo htmlspecialchars($father_display); ?></td>
                <td class="details-label">Class</td>
                <td class="details-val">
                    <?php
                    $raw_cls = trim((string) ($candidate['raw_class_name'] ?? ($candidate['class'] ?? '')));
                    $cls = (strcasecmp($raw_cls, 'N/A') === 0 || $raw_cls === '') ? '' : $titleCase($raw_cls);
                    $sec = $titleCase($candidate['section'] ?? '');
                    if ($cls === '') {
                        echo '';
                    } elseif (!empty($candidate['is_external'])) {
                        echo (stripos($cls, 'Class') === 0 ? '' : 'Class ') . htmlspecialchars($cls);
                    } else {
                        echo (stripos($cls, 'Class') === 0 ? '' : 'Class ') . htmlspecialchars($cls) . ($sec !== '' ? ' (Section ' . htmlspecialchars($sec) . ')' : '');
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td class="details-label">Exam Date &amp; Time</td>
                <td class="details-val"><strong><?php echo htmlspecialchars($exam_date_formatted); ?></strong></td>
                <td class="details-label">Duration</td>
                <td class="details-val"><?php echo htmlspecialchars((string) ($candidate['duration_minutes'] ?? '60')); ?> Minutes</td>
            </tr>
            <tr>
                <td class="details-label">Exam Center / Venue</td>
                <td class="details-val"><strong><?php echo htmlspecialchars($exam_center_display); ?></strong></td>
                <td class="details-label">Exam Mode</td>
                <td class="details-val"><?php echo htmlspecialchars($titleCase($candidate['exam_mode'] ?? 'Offline') . ' Exam'); ?></td>
            </tr>
        </table>

        <div class="instructions-box">
            <strong>IMPORTANT INSTRUCTIONS FOR CANDIDATES:</strong>
            <ol>
                <li>Candidates must carry this printed Admit Card along with a valid School / Photo ID.</li>
                <li>Report to the examination center at least 20 minutes prior to the scheduled start time.</li>
                <li><?php echo htmlspecialchars(!empty($candidate['instructions']) ? $candidate['instructions'] : 'Mobile phones, smartwatches, calculators, and electronic gadgets are strictly prohibited inside the examination hall.'); ?></li>
            </ol>
        </div>

        <table class="footer-table">
            <tr>
                <td width="28%">
                    <div class="issue-date">
                        <strong>Date:</strong> <?php echo date('d-M-Y'); ?>
                    </div>
                </td>
                <td width="36%">
                    <div class="signature-line"></div>
                    <div class="signature-title">Candidate Signature</div>
                </td>
                <td width="36%">
                    <div class="signature-line"></div>
                    <div class="signature-title">Controller of Examinations / Principal</div>
                </td>
            </tr>
        </table>

    </div>
</div>

</body>
</html>
