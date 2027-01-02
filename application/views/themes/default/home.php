<?php
$img_base       = base_url('backend/themes/default/images/sunrise/');
$opt_base       = $img_base . 'opt/';
$real_base      = $img_base . 'real/';
$sr_phone_raw   = !empty($school_setting->phone) ? $school_setting->phone : '9828512821';
$sr_phone_clean = preg_replace('/[^0-9+]/', '', preg_split('~[/,;|]~', $sr_phone_raw)[0]);
$sr_phone_tel   = (strlen($sr_phone_clean) === 10) ? '+91' . $sr_phone_clean : $sr_phone_clean;

/* One source for the visible FAQ and its FAQPage structured data, so they can never disagree. */
$sr_faqs = array(
    array(
        'q' => 'Is Sunrise International Public School, Nechhwa affiliated to CBSE?',
        'a' => 'Yes. Sunrise International Public School, Nechhwa is a CBSE English medium school. Its CBSE affiliation number is 1730833 and its school code is 11182. The affiliation letter and other documents are published on the Mandatory Public Disclosure page.',
        'link' => array('cbse_disclosure', 'See the CBSE disclosure'),
    ),
    array(
        'q' => 'Which classes does the school offer?',
        'a' => 'The school runs from Nursery to Class XII: Pre-Primary and Primary (Nursery to Class V), Middle (VI to VIII), Secondary (IX and X) and Senior Secondary (XI and XII).',
        'link' => array('page/academics', 'Explore academics'),
    ),
    array(
        'q' => 'How do I apply for admission for 2027-28?',
        'a' => 'Admissions for 2027-28 are open. Fill in the online admission form, bring your child for a friendly interaction and campus tour, then submit the documents and complete the fee formalities to confirm the seat.',
        'link' => array('online_admission', 'Open the admission form'),
    ),
    array(
        'q' => 'Which documents are needed for admission?',
        'a' => 'You need a copy of the birth certificate, the previous report card, the original Transfer Certificate (Class II onwards), Aadhaar copies of the student and parents, four passport-size photographs, and a category certificate if it applies.',
        'link' => array('page/admission', 'See the admission checklist'),
    ),
    array(
        'q' => 'What are the fees, and are scholarships available?',
        'a' => 'Fees depend on the class and can be paid in instalments. The school office shares the exact class-wise fee sheet. Students can earn a fee concession through the Sunrise Scholarship and Admission Test (SSAT).',
        'link' => array('page/fee-structure', 'Read the fee guidelines'),
    ),
    array(
        'q' => 'Does Sunrise prepare students for CLAT, NEET, IIT-JEE and NDA?',
        'a' => 'Yes. Sunrise Education Group runs a Foundation programme for IIT-JEE, NEET, NDA and CLAT. In CLAT 2027, Kavita Doot secured All India OBC Rank 103 and Karishma Mew secured All India SC Rank 289.',
        'link' => array('#clat-2027', 'See CLAT 2027 results'),
    ),
    array(
        'q' => 'Is school transport available from nearby villages?',
        'a' => 'Yes. GPS-enabled school buses with attendants serve Nechhwa and nearby villages in Sikar district. Call the school to confirm the stop and timing for your village.',
        'link' => array('page/transport', 'Check transport details'),
    ),
    array(
        'q' => 'Where is the school, and when is the office open?',
        'a' => 'The school is on Sikar-Salasar Road, Nechhwa, Sikar district, Rajasthan 332026. The office is open Monday to Saturday, 8:00 AM to 2:30 PM.',
        'link' => array('page/contact', 'Plan a visit'),
    ),
);
?>

<!-- HERO -->
<section class="sr-h5" aria-labelledby="sr-h5-title">
    <div class="sr-h5-main">
        <div class="sr-h5-copy">
            <p class="sr-h5-flag"><a href="<?php echo site_url('page/admission'); ?>">Admissions open for 2027&ndash;28, Nursery to Class XII</a></p>
            <h1 id="sr-h5-title">The CBSE school in Nechhwa where learning <em>never stops</em></h1>
            <p class="sr-h5-lead">
                Sunrise International Public School has taught the children of Nechhwa and Sikar district since 2009, in English medium, from their first day in Nursery to board exams and beyond.
            </p>
            <div class="sr-h5-actions">
                <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn sr-btn-crimson">Apply for 2027&ndash;28</a>
                <a href="<?php echo site_url('page/contact'); ?>" class="sr-btn sr-btn-outline-navy">Book a campus visit</a>
            </div>
            <p class="sr-h5-call">
                Questions? Call <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($sr_phone_clean, ENT_QUOTES, 'UTF-8'); ?></a>, Monday to Saturday, 8:00 AM to 2:30 PM.
            </p>
        </div>
        <div class="sr-collage-v6">
            <!-- Top Row: Wide feature photo + Floating 2500+ pill above corner -->
            <div class="sr-c6-top">
                <div class="sr-m-card sr-c6-main">
                    <span class="sr-m-chip sr-m-chip-navy">CBSE &bull; ESTD. 2009</span>
                    <img src="<?php echo $opt_base; ?>hero-achievers-1200.webp"
                         srcset="<?php echo $opt_base; ?>hero-achievers-720.webp 720w, <?php echo $opt_base; ?>hero-achievers-1200.webp 1200w"
                         sizes="(max-width: 991px) 100vw, 48vw"
                         width="1200" height="718" fetchpriority="high"
                         alt="Sunrise English extempore winners with their teachers outside the school in Nechhwa">
                    <div class="sr-m-cap">
                        <strong>Award-Winning Achievers</strong>
                        <span>Extempore &amp; Academic Honours</span>
                    </div>
                </div>
                <div class="sr-c6-stat-badge">
                    <strong>2500+</strong>
                    <span>Students &bull; 86 Teachers</span>
                </div>
            </div>

            <!-- Bottom Row: Varied Shapes (Arch Portrait + Circle + Tilted Card + Clean Crest Strip) -->
            <div class="sr-c6-bottom">
                <div class="sr-m-card sr-c6-arch">
                    <span class="sr-m-chip sr-m-chip-red">Raj. #1</span>
                    <img src="<?php echo $opt_base; ?>award-shweta-rank1.webp" alt="Shweta All Rajasthan First Rank" loading="eager">
                    <div class="sr-m-cap"><strong>Shweta (XI)</strong></div>
                </div>

                <div class="sr-c6-mid">
                    <div class="sr-c6-circle-row">
                        <div class="sr-c6-circle">
                            <img src="<?php echo $opt_base; ?>coding-robotics.webp" alt="STEM and Robotics Lab" loading="eager">
                        </div>
                        <div class="sr-c6-crest-pill">
                            <img src="<?php echo $img_base; ?>sunrise-logo.png" alt="Sunrise School Crest">
                            <div>
                                <strong>Sunrise, Nechhwa</strong>
                                <span>Continuous Learning</span>
                            </div>
                        </div>
                    </div>
                    <div class="sr-m-card sr-c6-wide-mini">
                        <span class="sr-m-chip sr-m-chip-gold">CLAT OBC 103</span>
                        <img src="<?php echo $opt_base; ?>event-maths-3.webp" alt="National Mathematics Day Celebration" loading="eager">
                        <div class="sr-m-cap"><strong>Kavita AIR 799 &bull; Maths Day</strong></div>
                    </div>
                </div>

                <div class="sr-m-card sr-c6-polaroid">
                    <img src="<?php echo $opt_base; ?>sports-athletics.webp" alt="Sports and Athletics at Sunrise" loading="eager">
                    <div class="sr-c6-pol-cap">Sports &amp; Labs</div>
                </div>
            </div>
        </div>
    </div>

    <div class="sr-container">
        <div class="sr-board">
            <div class="sr-board-head">
                <h2>Results board</h2>
                <a href="#clat-2027">See all results</a>
            </div>
            <ul>
                <li><strong>103</strong><span class="sr-board-what">All India OBC Rank, CLAT 2027</span><span class="sr-board-who">Kavita Doot</span></li>
                <li><strong>289</strong><span class="sr-board-what">All India SC Rank, CLAT 2027</span><span class="sr-board-who">Karishma Mew</span></li>
                <li><strong>1st</strong><span class="sr-board-what">In Rajasthan, Sarvodaya Vichar Exam 2026</span><span class="sr-board-who">Shweta, Class XI</span></li>
                <li><strong>ICG</strong><span class="sr-board-what">Assistant Commandant, Indian Coast Guard</span><span class="sr-board-who">Omprakash Thalor, 2020 batch</span></li>
            </ul>
        </div>
    </div>
