<?php
$sr_phone_raw   = !empty($school_setting->phone) ? $school_setting->phone : '9828512821';
$sr_phone_clean = preg_replace('/[^0-9+]/', '', preg_split('~[/,;|]~', $sr_phone_raw)[0]);
$sr_phone_tel   = (strlen($sr_phone_clean) === 10) ? '+91' . $sr_phone_clean : $sr_phone_clean;
$sr_email       = !empty($school_setting->email) ? $school_setting->email : 'sunriseschool33@gmail.com';
$sr_address     = !empty($school_setting->address) ? $school_setting->address : 'Nechhwa, Dist. Sikar, Rajasthan';
$flash_msg      = $this->session->flashdata('msg');
$flash_err      = $this->session->flashdata('error');
?>

<section class="sr-page-hero">
    <div class="sr-container">
        <div class="sr-breadcrumb">
            <a href="<?php echo base_url(); ?>">Home</a> <span>/</span> <span>Contact Us</span>
        </div>
        <h1>Contact &amp; Campus Visit</h1>
        <p>We are happy to assist parents with admissions, fee details, transport routes, and campus tour bookings.</p>
    </div>
</section>

<section class="sr-section">
    <div class="sr-container">
        <div class="sr-notice-grid">
            <div class="sr-panel">
                <div class="sr-panel-head">
                    <h3><i class="fa fa-paper-plane" style="color:#d97706;"></i> Send Us an Enquiry</h3>
                </div>

                <?php if (!empty($flash_msg)) { ?>
                    <div class="alert alert-success" role="alert" style="border-radius:10px;"><?php echo $flash_msg; ?></div>
                <?php } ?>
                <?php if (!empty($flash_err)) { ?>
                    <div class="alert alert-danger" role="alert" style="border-radius:10px;"><?php echo $flash_err; ?></div>
                <?php } ?>

                <form action="<?php echo site_url('contact-submit'); ?>" method="post">
                    <div class="sr-grid-2">
                        <div class="sr-form-group">
                            <label for="sr_name">Parent / Student Name *</label>
                            <input type="text" id="sr_name" name="name" class="sr-input" required placeholder="Enter full name">
                        </div>
                        <div class="sr-form-group">
                            <label for="sr_phone">Mobile Number *</label>
                            <input type="tel" id="sr_phone" name="phone" class="sr-input" required placeholder="e.g. 9828512821">
                        </div>
                    </div>
                    <div class="sr-grid-2">
                        <div class="sr-form-group">
                            <label for="sr_email">Email Address</label>
                            <input type="email" id="sr_email" name="email" class="sr-input" placeholder="you@example.com">
                        </div>
                        <div class="sr-form-group">
                            <label for="sr_subject">Enquiry Type</label>
                            <select id="sr_subject" name="subject" class="sr-input">
                                <option value="Admission Enquiry 2027-28">Admission Enquiry 2027-28</option>
                                <option value="Campus Visit Booking">Schedule Campus Visit</option>
                                <option value="Fee Structure Enquiry">Fee Structure Enquiry</option>
                                <option value="Transport Route Enquiry">Transport Route Enquiry</option>
                                <option value="General Enquiry">General Enquiry</option>
                            </select>
                        </div>
                    </div>
                    <div class="sr-form-group">
                        <label for="sr_message">Message *</label>
                        <textarea id="sr_message" name="description" class="sr-input" rows="4" required placeholder="Tell us the class you are interested in or your question..."></textarea>
                    </div>
                    <button type="submit" class="sr-btn sr-btn-amber">
                        <i class="fa fa-send"></i> Submit Enquiry
                    </button>
                </form>
            </div>

            <div class="sr-panel">
                <div class="sr-panel-head">
                    <h3><i class="fa fa-info-circle" style="color:#1a56a0;"></i> School Details</h3>
                </div>
                <ul class="sr-footer-contact" style="color:#1e293b;">
                    <li style="color:#1e293b;">
                        <i class="fa fa-map-marker"></i>
                        <div><strong>Campus Address</strong><br><?php echo htmlspecialchars($sr_address, ENT_QUOTES, 'UTF-8'); ?></div>
                    </li>
                    <li style="color:#1e293b;">
                        <i class="fa fa-phone"></i>
                        <div><strong>Admission Helpline</strong><br><a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" style="color:#1a56a0;font-weight:600;"><?php echo htmlspecialchars($sr_phone_raw, ENT_QUOTES, 'UTF-8'); ?></a></div>
                    </li>
                    <li style="color:#1e293b;">
                        <i class="fa fa-envelope-o"></i>
                        <div><strong>Email</strong><br><a href="mailto:<?php echo htmlspecialchars($sr_email, ENT_QUOTES, 'UTF-8'); ?>" style="color:#1a56a0;font-weight:600;"><?php echo htmlspecialchars($sr_email, ENT_QUOTES, 'UTF-8'); ?></a></div>
                    </li>
                    <li style="color:#1e293b;">
                        <i class="fa fa-clock-o"></i>
                        <div><strong>Office Hours</strong><br>Mon &ndash; Sat: 8:00 AM &ndash; 2:30 PM</div>
                    </li>
                </ul>
                <hr style="margin:22px 0;border-color:#e2e8f0;">
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <a href="https://wa.me/919828512821" target="_blank" rel="noopener" class="sr-btn sr-btn-navy" style="width:100%;">
                        <i class="fa fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    <a href="https://www.google.com/maps/place/Sunrise+International+Public+School/data=!4m2!3m1!1s0x0:0x6ccf70cd70a06601?sa=X&ved=1t:2428&ictx=111" target="_blank" rel="noopener" class="sr-btn sr-btn-outline-navy" style="width:100%;">
                        <i class="fa fa-map-marker"></i> Open in Google Maps
                    </a>
                    <a href="https://www.facebook.com/sunriseeduhubnechhwa/" target="_blank" rel="noopener" class="sr-btn sr-btn-outline-navy" style="width:100%;">
                        <i class="fa fa-facebook"></i> Follow on Facebook
                    </a>
                </div>
            </div>
        </div>

        <div style="margin-top:32px;border-radius:16px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 10px 28px rgba(11,31,58,0.08);">
            <iframe
                title="Sunrise International Public School Nechhwa Location Map"
                src="https://www.google.com/maps?q=Sunrise+International+Public+School,+Nechhwa,+Sikar,+Rajasthan&output=embed"
                width="100%"
                height="340"
                style="border:0;display:block;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
