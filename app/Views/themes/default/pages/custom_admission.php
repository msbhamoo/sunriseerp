<?php
$sr_phone_raw   = !empty($school_setting->phone) ? $school_setting->phone : '9828512821';
$sr_phone_clean = preg_replace('/[^0-9+]/', '', preg_split('~[/,;|]~', $sr_phone_raw)[0]);
$sr_phone_tel   = (strlen($sr_phone_clean) === 10) ? '+91' . $sr_phone_clean : $sr_phone_clean;
?>

<section class="sr-page-hero">
    <div class="sr-container">
        <div class="sr-breadcrumb">
            <a href="<?php echo base_url(); ?>">Home</a> <span>/</span> <span>Admissions</span>
        </div>
        <h1>Admissions Open &bull; Session 2027&ndash;28</h1>
        <p>Join Sunrise International Public School, Nechhwa for a strong CBSE academic foundation and caring campus environment.</p>
    </div>
</section>

<section class="sr-section">
    <div class="sr-container">
        <div class="sr-section-head">
            <div class="sr-kicker"><i class="fa fa-list-ol"></i> How to Apply</div>
            <h2>Simple 4-Step Admission Process</h2>
            <p>We keep onboarding transparent, welcoming, and supportive for parents and students.</p>
        </div>
        <div class="sr-grid-4">
            <div class="sr-step-card">
                <div class="sr-step-num">1</div>
                <h3>Enquiry</h3>
                <p>Call our desk or visit the school office to learn about classes, transport, and scholarships.</p>
            </div>
            <div class="sr-step-card">
                <div class="sr-step-num">2</div>
                <h3>Online Registration</h3>
                <p>Fill out the online admission application with student, parent, and previous school details.</p>
            </div>
            <div class="sr-step-card">
                <div class="sr-step-num">3</div>
                <h3>Interaction / Assessment</h3>
                <p>Meet our academic team for an age-appropriate student interaction and campus tour.</p>
            </div>
            <div class="sr-step-card">
                <div class="sr-step-num">4</div>
                <h3>Confirm Enrollment</h3>
                <p>Submit the required documents and complete fee formalities to reserve the seat.</p>
            </div>
        </div>
        <div style="text-align:center;margin-top:36px;">
            <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn sr-btn-amber">
                <i class="fa fa-pencil-square-o"></i> Open Online Admission Form
            </a>
        </div>
    </div>
</section>

<section class="sr-section sr-section-alt">
    <div class="sr-container">
        <div class="sr-grid-2">
            <div class="sr-panel">
                <div class="sr-panel-head">
                    <h3><i class="fa fa-folder-open-o" style="color:#d97706;"></i> Documents Required</h3>
                </div>
                <ul class="sr-checklist" style="grid-template-columns:1fr;margin:0;">
                    <li><i class="fa fa-check-circle"></i> Birth Certificate (copy) for age verification</li>
                    <li><i class="fa fa-check-circle"></i> Previous school report card / mark sheet</li>
                    <li><i class="fa fa-check-circle"></i> Original Transfer Certificate (TC) (Class II onwards)</li>
                    <li><i class="fa fa-check-circle"></i> Aadhaar Card copy of student &amp; parents</li>
                    <li><i class="fa fa-check-circle"></i> 4 recent passport-size photographs of the student</li>
                    <li><i class="fa fa-check-circle"></i> Category certificate (if applicable)</li>
                </ul>
            </div>

            <div class="sr-panel">
                <div class="sr-panel-head">
                    <h3><i class="fa fa-trophy" style="color:#1a56a0;"></i> Scholarships &amp; SSAT</h3>
                </div>
                <p style="color:#52627a;margin-bottom:16px;">
                    Meritorious students can earn fee concessions through our <strong>Sunrise Scholarship &amp; Admission Test (SSAT)</strong>. Scholarships recognize academic aptitude, consistent attendance, and outstanding talent.
                </p>
                <div class="sr-btn-group">
                    <a href="<?php echo site_url('scholarshipregister'); ?>" class="sr-btn sr-btn-navy sr-btn-sm">SSAT Details</a>
                    <a href="<?php echo site_url('page/fee-structure'); ?>" class="sr-btn sr-btn-outline-navy sr-btn-sm">View Fee Structure</a>
                </div>
                <hr style="margin:22px 0;border-color:#e2e8f0;">
                <p style="margin:0;color:#1e293b;font-size:14.5px;">
                    <strong>Admission Helpline:</strong>
                    <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" style="color:#1a56a0;font-weight:700;text-decoration:none;"><?php echo htmlspecialchars($sr_phone_raw, ENT_QUOTES, 'UTF-8'); ?></a>
                    <br><span style="color:#52627a;font-size:13.5px;">Mon &ndash; Sat: 8:00 AM &ndash; 2:30 PM</span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="sr-cta-band">
    <div class="sr-container">
        <h2>Seats Filling Fast for 2027&ndash;28</h2>
        <p>Start your online registration today or call our admission desk for personalized assistance.</p>
        <div class="sr-btn-group">
            <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn sr-btn-navy">Start Online Admission</a>
            <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" class="sr-btn sr-cta-outline-dark"><i class="fa fa-phone"></i> Call <?php echo htmlspecialchars($sr_phone_raw, ENT_QUOTES, 'UTF-8'); ?></a>
        </div>
    </div>
</section>