</section>

<!-- ABOUT + AT A GLANCE -->
<section class="sr-section" id="about">
    <div class="sr-container">
        <div class="sr-split">
            <div class="sr-media-frame sr-reveal-left">
                <img src="<?php echo $opt_base; ?>event-maths-1.webp" width="1000" height="750" alt="Sunrise students performing together on National Mathematics Day at school" loading="lazy">
            </div>
            <div class="sr-reveal-right">
                <h2 class="sr-h2">A school that knows every child by name</h2>
                <p class="sr-prose">
                    Sunrise International Public School is a CBSE-affiliated, English medium, Nursery to Class XII school on Sikar&ndash;Salasar Road in Nechhwa, Sikar district, Rajasthan. It is part of Sunrise Education Group and was established in 2009.
                </p>
                <p class="sr-prose">
                    Small children learn through activity and play. Older students get board preparation, practical labs and a Foundation programme for IIT-JEE, NEET, NDA and CLAT. Parents stay involved through regular meetings and progress reports.
                </p>
                <dl class="sr-facts">
                    <div><dt>Established</dt><dd>2009</dd></div>
                    <div><dt>Classes</dt><dd>Nursery to XII</dd></div>
                    <div><dt>Teachers</dt><dd>86</dd></div>
                    <div><dt>Campus</dt><dd>9,751 sq m</dd></div>
                    <div><dt>CBSE affiliation</dt><dd>1730833</dd></div>
                    <div><dt>School code</dt><dd>11182</dd></div>
                </dl>
                <div class="sr-btn-group">
                    <a href="<?php echo site_url('page/about'); ?>" class="sr-btn sr-btn-navy">Read the Principal&rsquo;s message</a>
                    <a href="<?php echo site_url('cbse_disclosure'); ?>" class="sr-btn sr-btn-outline-navy">CBSE disclosure</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ACADEMICS & WINGS -->
<section class="sr-section">
    <div class="sr-container">
        <div class="sr-acad-panel sr-reveal-scale">
            <div>
                <div class="sr-kicker" style="color:#facc15;"><i class="fa fa-graduation-cap"></i> Academic Excellence</div>
                <h2>Structured CBSE Education Across Every Stage</h2>
                <p>
                    Our curriculum integrates conceptual clarity with practical lab exposure, fluent communication, and early foundation mentoring — preparing students confidently for board exams, Olympiads, and future competitive pathways.
                </p>
                <div class="sr-btn-group">
                    <a href="<?php echo site_url('page/academics'); ?>" class="sr-btn sr-btn-amber">
                        Explore Curriculum <i class="fa fa-arrow-right"></i>
                    </a>
                    <a href="<?php echo site_url('examresult'); ?>" class="sr-btn sr-btn-outline-light">
                        View Exam Results
                    </a>
                </div>
            </div>
            <div class="sr-acad-features">
                <div class="sr-acad-feat">
                    <i class="fa fa-child"></i>
                    <h4>Pre-Primary &amp; Primary</h4>
                    <p>Play-way, phonics, numeracy, and curiosity-led discovery for Nursery to Class V.</p>
                </div>
                <div class="sr-acad-feat">
                    <i class="fa fa-flask"></i>
                    <h4>Middle &amp; Pre-Foundation</h4>
                    <p>Strong core academics for Classes VI&ndash;VIII with Olympiad &amp; analytical aptitude modules.</p>
                </div>
                <div class="sr-acad-feat">
                    <i class="fa fa-bullseye"></i>
                    <h4>Secondary Wing (IX&ndash;X)</h4>
                    <p>Focused CBSE board preparation, regular assessments, and doubt-clearing mentorship.</p>
                </div>
                <div class="sr-acad-feat">
                    <i class="fa fa-university"></i>
                    <h4>Senior Secondary (XI&ndash;XII)</h4>
                    <p>Guided streams with practical labs, career counselling, and disciplined exam readiness.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 1. INTERACTIVE TOP PERFORMERS SHOWCASE -->
<section class="sr-perf-band" id="top-performers">
    <div class="sr-container">
        <div class="sr-perf-head">
            <div>
                <div class="sr-kicker" style="color:#facc15;">Our Results</div>
                <h2>Our Top Performers</h2>
            </div>
            <div class="sr-perf-tabs" role="tablist" aria-label="Filter top performers">
                <button type="button" class="sr-perf-tab is-active" data-perf-idx="0">CLAT 2027</button>
                <button type="button" class="sr-perf-tab" data-perf-idx="1">CLAT SC 289</button>
                <button type="button" class="sr-perf-tab" data-perf-idx="2">Raj. Rank 1</button>
                <button type="button" class="sr-perf-tab" data-perf-idx="3">Innovation</button>
                <button type="button" class="sr-perf-tab" data-perf-idx="4">Alumni (ICG)</button>
            </div>
        </div>

        <div class="sr-perf-grid">
            <div class="sr-perf-stage">
                <img id="srPerfImg" src="<?php echo $opt_base; ?>clat-kavita.webp" alt="Kavita Doot CLAT 2027 OBC Rank 103">
                <div class="sr-perf-dots" id="srPerfDots">
                    <button type="button" class="sr-perf-dot is-active" data-perf-idx="0" aria-label="Slide 1"></button>
                    <button type="button" class="sr-perf-dot" data-perf-idx="1" aria-label="Slide 2"></button>
                    <button type="button" class="sr-perf-dot" data-perf-idx="2" aria-label="Slide 3"></button>
                    <button type="button" class="sr-perf-dot" data-perf-idx="3" aria-label="Slide 4"></button>
                    <button type="button" class="sr-perf-dot" data-perf-idx="4" aria-label="Slide 5"></button>
                </div>
            </div>

            <div class="sr-perf-side">
                <div class="sr-perf-glass">
                    <small id="srPerfCat">CLAT 2027 Result</small>
                    <strong id="srPerfStat">AIR 799</strong>
                    <p id="srPerfStatSub">108/120 &bull; All India OBC Rank 103</p>
                </div>
                <div class="sr-perf-glass">
                    <small>Featured Achiever</small>
                    <h3 id="srPerfTitle">Kavita Doot</h3>
                    <p id="srPerfDesc">Achieved alongside Class XII with just 6 months of dedicated preparation at Sunrise Education Group, Nechhwa.</p>
                </div>
                <a href="#clat-2027" class="sr-perf-cta">
                    <span>View all results &amp; posters</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. ORIGINAL "BEYOND MARKS" EDITORIAL SPLIT -->
