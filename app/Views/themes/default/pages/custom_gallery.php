<?php
$real_base = base_url('backend/themes/default/images/sunrise/real/');
$img_base  = base_url('backend/themes/default/images/sunrise/');
$items = array(
    array('url' => $real_base . 'extempore-group.jpg',      'title' => 'English Extempore Winners with Faculty',            'cat' => 'Speaking & Leadership'),
    array('url' => $real_base . 'extempore-samira.jpg',     'title' => 'Samira Khan (XI-B) — Inter-School Merit',           'cat' => 'Speaking & Leadership'),
    array('url' => $real_base . 'extempore-sonu.jpg',       'title' => 'Sonu Choudhary (IX-B) — Inter-School Merit',        'cat' => 'Speaking & Leadership'),
    array('url' => $real_base . 'extempore-topper-1.jpg',   'title' => 'English Extempore School Topper',                   'cat' => 'Speaking & Leadership'),
    array('url' => $real_base . 'extempore-topper-2.jpg',   'title' => 'English Extempore School Topper',                   'cat' => 'Speaking & Leadership'),
    array('url' => $real_base . 'award-shweta-rank1.jpg',   'title' => 'Shweta — All Rajasthan Rank 1 (Sarvodaya 2026)',     'cat' => 'Toppers'),
    array('url' => $real_base . 'alumni-omprakash-icg.jpg', 'title' => 'Omprakash Thalor — Asst. Commandant, ICG',           'cat' => 'Alumni'),
    array('url' => $real_base . 'award-sewa-boys.jpg',      'title' => 'Team VOLTGUARD — Block 1st & State Qualifier',       'cat' => 'Innovation'),
    array('url' => $real_base . 'award-sewa-girls.jpg',     'title' => 'Sakshi & Lakshita — DOIT&C Block 1st',               'cat' => 'Innovation'),
    array('url' => $real_base . 'award-voltguard-cheque.jpg','title' => '₹25,000 District Prize Cheque — Team VOLTGUARD',    'cat' => 'Innovation'),
    array('url' => $real_base . 'news-startup-quest.jpg',   'title' => 'Startup Quest — 1st Position Press Coverage',        'cat' => 'Press & News'),
    array('url' => $real_base . 'event-maths-1.jpg',        'title' => 'National Mathematics Day Performance',               'cat' => 'Events'),
    array('url' => $real_base . 'event-maths-2.jpg',        'title' => 'Interactive Activity on Stage',               'cat' => 'Events'),
    array('url' => $real_base . 'event-maths-3.jpg',        'title' => 'Maths Day Student Posters',                   'cat' => 'Events'),
    array('url' => $real_base . 'event-felicitation.jpg',   'title' => 'Achievers Felicitation Ceremony',             'cat' => 'Achievements'),
    array('url' => $real_base . 'news-para-volleyball.jpg', 'title' => '6th State Para Volleyball Championship 2027', 'cat' => 'Press & News'),
    array('url' => $real_base . 'poster-admission-2027.jpg','title' => 'Admissions Open 2027–28',                     'cat' => 'Updates'),
    array('url' => $real_base . 'clat-kavita.jpg',          'title' => 'Kavita Doot — AIR 799 (OBC 103)',             'cat' => 'CLAT 2027'),
    array('url' => $real_base . 'clat-karishma.jpg',        'title' => 'Karishma Mew — AIR SC 289',                   'cat' => 'CLAT 2027'),
    array('url' => $real_base . 'clat-mahi.jpg',            'title' => 'Mahi Soni — Raj OBC 1105',                    'cat' => 'CLAT 2027'),
    array('url' => $real_base . 'clat-usha.jpg',            'title' => 'Usha — AIR OBC 3500',                         'cat' => 'CLAT 2027'),
    array('url' => $real_base . 'clat-armeen.jpg',          'title' => 'Armeen Bano — Raj Gen 3653',                  'cat' => 'CLAT 2027'),
    array('url' => $real_base . 'clat-madhavi.jpg',         'title' => 'Madhavi Sharma — Raj EWS 3924',               'cat' => 'CLAT 2027'),
    array('url' => $img_base  . 'hero-campus.jpg',          'title' => 'Main Campus & Courtyard',                     'cat' => 'Campus'),
    array('url' => $img_base  . 'about-classroom.jpg',      'title' => 'Interactive Smart Classroom',                 'cat' => 'Academics'),
    array('url' => $img_base  . 'science-lab.jpg',          'title' => 'Science & Practical Lab',                     'cat' => 'Laboratories'),
);
?>

<section class="sr-page-hero">
    <div class="sr-container">
        <div class="sr-breadcrumb">
            <a href="<?php echo base_url(); ?>">Home</a> <span>/</span> <span>Gallery</span>
        </div>
        <h1>Campus Gallery, Events &amp; Press</h1>
        <p>Click any photo, CLAT 2027 result poster, or newspaper clipping to view it full screen.</p>
    </div>
</section>

<section class="sr-section">
    <div class="sr-container">
        <div class="sr-grid-3">
            <?php foreach ($items as $it) { ?>
                <a href="<?php echo $it['url']; ?>" class="sr-gallery-item sr-reveal-scale" data-sr-lightbox="<?php echo $it['url']; ?>" data-sr-caption="<?php echo htmlspecialchars($it['title'], ENT_QUOTES, 'UTF-8'); ?>">
                    <img src="<?php echo $it['url']; ?>" alt="<?php echo htmlspecialchars($it['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" style="object-position:top center;">
                    <span class="sr-gallery-cap"><?php echo htmlspecialchars($it['cat'] . ' — ' . $it['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<section class="sr-cta-band">
    <div class="sr-container">
        <h2>Want to See More of Our Campus?</h2>
        <p>Book a guided campus tour at Sikar&ndash;Salasar Road, Nechhwa and meet our faculty in person.</p>
        <div class="sr-btn-group">
            <a href="<?php echo site_url('page/contact'); ?>" class="sr-btn sr-btn-navy">Schedule Campus Visit</a>
            <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn sr-cta-outline-dark">Apply Online 2027&ndash;28</a>
        </div>
    </div>
</section>
