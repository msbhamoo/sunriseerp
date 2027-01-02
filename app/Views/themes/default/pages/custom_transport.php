<?php
$sr_phone_raw   = !empty($school_setting->phone) ? $school_setting->phone : '9828512821';
$sr_phone_clean = preg_replace('/[^0-9+]/', '', preg_split('~[/,;|]~', $sr_phone_raw)[0]);
$sr_phone_tel   = (strlen($sr_phone_clean) === 10) ? '+91' . $sr_phone_clean : $sr_phone_clean;
?>

<section class="sr-page-hero">
    <div class="sr-container">
        <div class="sr-breadcrumb">
            <a href="<?php echo base_url(); ?>">Home</a> <span>/</span> <span>Transport</span>
        </div>
        <h1>Safe GPS-Enabled School Transport</h1>
        <p>Reliable, monitored bus connectivity across Nechhwa and surrounding villages in Sikar district.</p>
    </div>
</section>

<section class="sr-section">
    <div class="sr-container">
        <div class="sr-grid-3">
            <div class="sr-card">
                <div class="sr-card-icon"><i class="fa fa-map-marker"></i></div>
                <h3>Live GPS Monitoring</h3>
                <p>Every bus operates on scheduled stops with active GPS tracking and strict route adherence for parent peace of mind.</p>
            </div>
            <div class="sr-card">
                <div class="sr-card-icon"><i class="fa fa-user-secret"></i></div>
                <h3>Trained Crew &amp; Attendants</h3>
                <p>Verified drivers and dedicated bus attendants assist younger students safely during boarding and drop-off.</p>
            </div>
            <div class="sr-card">
                <div class="sr-card-icon"><i class="fa fa-medkit"></i></div>
                <h3>Safety Compliance</h3>
                <p>Regular vehicle inspections, first-aid kits, fire extinguishers, and speed-governed driving standards.</p>
            </div>
        </div>

        <div class="sr-panel" style="margin-top:36px;">
            <div class="sr-panel-head">
                <h3><i class="fa fa-bus" style="color:#d97706;"></i> Route Availability &amp; Stop Verification</h3>
            </div>
            <p style="color:#52627a;margin-bottom:18px;">
                Our transport network covers major pickup points in <strong>Nechhwa</strong> and nearby connecting routes across Sikar district. To confirm bus availability, pickup timing, and transport fees for your exact village or locality, please contact our transport desk.
            </p>
            <div class="sr-btn-group">
                <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" class="sr-btn sr-btn-navy"><i class="fa fa-phone"></i> Call <?php echo htmlspecialchars($sr_phone_raw, ENT_QUOTES, 'UTF-8'); ?></a>
                <a href="<?php echo site_url('page/contact'); ?>" class="sr-btn sr-btn-outline-navy">Enquire About Route</a>
            </div>
        </div>
    </div>
</section>