<section class="sr-beyond-band" id="success-pillars">
    <div class="sr-container">
        <div class="sr-beyond-grid">
            <div class="sr-beyond-intro sr-reveal-left">
                <div class="sr-kicker"><i class="fa fa-sun-o"></i> Success in Every Field</div>
                <h2>Beyond Marks: <span>Where Students Lead</span> &amp; Create</h2>
                <p>
                    From national law ranks and state toppers to student-built safety innovations and defence officers, Sunrise nurtures well-rounded achievers across every arena.
                </p>
                <div class="sr-beyond-era">
                    <strong>2009 &rarr; 2027</strong>
                    <span>&ldquo;School that instils continuous learning&rdquo;</span>
                </div>
            </div>

            <div class="sr-beyond-list">
                <a href="#clat-2027" class="sr-beyond-row sr-reveal" data-sr-delay="1">
                    <span class="sr-beyond-num">01</span>
                    <div class="sr-beyond-body">
                        <h3>CLAT &amp; Foundation Mentoring</h3>
                        <p>All India &amp; Rajasthan ranks achieved alongside Class XII in just 6 months of focused preparation.</p>
                    </div>
                    <div class="sr-beyond-metric">
                        <span>AIR 799 &bull; OBC 103</span>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </a>

                <a href="#achievements" class="sr-beyond-row sr-reveal" data-sr-delay="2">
                    <span class="sr-beyond-num">02</span>
                    <div class="sr-beyond-body">
                        <h3>State Toppers &amp; Alumni Pride</h3>
                        <p>All Rajasthan Rank 1 in Sarvodaya Vichar Exam 2026 and alumni serving as Indian Coast Guard officers.</p>
                    </div>
                    <div class="sr-beyond-metric">
                        <span>Raj. #1 &bull; ICG Officer</span>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </a>

                <a href="#achievements" class="sr-beyond-row sr-reveal" data-sr-delay="3">
                    <span class="sr-beyond-num">03</span>
                    <div class="sr-beyond-body">
                        <h3>Innovation &amp; Ideathon</h3>
                        <p>Team VOLTGUARD qualified for State for the 2nd consecutive year alongside DOIT&amp;C Block 1st winners.</p>
                    </div>
                    <div class="sr-beyond-metric">
                        <span>&#8377;25,000 Prize</span>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </a>

                <a href="#in-the-news" class="sr-beyond-row sr-reveal" data-sr-delay="4">
                    <span class="sr-beyond-num">04</span>
                    <div class="sr-beyond-body">
                        <h3>Sports &amp; Public Speaking</h3>
                        <p>Host of the 6th State-Level Para Volleyball Championship 2027 and Inter-School Extempore winners.</p>
                    </div>
                    <div class="sr-beyond-metric">
                        <span>State Host 2027</span>
                        <i class="fa fa-arrow-right"></i>
                    </div>
                </a>
            </div>
        </div>

        <div class="sr-beyond-proof sr-reveal">
            <div><strong>17+ Years of Trust</strong><span>Serving Nechhwa &amp; Sikar Since 2009</span></div>
            <div><strong>2nd Consecutive Year</strong><span>State-Level Ideathon Selection</span></div>
            <div><strong>Holistic Campus</strong><span>Academics, Sports, Labs &amp; Leadership</span></div>
        </div>
    </div>
</section>

<!-- 3. INTERACTIVE CAMPUS & FACILITIES TABBED SWITCHER -->
<section class="sr-section sr-section-alt" id="campus-showcase">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal" style="text-align:left;margin:0 0 30px;max-width:680px;">
            <div class="sr-kicker">Campus &amp; Facilities</div>
            <h2>Modern Infrastructure for Holistic Growth</h2>
            <p>Click any wing below to explore how Sunrise nurtures learning, creativity, safety, and confidence.</p>
        </div>

        <div class="sr-fac-banner">
            <div class="sr-fac-copy">
                <span class="sr-fac-kicker" id="srFacKicker">01 / Academics</span>
                <h3 id="srFacTitle">Smart Classrooms &amp; Mentoring</h3>
                <p id="srFacDesc">Digital interactive boards, well-ventilated rooms, and structured CBSE English medium mentoring designed for clear concepts.</p>
                <div class="sr-fac-meta">
                    <span class="sr-fac-pill" id="srFacPill">86 Experienced Educators</span>
                    <a href="<?php echo site_url('page/facilities'); ?>" style="color:#facc15;font-weight:700;font-size:13.5px;text-decoration:none;">View Gallery &rarr;</a>
                </div>
            </div>
            <div class="sr-fac-media">
                <img id="srFacImg" src="<?php echo $img_base; ?>about-classroom.jpg" alt="Smart Classrooms at Sunrise">
            </div>
        </div>

        <div class="sr-fac-thumbs" id="srFacThumbs">
            <button type="button" class="sr-fac-thumb is-active" data-fac-idx="0">
                <img src="<?php echo $img_base; ?>about-classroom.jpg" alt="Smart Classrooms">
                <div><strong>Smart Class</strong><span>Digital learning</span></div>
            </button>
            <button type="button" class="sr-fac-thumb" data-fac-idx="1">
                <img src="<?php echo $opt_base; ?>science-lab.webp" alt="Science Labs">
                <div><strong>Science Labs</strong><span>Phy &bull; Chem &bull; Bio</span></div>
            </button>
            <button type="button" class="sr-fac-thumb" data-fac-idx="2">
                <img src="<?php echo $opt_base; ?>coding-robotics.webp" alt="STEM & Robotics">
                <div><strong>STEM &amp; Robotics</strong><span>Future skills</span></div>
            </button>
            <button type="button" class="sr-fac-thumb" data-fac-idx="3">
                <img src="<?php echo $opt_base; ?>sports-athletics.webp" alt="Sports Ground">
                <div><strong>Sports Complex</strong><span>State host campus</span></div>
            </button>
            <button type="button" class="sr-fac-thumb" data-fac-idx="4">
                <img src="<?php echo $opt_base; ?>music-arts.webp" alt="Music & Arts">
                <div><strong>Music &amp; Arts</strong><span>Creative studio</span></div>
            </button>
        </div>

        <div class="sr-tour-bar sr-reveal">
            <div>
                <h3>Visit our campus &amp; experience the Sunrise difference</h3>
                <p>Sikar&ndash;Salasar Road, Nechhwa &bull; Mon&ndash;Sat: 8:00 AM &ndash; 2:30 PM</p>
            </div>
            <div class="sr-btn-group">
                <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn" style="background:#ffffff;color:#0b1a5c !important;">Apply Online 2027&ndash;28 &rarr;</a>
                <a href="<?php echo site_url('page/contact'); ?>" class="sr-btn sr-btn-outline-light">Schedule a Visit</a>
            </div>
        </div>
    </div>
