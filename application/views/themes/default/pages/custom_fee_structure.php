<?php
$sr_phone_raw   = !empty($school_setting->phone) ? $school_setting->phone : '9828512821';
$sr_phone_clean = preg_replace('/[^0-9+]/', '', preg_split('~[/,;|]~', $sr_phone_raw)[0]);
$sr_phone_tel   = (strlen($sr_phone_clean) === 10) ? '+91' . $sr_phone_clean : $sr_phone_clean;
?>

<section class="sr-page-hero">
    <div class="sr-container">
        <div class="sr-breadcrumb">
            <a href="<?php echo base_url(); ?>">Home</a> <span>/</span> <span>Fee Structure</span>
        </div>
        <h1>Fee Structure &amp; Payment Guidelines</h1>
        <p>Transparent academic fee structure for session 2027&ndash;28. Contact the school office for exact class-wise fee schedules and sibling/scholarship concessions.</p>
    </div>
</section>

<section class="sr-section">
    <div class="sr-container">
        <div class="sr-table-wrap">
            <table class="sr-table">
                <thead>
                    <tr>
                        <th>Wing / Class Group</th>
                        <th>Curriculum Pattern</th>
                        <th>Installment Schedule</th>
                        <th>Fee Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Pre-Primary (Nursery &ndash; UKG)</strong></td>
                        <td>Activity-based CBSE Foundation</td>
                        <td>Quarterly / Installment options</td>
                        <td>Available at school desk</td>
                    </tr>
                    <tr>
                        <td><strong>Primary (Classes I &ndash; V)</strong></td>
                        <td>CBSE English Medium + Smart Class</td>
                        <td>Quarterly / Installment options</td>
                        <td>Available at school desk</td>
                    </tr>
                    <tr>
                        <td><strong>Middle (Classes VI &ndash; VIII)</strong></td>
                        <td>CBSE + Pre-Foundation &amp; Labs</td>
                        <td>Quarterly / Installment options</td>
                        <td>Available at school desk</td>
                    </tr>
                    <tr>
                        <td><strong>Secondary (Classes IX &ndash; X)</strong></td>
                        <td>CBSE Board + Regular Testing</td>
                        <td>Quarterly / Installment options</td>
                        <td>Available at school desk</td>
                    </tr>
                    <tr>
                        <td><strong>Senior Secondary (Classes XI &ndash; XII)</strong></td>
                        <td>CBSE Streams + Practical Labs</td>
                        <td>Quarterly / Installment options</td>
                        <td>Available at school desk</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="sr-grid-2" style="margin-top:32px;">
            <div class="sr-card">
                <div class="sr-card-icon"><i class="fa fa-graduation-cap"></i></div>
                <h3>Scholarship &amp; Sibling Concessions</h3>
                <p>Merit scholarships are available via the Sunrise Scholarship &amp; Admission Test (SSAT), and families with more than one enrolled child may enquire about sibling concession eligibility.</p>
            </div>
            <div class="sr-card">
                <div class="sr-card-icon"><i class="fa fa-credit-card"></i></div>
                <h3>Online Fee Portal &amp; Receipts</h3>
                <p>Existing parents can view dues, make fee payments, and download official receipts anytime through the Parent / Student Login portal.</p>
                <div style="margin-top:16px;">
                    <a href="<?php echo site_url('site/userlogin'); ?>" class="sr-btn sr-btn-navy sr-btn-sm">Open Parent Portal</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="sr-cta-band">
    <div class="sr-container">
        <h2>Need Exact Class-Wise Fee Information?</h2>
        <p>Speak with our accounts &amp; admission desk for the complete 2027&ndash;28 fee sheet including optional transport charges.</p>
        <div class="sr-btn-group">
            <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" class="sr-btn sr-btn-navy"><i class="fa fa-phone"></i> Call <?php echo htmlspecialchars($sr_phone_raw, ENT_QUOTES, 'UTF-8'); ?></a>
            <a href="<?php echo site_url('page/contact'); ?>" class="sr-btn sr-cta-outline-dark">Request Fee Sheet</a>
        </div>
    </div>
</section>