</section>

<!-- HISTORIC CLAT 2027 RESULTS HALL OF FAME (Auto-Scrolling Left → Right) -->
<section class="sr-section sr-section-alt" id="clat-2027">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal">
            <div class="sr-kicker"><i class="fa fa-trophy"></i> Historic Achievement</div>
            <h2>CLAT 2027 &mdash; All India &amp; State Ranks</h2>
            <p>Achieved alongside Class XII with just <strong>6 months</strong> of dedicated preparation at Sunrise Education Group, Nechhwa.</p>
        </div>

        <div class="sr-clat-stats sr-reveal">
            <div class="sr-clat-stat"><strong>7</strong><span>CLAT 2027 Selections</span></div>
            <div class="sr-clat-stat"><strong>108/120</strong><span>Top Score (Kavita)</span></div>
            <div class="sr-clat-stat"><strong>AIR 799</strong><span>Best All India Rank</span></div>
            <div class="sr-clat-stat"><strong>6 Mos</strong><span>Prep With Class XII</span></div>
        </div>

        <div class="sr-clat-toolbar sr-reveal">
            <span class="sr-clat-hint"><i class="fa fa-hand-pointer-o"></i> Hover to pause &bull; Click any poster to zoom</span>
            <button type="button" class="sr-clat-toggle" id="srClatToggle" aria-pressed="false">
                <i class="fa fa-pause"></i> <span>Pause</span>
            </button>
        </div>
    </div>

    <?php
    $clat_achievers = array(
        array('img' => 'clat-kavita.jpg',   'name' => 'Kavita Doot',    'sub' => '108/120 • AIR 799 • Kushalpura', 'badge' => 'OBC 103'),
        array('img' => 'clat-karishma.jpg', 'name' => 'Karishma Mew',   'sub' => '99.25/120 • Raj. Cat 35 • Ganeri', 'badge' => 'AIR SC 289'),
        array('img' => 'clat-mahi.jpg',     'name' => 'Mahi Soni',      'sub' => '76/120 • Salsar, Churu',          'badge' => 'Raj OBC 1105'),
        array('img' => 'clat-usha.jpg',     'name' => 'Usha',           'sub' => 'Kirdoli Choti, Sikar',            'badge' => 'AIR OBC 3500'),
        array('img' => 'clat-armeen.jpg',   'name' => 'Armeen Bano',    'sub' => '69.25/120 • Nechhwa, Sikar',      'badge' => 'Raj Gen 3653'),
        array('img' => 'clat-madhavi.jpg',  'name' => 'Madhavi Sharma', 'sub' => '65.50/120 • Nechhwa, Sikar',      'badge' => 'Raj EWS 3924'),
    );
    ?>
    <div class="sr-clat-marquee" id="srClatMarquee">
        <div class="sr-clat-track">
            <?php for ($sr_loop = 0; $sr_loop < 2; $sr_loop++): ?>
                <?php foreach ($clat_achievers as $a):
                    $pUrl = $real_base . $a['img'];
                    ?>
                    <a href="<?php echo $pUrl; ?>" class="sr-poster-card sr-clat-card" data-sr-lightbox="<?php echo $pUrl; ?>" data-sr-caption="<?php echo htmlspecialchars($a['name'] . ' — CLAT 2027 (' . $a['badge'] . ')', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $sr_loop === 1 ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
                        <span class="sr-clat-zoom"><i class="fa fa-expand"></i> View</span>
                        <img src="<?php echo $opt_base . str_replace('.jpg', '.webp', $a['img']); ?>" alt="<?php echo htmlspecialchars($a['name'] . ' CLAT 2027 Result', ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                        <div class="sr-poster-meta">
                            <div>
                                <strong><?php echo htmlspecialchars($a['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                <span><?php echo htmlspecialchars($a['sub'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <span class="sr-rank-pill"><?php echo htmlspecialchars($a['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>

    <div class="sr-container">
        <div class="sr-clat-honor sr-reveal">
            <i class="fa fa-star"></i>
            <span><strong>Also proud of Ojasvi</strong> &mdash; 99/120 &bull; All India Rank 9517 &bull; Rajasthan Category Rank 239</span>
        </div>
    </div>
</section>

<!-- STATE TOPPERS, INNOVATION & ALUMNI PRIDE (Editorial Magazine Layout) -->
<section class="sr-section" id="achievements">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal">
            <div class="sr-kicker"><i class="fa fa-star"></i> Excellence Beyond Exams</div>
            <h2>State Toppers, Innovators &amp; Alumni Pride</h2>
            <p>From defence officers and state-level toppers to young innovators winning district and block honours.</p>
        </div>

        <!-- Row 1: Two Flagship Editorial Spotlight Cards -->
        <div class="sr-ach-hero-row">
            <a href="<?php echo $real_base; ?>award-shweta-rank1.jpg" class="sr-ach-feature sr-reveal-left" data-sr-lightbox="<?php echo $real_base; ?>award-shweta-rank1.jpg" data-sr-caption="Shweta (Class XI) — All Rajasthan 1st Rank, Sarvodaya Vichar Exam 2026">
                <div class="sr-ach-feature-img">
                    <img src="<?php echo $opt_base; ?>award-shweta-rank1.webp" alt="Shweta Class XI All Rajasthan First Rank" loading="lazy">
                </div>
                <div class="sr-ach-feature-body">
                    <span class="sr-ach-kicker"><i class="fa fa-trophy"></i> All Rajasthan Rank 1</span>
                    <h3>Shweta (Class XI)</h3>
                    <p>Topped Rajasthan in the RBSE Mahatma Gandhi Sarvodaya Vichar Exam 2026. District honours: <strong>Meenal (VIII) &mdash; 1st</strong> &amp; <strong>Navya Godara (VII) &mdash; 3rd</strong>.</p>
                    <span class="sr-ach-cta">View Certificate <i class="fa fa-arrow-right"></i></span>
                </div>
            </a>

            <a href="<?php echo $real_base; ?>alumni-omprakash-icg.jpg" class="sr-ach-feature is-crimson sr-reveal-right" data-sr-lightbox="<?php echo $real_base; ?>alumni-omprakash-icg.jpg" data-sr-caption="Omprakash Thalor — Assistant Commandant, Indian Coast Guard (2020 Batch Alumnus)">
                <div class="sr-ach-feature-img">
                    <img src="<?php echo $opt_base; ?>alumni-omprakash-icg.webp" alt="Omprakash Thalor Indian Coast Guard Assistant Commandant" loading="lazy">
                </div>
                <div class="sr-ach-feature-body">
                    <span class="sr-ach-kicker"><i class="fa fa-shield"></i> Alumni Pride &bull; 2020 Batch</span>
                    <h3>Omprakash Thalor</h3>
                    <p>Selected as <strong>Assistant Commandant, Indian Coast Guard (ICG)</strong> — inspiring every Sunrise student to serve the nation with honour.</p>
                    <span class="sr-ach-cta">View Full Poster <i class="fa fa-arrow-right"></i></span>
                </div>
            </a>
        </div>

        <!-- Row 2: Wide Innovation Feature Band (Team VOLTGUARD + Press Clipping) -->
        <div class="sr-innov-band sr-reveal">
            <div>
                <span class="sr-press-tag" style="background:rgba(217,119,6,0.12);color:#b45309;"><i class="fa fa-bolt"></i> State-Level Innovation &bull; 2nd Consecutive Year</span>
                <h3 style="font-size:1.65rem;font-weight:800;color:#0b1a5c;margin:0 0 10px;">Team VOLTGUARD &mdash; &#8377;25,000 Ideathon Prize</h3>
                <p style="color:#50607e;font-size:14.5px;line-height:1.6;margin:0;">
                    Secured <strong>1st at Nechhwa Block</strong> (out of 30 teams) and <strong>3rd at Sikar District</strong>, qualifying for the State-level Ideathon with a live-wire safety innovation protecting electrical linemen.
                </p>
                <div class="sr-innov-roster">
                    <span><i class="fa fa-user"></i> Pritam Singh</span>
                    <span><i class="fa fa-user"></i> Kartik Dhaka</span>
                    <span><i class="fa fa-user"></i> Yuvraj</span>
                </div>
                <div class="sr-btn-group">
                    <a href="<?php echo $real_base; ?>award-voltguard-cheque.jpg" class="sr-btn sr-btn-navy sr-btn-sm" data-sr-lightbox="<?php echo $real_base; ?>award-voltguard-cheque.jpg" data-sr-caption="Team VOLTGUARD receiving ₹25,000 District Prize Cheque">Prize Ceremony</a>
                    <a href="<?php echo $real_base; ?>news-startup-quest.jpg" class="sr-btn sr-btn-outline-navy sr-btn-sm" data-sr-lightbox="<?php echo $real_base; ?>news-startup-quest.jpg" data-sr-caption="Startup Quest Press Coverage — 1st Position Nechhwa Block">Press Clipping</a>
                </div>
            </div>
            <div class="sr-innov-photos">
                <a href="<?php echo $real_base; ?>award-voltguard-cheque.jpg" class="sr-innov-photo" data-sr-lightbox="<?php echo $real_base; ?>award-voltguard-cheque.jpg" data-sr-caption="₹25,000 District Prize Cheque — Team VOLTGUARD">
                    <img src="<?php echo $opt_base; ?>award-voltguard-cheque.webp" alt="Team VOLTGUARD receiving ₹25,000 award" loading="lazy" style="object-position:center;">
                </a>
                <a href="<?php echo $real_base; ?>news-startup-quest.jpg" class="sr-innov-photo" data-sr-lightbox="<?php echo $real_base; ?>news-startup-quest.jpg" data-sr-caption="Bhaskar News — Startup Quest Victory">
                    <img src="<?php echo $opt_base; ?>news-startup-quest.webp" alt="Newspaper coverage of Startup Quest victory" loading="lazy">
                </a>
            </div>
        </div>

        <!-- Row 3: Compact Horizontal Honour Cards -->
        <div class="sr-ach-duo sr-reveal">
            <a href="<?php echo $real_base; ?>award-sewa-girls.jpg" class="sr-ach-mini" data-sr-lightbox="<?php echo $real_base; ?>award-sewa-girls.jpg" data-sr-caption="Sakshi & Lakshita — 1st Position, Sewa First Innovation Challenge 2026 (DOIT&C Rajasthan)">
                <img src="<?php echo $opt_base; ?>award-sewa-girls.webp" alt="Sakshi and Lakshita DOIT&C Rajasthan Block 1st" loading="lazy">
                <div>
                    <span class="sr-ach-mini-tag">DOIT&amp;C Block 1st</span>
                    <strong>Sakshi &amp; Lakshita</strong>
                    <p>First Position at Block Level in the Sewa First Innovation Challenge 2026 (DOIT&amp;C, Rajasthan).</p>
                </div>
            </a>
            <a href="<?php echo $real_base; ?>award-sewa-boys.jpg" class="sr-ach-mini" data-sr-lightbox="<?php echo $real_base; ?>award-sewa-boys.jpg" data-sr-caption="Team VOLTGUARD — Sewa First Innovation Challenge 2026 (Block 1st)">
                <img src="<?php echo $opt_base; ?>award-sewa-boys.webp" alt="Team VOLTGUARD Sewa First Innovation Challenge 2026" loading="lazy">
                <div>
                    <span class="sr-ach-mini-tag is-navy">State Qualifier</span>
                    <strong>Pritam, Kartik &amp; Yuvraj</strong>
                    <p>Double block champions leading Sunrise to the State-level innovation round for the 2nd year running.</p>
                </div>
            </a>
        </div>

        <!-- Inter-School English Extempore Speech Competition -->
        <div class="sr-news-feature sr-reveal" style="margin-top:40px;">
            <a href="<?php echo $real_base; ?>extempore-group.jpg" class="sr-news-clip" data-sr-lightbox="<?php echo $real_base; ?>extempore-group.jpg" data-sr-caption="Inter-School English Extempore Speech Competition — Sunrise Achievers & Faculty">
                <img src="<?php echo $opt_base; ?>extempore-group.webp" alt="Inter-School English Extempore winners with Sunrise faculty" loading="lazy">
            </a>
            <div>
                <span class="sr-press-tag" style="background:rgba(11,26,92,0.1);color:#0b1a5c;"><i class="fa fa-microphone"></i> Communication &amp; Leadership</span>
                <h3 style="font-size:24px;font-weight:800;margin:0 0 10px;color:#0b1a5c;">Inter-School English Extempore Speech Competition</h3>
                <p style="color:#50607e;margin-bottom:14px;">
                    Celebrating confident expression, strong English communication, and stage leadership across both inter-school merit and campus-level rankings.
                </p>
                <ul class="sr-checklist" style="grid-template-columns:1fr;margin:0 0 18px;">
                    <li><i class="fa fa-trophy" style="color:#d97706;"></i> <strong>Inter-School Merit:</strong> Samira Khan (XI-B Foundation) &amp; Sonu Choudhary (IX-B Foundation)</li>
                    <li><i class="fa fa-star" style="color:#d61f1f;"></i> <strong>School Toppers:</strong> Neha Kanwar (XI-B), Harshana (IX-B) &amp; Aayushi (VIII-D)</li>
                </ul>
                <div style="display:flex;flex-wrap:wrap;gap:10px;">
                    <a href="<?php echo $real_base; ?>extempore-samira.jpg" class="sr-btn sr-btn-navy sr-btn-sm" data-sr-lightbox="<?php echo $real_base; ?>extempore-samira.jpg" data-sr-caption="Samira Khan (Class XI-B Foundation) — Inter-School Merit">Samira Khan</a>
                    <a href="<?php echo $real_base; ?>extempore-sonu.jpg" class="sr-btn sr-btn-outline-navy sr-btn-sm" data-sr-lightbox="<?php echo $real_base; ?>extempore-sonu.jpg" data-sr-caption="Sonu Choudhary (Class IX-B Foundation) — Inter-School Merit">Sonu Choudhary</a>
                    <a href="<?php echo site_url('page/gallery'); ?>" class="sr-btn sr-btn-outline-navy sr-btn-sm">All Photos</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- THE SUNRISE ADVANTAGE -->
<section class="sr-section sr-section-alt">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal">
            <div class="sr-kicker"><i class="fa fa-star"></i> Why Families Choose Us</div>
            <h2>The Sunrise Advantage</h2>
            <p>Built on high academic standards, campus safety, and genuine care for every child&rsquo;s individuality.</p>
        </div>
        <div class="sr-grid-3">
            <article class="sr-card sr-reveal" data-sr-delay="1">
                <div class="sr-card-icon"><i class="fa fa-building-o"></i></div>
                <h3>Modern Infrastructure</h3>
                <p>Spacious ventilated classrooms, digital smart boards, well-equipped Physics, Chemistry, Biology &amp; Computer labs, and a curated school library built for focused learning.</p>
            </article>
            <article class="sr-card sr-reveal" data-sr-delay="2">
                <div class="sr-card-icon"><i class="fa fa-shield"></i></div>
                <h3>Uncompromised Safety</h3>
                <p>Secure walled campus under CCTV surveillance, trained support staff, GPS-tracked transport routes with attendants, and structured visitor verification protocols.</p>
            </article>
            <article class="sr-card sr-reveal" data-sr-delay="3">
                <div class="sr-card-icon"><i class="fa fa-user-plus"></i></div>
                <h3>Individual Attention</h3>
                <p>Optimal teacher-student ratios ensure every child is heard, mentored, and supported with remedial guidance and enrichment tailored to their learning pace.</p>
            </article>
        </div>
    </div>
</section>

<!-- BEYOND THE CLASSROOM -->
<section class="sr-section">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal">
            <div class="sr-kicker"><i class="fa fa-sun-o"></i> Holistic Growth</div>
            <h2>Beyond the Classroom</h2>
            <p>Encouraging creativity, teamwork, physical fitness, and digital fluency alongside academics.</p>
        </div>
        <div class="sr-grid-4">
            <a href="<?php echo site_url('page/facilities'); ?>" class="sr-photo-card sr-reveal" data-sr-delay="1">
                <span class="sr-photo-badge">Outdoor &amp; Track</span>
                <img src="<?php echo $opt_base; ?>sports-athletics.webp" alt="Sports and athletics at Sunrise School" loading="lazy">
                <div class="sr-photo-overlay">
                    <h3>Sports &amp; Athletics</h3>
                    <p>Football, cricket, track events, and daily fitness training for teamwork and resilience.</p>
                </div>
            </a>
            <a href="<?php echo site_url('page/facilities'); ?>" class="sr-photo-card sr-reveal" data-sr-delay="2">
                <span class="sr-photo-badge">Physics &bull; Chem &bull; Bio</span>
                <img src="<?php echo $opt_base; ?>science-lab.webp" alt="Science and practical laboratories" loading="lazy">
                <div class="sr-photo-overlay">
                    <h3>Science &amp; Innovation</h3>
                    <p>Hands-on experiments in Physics, Chemistry, and Biology labs that spark curiosity.</p>
                </div>
            </a>
            <a href="<?php echo site_url('page/facilities'); ?>" class="sr-photo-card sr-reveal" data-sr-delay="3">
                <span class="sr-photo-badge">Creative Studio</span>
                <img src="<?php echo $opt_base; ?>music-arts.webp" alt="Music, dance, and fine arts studio" loading="lazy">
                <div class="sr-photo-overlay">
                    <h3>Music &amp; Fine Arts</h3>
                    <p>Dedicated space for painting, classical and contemporary music, and cultural expression.</p>
                </div>
            </a>
            <a href="<?php echo site_url('page/facilities'); ?>" class="sr-photo-card sr-reveal" data-sr-delay="4">
                <span class="sr-photo-badge">STEM Lab</span>
                <img src="<?php echo $opt_base; ?>coding-robotics.webp" alt="Coding, computer science, and robotics lab" loading="lazy">
                <div class="sr-photo-overlay">
                    <h3>Coding &amp; Robotics</h3>
                    <p>Modern computer lab introducing logical thinking, programming, and STEM robotics.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- IN THE NEWS: 6TH STATE-LEVEL PARA VOLLEYBALL CHAMPIONSHIP 2027 -->
<section class="sr-section sr-section-alt" id="in-the-news">
    <div class="sr-container">
        <div class="sr-news-feature sr-reveal">
            <a href="<?php echo $real_base; ?>news-para-volleyball.jpg" class="sr-news-clip" data-sr-lightbox="<?php echo $real_base; ?>news-para-volleyball.jpg" data-sr-caption="6th State-Level Para Volleyball Championship 2027 Press Coverage">
                <img src="<?php echo $opt_base; ?>news-para-volleyball.webp" alt="Newspaper coverage of 6th State-Level Para Volleyball Championship 2027 at Sunrise Education Group Nechhwa" loading="lazy">
            </a>
            <div>
                <span class="sr-press-tag"><i class="fa fa-newspaper-o"></i> Featured in the News</span>
                <h2 class="sr-h2" style="margin-bottom:12px;">6th State-Level Para Volleyball Championship 2027</h2>
                <p style="color:#50607e;margin-bottom:16px;">
                    Sunrise Education Group, Nechhwa proudly hosts the <strong>6th State-Level Para Volleyball Championship (Men &amp; Women)</strong> on <strong>16&ndash;17 January 2027</strong>, welcoming specially abled athletes from across Rajasthan to showcase courage, sportsmanship, and excellence.
                </p>
                <ul class="sr-checklist" style="grid-template-columns:1fr;margin:0 0 22px;">
                    <li><i class="fa fa-check-circle"></i> <strong>Venue:</strong> Sunrise Education Hub, Nechhwa, Sikar</li>
                    <li><i class="fa fa-check-circle"></i> <strong>Schedule:</strong> Arrival 15 Jan &bull; Opening 16 Jan &bull; Finals 17 Jan 2027</li>
                    <li><i class="fa fa-check-circle"></i> <strong>Organizer:</strong> Para Sitting Volley Specially Abled Society, Rajasthan</li>
                </ul>
                <div class="sr-btn-group">
                    <a href="<?php echo $real_base; ?>news-para-volleyball.jpg" class="sr-btn sr-btn-navy sr-btn-sm" data-sr-lightbox="<?php echo $real_base; ?>news-para-volleyball.jpg" data-sr-caption="Full Newspaper Article">
                        <i class="fa fa-search-plus"></i> Read Full Clipping
                    </a>
                    <a href="<?php echo site_url('page/gallery'); ?>" class="sr-btn sr-btn-outline-navy sr-btn-sm">
                        View All Moments
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NOTICES & QUICK LINKS -->
<section class="sr-section">
    <div class="sr-container">
        <div class="sr-notice-grid">
            <div class="sr-panel sr-reveal-left">
                <div class="sr-panel-head">
                    <h3><i class="fa fa-bullhorn" style="color:#d61f1f;"></i> Latest Notices &amp; Updates</h3>
                    <a href="<?php echo site_url('annual_calendar'); ?>" style="font-weight:600;font-size:13.5px;color:#0b1a5c;text-decoration:none;">Calendar &rarr;</a>
                </div>
                <?php if (!empty($banner_notices)) {
                    foreach (array_slice($banner_notices, 0, 4) as $notice) { ?>
                        <a class="sr-notice-item" href="<?php echo site_url('read/' . $notice['slug']); ?>">
                            <div class="sr-date-box">
                                <strong><?php echo date('d', strtotime($notice['date'])); ?></strong>
                                <span><?php echo date('M', strtotime($notice['date'])); ?></span>
                            </div>
                            <div>
                                <h4><?php echo htmlspecialchars($notice['title'], ENT_QUOTES, 'UTF-8'); ?></h4>
                                <p>Published on <?php echo date('d F Y', strtotime($notice['date'])); ?> &bull; Read circular</p>
                            </div>
                        </a>
                    <?php }
                } else { ?>
                    <a class="sr-notice-item" href="<?php echo site_url('online_admission'); ?>">
                        <div class="sr-date-box"><strong>15</strong><span>MAR</span></div>
                        <div>
                            <h4>Admissions Open for Session 2027&ndash;28</h4>
                            <p>Online registration and campus visits are open for all classes.</p>
                        </div>
                    </a>
                <?php } ?>
            </div>

            <div class="sr-panel sr-reveal-right">
                <div class="sr-panel-head">
                    <h3><i class="fa fa-link" style="color:#0b1a5c;"></i> Quick Links</h3>
                </div>
                <ul class="sr-quick-list">
                    <li><a href="<?php echo site_url('cbse_disclosure'); ?>"><span><i class="fa fa-file-text-o"></i> Mandatory Public Disclosure</span> <i class="fa fa-chevron-right"></i></a></li>
                    <li><a href="<?php echo site_url('online_admission'); ?>"><span><i class="fa fa-pencil-square-o"></i> Online Admission Form</span> <i class="fa fa-chevron-right"></i></a></li>
                    <li><a href="<?php echo site_url('page/fee-structure'); ?>"><span><i class="fa fa-inr"></i> Fee Structure 2027&ndash;28</span> <i class="fa fa-chevron-right"></i></a></li>
                    <li><a href="<?php echo site_url('annual_calendar'); ?>"><span><i class="fa fa-calendar"></i> Academic Calendar</span> <i class="fa fa-chevron-right"></i></a></li>
                    <li><a href="<?php echo site_url('page/transport'); ?>"><span><i class="fa fa-bus"></i> Transport Routes &amp; Safety</span> <i class="fa fa-chevron-right"></i></a></li>
                    <li><a href="<?php echo site_url('examresult'); ?>"><span><i class="fa fa-certificate"></i> Exam Results Portal</span> <i class="fa fa-chevron-right"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CAMPUS GALLERY PREVIEW (Real School Event Photos) -->
<section class="sr-section sr-section-alt">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal">
            <div class="sr-kicker"><i class="fa fa-camera"></i> Real Campus Moments</div>
            <h2>A Glimpse of Sunrise</h2>
            <p>National Mathematics Day celebrations, student felicitation ceremonies, and everyday learning at Nechhwa.</p>
        </div>
        <div class="sr-grid-3">
            <a href="<?php echo $real_base; ?>event-maths-1.jpg" class="sr-gallery-item sr-reveal-scale" data-sr-delay="1" data-sr-lightbox="<?php echo $real_base; ?>event-maths-1.jpg" data-sr-caption="National Mathematics Day Performance">
                <img src="<?php echo $opt_base; ?>event-maths-1.webp" alt="Students performing on National Mathematics Day" loading="lazy">
                <span class="sr-gallery-cap">National Mathematics Day</span>
            </a>
            <a href="<?php echo $real_base; ?>event-maths-3.jpg" class="sr-gallery-item sr-reveal-scale" data-sr-delay="2" data-sr-lightbox="<?php echo $real_base; ?>event-maths-3.jpg" data-sr-caption="Maths Day Poster Presentation">
                <img src="<?php echo $opt_base; ?>event-maths-3.webp" alt="Students presenting maths quotes" loading="lazy">
                <span class="sr-gallery-cap">Creative Learning &amp; Posters</span>
            </a>
            <a href="<?php echo $real_base; ?>event-felicitation.jpg" class="sr-gallery-item sr-reveal-scale" data-sr-delay="3" data-sr-lightbox="<?php echo $real_base; ?>event-felicitation.jpg" data-sr-caption="Student Felicitation Ceremony">
                <img src="<?php echo $opt_base; ?>event-felicitation.webp" alt="Student felicitation ceremony with parents and dignitaries" loading="lazy">
                <span class="sr-gallery-cap">Achievers Felicitation Ceremony</span>
            </a>
        </div>
        <div style="text-align:center;margin-top:32px;" class="sr-reveal">
            <a href="<?php echo site_url('page/gallery'); ?>" class="sr-btn sr-btn-outline-navy">
                View Full Photo Gallery <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- PARENT TESTIMONIALS -->
<section class="sr-section sr-quotes-band">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal">
            <div class="sr-kicker"><i class="fa fa-comments-o"></i> Parent Voices</div>
            <h2>Trusted by Families Across Nechhwa &amp; Sikar</h2>
            <p>Hear what parents appreciate most about their children&rsquo;s journey at Sunrise.</p>
        </div>
        <div class="sr-grid-3">
            <article class="sr-quote-v2 sr-reveal" data-sr-delay="1">
                <span class="sr-quote-mark" aria-hidden="true">&ldquo;</span>
                <div class="sr-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>&ldquo;The discipline, personal attention, and regular updates from teachers give us complete peace of mind. Our child has grown remarkably confident in both studies and spoken English.&rdquo;</p>
                <div class="sr-author">
                    <span class="sr-avatar">RS</span>
                    <div><strong>R. Shekhawat</strong><span>Parent, Class VIII</span></div>
                </div>
            </article>
            <article class="sr-quote-v2 sr-reveal" data-sr-delay="2">
                <span class="sr-quote-mark" aria-hidden="true">&ldquo;</span>
                <div class="sr-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>&ldquo;Excellent balance of CBSE academics, labs, and co-curricular activities. The school transport is punctual and safe, and teachers are genuinely approachable.&rdquo;</p>
                <div class="sr-author">
                    <span class="sr-avatar">SA</span>
                    <div><strong>S. Agarwal</strong><span>Parent, Class V</span></div>
                </div>
            </article>
            <article class="sr-quote-v2 sr-reveal" data-sr-delay="3">
                <span class="sr-quote-mark" aria-hidden="true">&ldquo;</span>
                <div class="sr-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                <p>&ldquo;One of the best environments in Nechhwa for foundational growth. My daughter loves participating in science exhibitions, sports, and art sessions every term.&rdquo;</p>
                <div class="sr-author">
                    <span class="sr-avatar">KS</span>
                    <div><strong>K. Sharma</strong><span>Parent, Class X</span></div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- ADMISSION PROCESS (Connected Stepper Timeline) -->
<section class="sr-section sr-section-alt">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal" style="margin-bottom:58px;">
            <div class="sr-kicker"><i class="fa fa-list-ol"></i> Easy Onboarding</div>
            <h2>Simple 4-Step Admission Process</h2>
            <p>Start your child&rsquo;s academic journey at Sunrise in a few straightforward steps.</p>
        </div>
        <div class="sr-stepper">
            <div class="sr-step-v2 sr-reveal" data-sr-delay="1">
                <div class="sr-step-node">1</div>
                <h3>Enquiry</h3>
                <p>Submit an online enquiry, call our admission desk, or visit the campus for guidance.</p>
            </div>
            <div class="sr-step-v2 sr-reveal" data-sr-delay="2">
                <div class="sr-step-node">2</div>
                <h3>Registration</h3>
                <p>Complete the online admission form with basic student and parent details.</p>
            </div>
            <div class="sr-step-v2 sr-reveal" data-sr-delay="3">
                <div class="sr-step-node">3</div>
                <h3>Interaction</h3>
                <p>Attend a friendly student interaction or campus tour with our academic counselor.</p>
            </div>
            <div class="sr-step-v2 sr-reveal" data-sr-delay="4">
                <div class="sr-step-node">4</div>
                <h3>Enrollment</h3>
                <p>Verify documents, complete fee formalities, and receive your welcome kit.</p>
            </div>
        </div>
        <div style="text-align:center;margin-top:34px;" class="sr-reveal">
            <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn sr-btn-crimson">
                Start Online Admission 2027&ndash;28 <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- FREQUENTLY ASKED QUESTIONS -->
<section class="sr-section" id="faq">
    <div class="sr-container">
        <div class="sr-faq">
            <div class="sr-faq-intro">
                <h2 class="sr-h2">Questions parents ask us</h2>
                <p class="sr-prose">Can&rsquo;t find your answer? Our office will help you on the phone or on WhatsApp.</p>
                <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" class="sr-btn sr-btn-navy">Call the school</a>
            </div>
            <div class="sr-faq-list">
                <?php foreach ($sr_faqs as $i => $f) { ?>
                    <details<?php echo $i === 0 ? ' open' : ''; ?>>
                        <summary><h3><?php echo htmlspecialchars($f['q'], ENT_QUOTES, 'UTF-8'); ?></h3></summary>
                        <p><?php echo htmlspecialchars($f['a'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <a href="<?php echo $f['link'][0][0] === '#' ? $f['link'][0] : site_url($f['link'][0]); ?>"><?php echo htmlspecialchars($f['link'][1], ENT_QUOTES, 'UTF-8'); ?></a>
                    </details>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<?php
$sr_home_ld = array(
    '@context' => 'https://schema.org',
    '@graph'   => array(
        array(
            '@type'      => 'FAQPage',
            '@id'        => base_url() . '#faq',
            'mainEntity' => array_map(function ($f) {
                return array(
                    '@type'          => 'Question',
                    'name'           => $f['q'],
                    'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f['a']),
                );
            }, $sr_faqs),
        ),
        array(
            '@type'               => 'SportsEvent',
            'name'                => '6th State-Level Para Volleyball Championship 2027 (Men & Women)',
            'startDate'           => '2027-01-16',
            'endDate'             => '2027-01-17',
            'eventStatus'         => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'description'         => 'State-level para volleyball championship for specially abled athletes from across Rajasthan, hosted by Sunrise Education Group, Nechhwa.',
            'image'               => $real_base . 'news-para-volleyball.jpg',
            'location'            => array(
                '@type'   => 'Place',
                'name'    => 'Sunrise Education Hub, Nechhwa',
                'address' => array(
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => 'Sikar-Salasar Road',
                    'addressLocality' => 'Nechhwa',
                    'addressRegion'   => 'Rajasthan',
                    'postalCode'      => '332026',
                    'addressCountry'  => 'IN',
                ),
            ),
            'organizer'           => array(
                '@type' => 'Organization',
                'name'  => 'Para Sitting Volley Specially Abled Society, Rajasthan',
            ),
        ),
    ),
);
?>
<script type="application/ld+json"><?php echo json_encode($sr_home_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?></script>

<!-- BOTTOM CTA BAND -->
<section class="sr-cta-v2 sr-reveal">
    <div class="sr-container">
        <img class="sr-cta-v2-crest" src="<?php echo $opt_base; ?>logo-160.png" alt="Sunrise School Crest" loading="lazy">
        <h2>Ready to Secure Your Child&rsquo;s Future?</h2>
        <p>Join the Sunrise family today and give your child the foundation of strong CBSE academics, discipline, and joyful learning in Nechhwa, Sikar.</p>
        <div class="sr-btn-group">
            <a href="<?php echo site_url('online_admission'); ?>" class="sr-btn sr-cta-gold">
                <i class="fa fa-pencil-square-o"></i> Start Online Admission 2027&ndash;28
            </a>
            <a href="tel:<?php echo htmlspecialchars($sr_phone_tel, ENT_QUOTES, 'UTF-8'); ?>" class="sr-btn sr-btn-outline-light">
                <i class="fa fa-phone"></i> Call <?php echo htmlspecialchars($sr_phone_clean, ENT_QUOTES, 'UTF-8'); ?>
            </a>
        </div>
    </div>
</section>
