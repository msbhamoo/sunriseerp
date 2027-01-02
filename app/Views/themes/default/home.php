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
        'q' => 'How can students apply for the Sunrise Scholarship and Admission Test (SSAT)?',
        'a' => 'Interested students can register online for SSAT to compete for merit-based fee concessions across eligible classes for the 2027-28 academic session.',
        'link' => array('scholarshipregister', 'Register for SSAT online'),
    ),
    array(
        'q' => 'Does Sunrise prepare students for CLAT, NEET, IIT-JEE and NDA?',
        'a' => 'Yes. Sunrise Education Group runs a Foundation programme for IIT-JEE, NEET, NDA and CLAT alongside Classes XI and XII. In CLAT 2027, Kavita Doot secured All India Rank 799 (OBC Rank 103) and Karishma Mew secured All India SC Rank 289 (Rajasthan Category Rank 35).',
        'link' => array('#clat-2027', 'See CLAT 2027 results'),
    ),
    array(
        'q' => 'Is school transport available from nearby villages?',
        'a' => 'Yes. GPS-enabled school buses with attendants serve Nechhwa and nearby villages in Sikar district. Call the school to confirm the stop and timing for your village.',
        'link' => array('page/transport', 'Check transport details'),
    ),
    array(
        'q' => 'Where is the school, and when is the office open?',
        'a' => 'The school is on Sikar-Salasar Road, Nechhwa, Sikar district, Rajasthan 332026. The office is open Monday to Saturday, 8:00 AM to 2:30 PM, and can be reached on 9828512821 or 9783200821.',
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
                    <img src="<?php echo $opt_base; ?>award-shweta-rank1.webp" alt="Shweta of Class XI, All Rajasthan First Rank in Sarvodaya Vichar Exam 2026 at Sunrise International Public School, Nechhwa" loading="eager">
                    <div class="sr-m-cap"><strong>Shweta (XI)</strong></div>
                </div>

                <div class="sr-c6-mid">
                    <div class="sr-c6-circle-row">
                        <div class="sr-c6-circle">
                            <img src="<?php echo $opt_base; ?>coding-robotics.webp" alt="Students in the STEM, coding, and robotics lab at Sunrise International Public School, Nechhwa" loading="eager">
                        </div>
                        <div class="sr-c6-crest-pill">
                            <img src="<?php echo $img_base; ?>sunrise-logo.png" alt="Sunrise International Public School, Nechhwa crest">
                            <div>
                                <strong>Sunrise, Nechhwa</strong>
                                <span>Continuous Learning</span>
                            </div>
                        </div>
                    </div>
                    <div class="sr-m-card sr-c6-wide-mini">
                        <span class="sr-m-chip sr-m-chip-gold">Maths Day</span>
                        <img src="<?php echo $opt_base; ?>event-maths-3.webp" alt="Sunrise students celebrating National Mathematics Day with poster presentations in Nechhwa" loading="eager">
                        <div class="sr-m-cap"><strong>National Mathematics Day</strong></div>
                    </div>
                </div>

                <div class="sr-m-card sr-c6-polaroid">
                    <img src="<?php echo $opt_base; ?>sports-athletics.webp" alt="Outdoor sports and athletics training at Sunrise International Public School, Nechhwa, Sikar" loading="eager">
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
                <img src="<?php echo $opt_base; ?>event-maths-1.webp" width="1000" height="750" alt="Sunrise students performing together on stage during National Mathematics Day in Nechhwa, Sikar" loading="lazy">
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
                    <h3 style="color:#ffffff;font-size:15.5px;font-weight:700;margin:0 0 4px;">Pre-Primary &amp; Primary</h3>
                    <p>Play-way, phonics, numeracy, and curiosity-led discovery for Nursery to Class V.</p>
                </div>
                <div class="sr-acad-feat">
                    <i class="fa fa-flask"></i>
                    <h3 style="color:#ffffff;font-size:15.5px;font-weight:700;margin:0 0 4px;">Middle &amp; Pre-Foundation</h3>
                    <p>Strong core academics for Classes VI&ndash;VIII with Olympiad &amp; analytical aptitude modules.</p>
                </div>
                <div class="sr-acad-feat">
                    <i class="fa fa-bullseye"></i>
                    <h3 style="color:#ffffff;font-size:15.5px;font-weight:700;margin:0 0 4px;">Secondary Wing (IX&ndash;X)</h3>
                    <p>Focused CBSE board preparation, regular assessments, and doubt-clearing mentorship.</p>
                </div>
                <div class="sr-acad-feat">
                    <i class="fa fa-university"></i>
                    <h3 style="color:#ffffff;font-size:15.5px;font-weight:700;margin:0 0 4px;">Senior Secondary (XI&ndash;XII)</h3>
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
                <button type="button" class="sr-perf-tab is-active" role="tab" aria-selected="true" aria-controls="srPerfStage" data-perf-idx="0">CLAT 2027</button>
                <button type="button" class="sr-perf-tab" role="tab" aria-selected="false" aria-controls="srPerfStage" data-perf-idx="1">CLAT SC 289</button>
                <button type="button" class="sr-perf-tab" role="tab" aria-selected="false" aria-controls="srPerfStage" data-perf-idx="2">Raj. Rank 1</button>
                <button type="button" class="sr-perf-tab" role="tab" aria-selected="false" aria-controls="srPerfStage" data-perf-idx="3">Innovation</button>
                <button type="button" class="sr-perf-tab" role="tab" aria-selected="false" aria-controls="srPerfStage" data-perf-idx="4">Alumni (ICG)</button>
            </div>
        </div>

        <div class="sr-perf-grid">
            <div class="sr-perf-stage" id="srPerfStage" role="tabpanel">
                <img id="srPerfImg" src="<?php echo $opt_base; ?>clat-kavita.webp" alt="Kavita Doot, CLAT 2027 AIR 799 and All India OBC Rank 103 from Sunrise Education Group, Nechhwa">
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
                    <a href="<?php echo site_url('page/facilities'); ?>" style="color:#facc15;font-weight:700;font-size:13.5px;text-decoration:none;">Explore Facilities &rarr;</a>
                </div>
            </div>
            <div class="sr-fac-media">
                <img id="srFacImg" src="<?php echo $img_base; ?>about-classroom.jpg" alt="Smart classrooms with digital learning boards at Sunrise International Public School, Nechhwa">
            </div>
        </div>

        <div class="sr-fac-thumbs" id="srFacThumbs" aria-label="Choose a campus facility">
            <button type="button" class="sr-fac-thumb is-active" data-fac-idx="0">
                <img src="<?php echo $img_base; ?>about-classroom.jpg" alt="Smart classrooms at Sunrise International Public School">
                <div><strong>Smart Class</strong><span>Digital learning</span></div>
            </button>
            <button type="button" class="sr-fac-thumb" data-fac-idx="1">
                <img src="<?php echo $opt_base; ?>science-lab.webp" alt="Physics, Chemistry, and Biology laboratories at Sunrise, Nechhwa">
                <div><strong>Science Labs</strong><span>Phy &bull; Chem &bull; Bio</span></div>
            </button>
            <button type="button" class="sr-fac-thumb" data-fac-idx="2">
                <img src="<?php echo $opt_base; ?>coding-robotics.webp" alt="STEM, coding, and robotics laboratory at Sunrise, Nechhwa">
                <div><strong>STEM &amp; Robotics</strong><span>Future skills</span></div>
            </button>
            <button type="button" class="sr-fac-thumb" data-fac-idx="3">
                <img src="<?php echo $opt_base; ?>sports-athletics.webp" alt="Outdoor sports complex at Sunrise International Public School, Nechhwa">
                <div><strong>Sports Complex</strong><span>State host campus</span></div>
            </button>
            <button type="button" class="sr-fac-thumb" data-fac-idx="4">
                <img src="<?php echo $opt_base; ?>music-arts.webp" alt="Music and fine arts studio at Sunrise International Public School, Nechhwa">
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
        array('img' => 'clat-mahi.jpg',     'name' => 'Mahi Soni',      'sub' => '76/120 • Salasar, Churu',         'badge' => 'Raj OBC 1105'),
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

<!-- YEAR-WISE RESULTS TIMELINE (2019–2027) -->
<style>
.sr-tl-wrap { position: relative; max-width: 980px; margin: 0 auto; padding: 8px 0 6px; }
.sr-tl-wrap::before { content: ""; position: absolute; top: 0; bottom: 0; left: 140px; width: 3px; background: linear-gradient(180deg, #0b1a5c 0%, #d61f1f 55%, #f59e0b 100%); border-radius: 3px; opacity: .22; }
.sr-tl-filters { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin: 0 0 34px; }
.sr-tl-btn { border: 1.5px solid #cbd5e1; background: #fff; color: #0b1a5c; font-weight: 700; font-size: 13px; padding: 7px 16px; border-radius: 999px; cursor: pointer; transition: all .2s ease; }
.sr-tl-btn:hover { border-color: #0b1a5c; background: #f8fafc; }
.sr-tl-btn.is-active { background: #0b1a5c; border-color: #0b1a5c; color: #fff; box-shadow: 0 6px 18px rgba(11,26,92,.18); }
.sr-tl-item { position: relative; display: grid; grid-template-columns: 120px 40px 1fr; align-items: start; margin-bottom: 24px; }
.sr-tl-item[hidden] { display: none !important; }
.sr-tl-year { text-align: right; padding-top: 14px; }
.sr-tl-year strong { display: block; font-size: 1.55rem; line-height: 1; font-weight: 900; color: #0b1a5c; }
.sr-tl-year span { display: inline-block; margin-top: 5px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; }
.sr-tl-dot-col { display: flex; justify-content: center; padding-top: 18px; }
.sr-tl-dot { width: 16px; height: 16px; border-radius: 50%; background: #fff; border: 4px solid #d61f1f; box-shadow: 0 0 0 5px rgba(214,31,31,.12); position: relative; z-index: 2; }
.sr-tl-item.is-gold .sr-tl-dot { border-color: #d97706; box-shadow: 0 0 0 5px rgba(217,119,6,.16); }
.sr-tl-item.is-navy .sr-tl-dot { border-color: #0b1a5c; box-shadow: 0 0 0 5px rgba(11,26,92,.14); }
.sr-tl-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px 22px; box-shadow: 0 8px 24px rgba(11,26,92,.06); transition: transform .2s ease, box-shadow .2s ease; }
.sr-tl-card:hover { transform: translateY(-2px); box-shadow: 0 14px 32px rgba(11,26,92,.10); }
.sr-tl-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 10px; }
.sr-tl-head h3 { margin: 0; font-size: 1.12rem; font-weight: 800; color: #0b1a5c; }
.sr-tl-badge { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 800; padding: 4px 10px; border-radius: 999px; background: rgba(11,26,92,.08); color: #0b1a5c; white-space: nowrap; }
.sr-tl-badge.is-crimson { background: rgba(214,31,31,.10); color: #b91c1c; }
.sr-tl-badge.is-gold { background: rgba(217,119,6,.14); color: #92400e; }
.sr-tl-list { margin: 0; padding: 0; list-style: none; display: grid; gap: 7px; }
.sr-tl-list li { display: flex; align-items: flex-start; gap: 8px; font-size: 14px; line-height: 1.5; color: #334155; }
.sr-tl-list li i { color: #d61f1f; margin-top: 4px; flex: 0 0 auto; font-size: 13px; }
.sr-tl-chips { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 12px; }
.sr-tl-chip { font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 8px; background: #f1f5f9; color: #0f172a; }
.sr-tl-chip strong { color: #0b1a5c; }
@media (max-width: 720px) {
    .sr-tl-wrap::before { left: 19px; }
    .sr-tl-item { grid-template-columns: 38px 1fr; }
    .sr-tl-year { grid-column: 2; text-align: left; padding: 0 0 6px; display: flex; align-items: baseline; gap: 10px; }
    .sr-tl-dot-col { grid-column: 1; grid-row: 1 / span 2; padding-top: 6px; }
    .sr-tl-card { grid-column: 2; padding: 16px; }
}
</style>

<section class="sr-section" id="results-timeline">
    <div class="sr-container">
        <div class="sr-section-head sr-reveal">
            <div class="sr-kicker"><i class="fa fa-history"></i> Proven Track Record &bull; 2019&ndash;2027</div>
            <h2>Year-Wise Results Timeline</h2>
            <p>Eight consecutive years of 100% board results, All India Ranks, defence selections, and state-level honours &mdash; verified from Sunrise&rsquo;s official school announcements.</p>
        </div>

        <div class="sr-tl-filters sr-reveal" id="srTlFilters" role="tablist" aria-label="Filter results by year">
            <button type="button" class="sr-tl-btn is-active" data-tl-filter="all">All Years</button>
            <button type="button" class="sr-tl-btn" data-tl-filter="2027">2027</button>
            <button type="button" class="sr-tl-btn" data-tl-filter="2026">2026</button>
            <button type="button" class="sr-tl-btn" data-tl-filter="2025">2025</button>
            <button type="button" class="sr-tl-btn" data-tl-filter="2024">2024</button>
            <button type="button" class="sr-tl-btn" data-tl-filter="2022">2022</button>
            <button type="button" class="sr-tl-btn" data-tl-filter="early">2019&ndash;2021</button>
        </div>

        <?php
        $sr_results_timeline = array(
            array(
                'year'   => '2027',
                'label'  => 'CLAT Foundation',
                'group'  => '2027',
                'tone'   => 'is-gold',
                'badge'  => '7 Selections',
                'bcls'   => 'is-gold',
                'title'  => 'CLAT 2027 — All India & Rajasthan Ranks',
                'points' => array(
                    'Achieved alongside Class XII with just 6 months of dedicated preparation at Sunrise Education Group.',
                    'Kavita Doot: 108/120 (AIR 799, OBC 103) • Karishma Mew: 99.25/120 (AIR SC 289, Raj. Cat 35).',
                    'Ojasvi: 99/120 (AIR 9517, Raj. Cat 239) • Mahi Soni: 76/120 (Raj. OBC 1105).',
                ),
                'chips'  => array('Usha (AIR OBC 3500)', 'Armeen Bano (69.25/120)', 'Madhavi Sharma (65.50/120)'),
            ),
            array(
                'year'   => '2026',
                'label'  => 'CBSE & National',
                'group'  => '2026',
                'tone'   => '',
                'badge'  => '100% Pass • 96.40%',
                'bcls'   => 'is-crimson',
                'title'  => 'CBSE Boards, IIT-JEE Main, Defence & State Rank 1',
                'points' => array(
                    'CBSE Class X: 100% pass result with a historic 96.40% school topper score.',
                    'CBSE Class XII (Science & Arts): Strong board performance with 3 students qualifying IIT-JEE Main alongside Class XII.',
                    'Defence & JNV Selections: 1 Rashtriya Military School, 3 Military Schools, 3 Balika Sainik Schools & 1 Jawahar Navodaya Vidyalaya.',
                    'RBSE Sarvodaya Vichar Exam 2026: Shweta (XI) All Rajasthan 1st Rank; Meenal (VIII) Sikar 1st; Navya Godara (VII) Sikar 3rd.',
                ),
                'chips'  => array('Team VOLTGUARD ₹25,000 Prize', '4 Alumni Govt. Jobs in 1 Month', 'Omprakash Thalor — ICG'),
            ),
            array(
                'year'   => '2025',
                'label'  => 'All India Ranks',
                'group'  => '2025',
                'tone'   => 'is-gold',
                'badge'  => 'AIR 12 & AIR 13',
                'bcls'   => 'is-gold',
                'title'  => 'CBSE Class XII All India Ranks & IMO Gold Medals',
                'points' => array(
                    'Ruchika Nehra (Class XII Science) scored 97.60% to achieve All India Rank 12.',
                    'Himanshu Bisht (Class XII Arts) scored 97.40% to achieve All India Rank 13.',
                    'SOF International Mathematics Olympiad (IMO) 2024–25: 9 Gold Medals of Distinction & 25 Gold Medals of Excellence.',
                ),
                'chips'  => array('97.60% Science Topper', '97.40% Arts Topper', '34 IMO Gold Medals'),
            ),
            array(
                'year'   => '2024',
                'label'  => '13 May 2024',
                'group'  => '2024',
                'tone'   => 'is-navy',
                'badge'  => '100% Result',
                'bcls'   => '',
                'title'  => 'CBSE Class X & XII (Science & Arts) — 100% Pass',
                'points' => array(
                    'Class X: Payal Sharma 1st with 95.80% • Neha Kumari 2nd with 93.80%.',
                    'Class XII: Maya Gurjar 1st with 94.00% • Aman Choudhary 2nd with 93.00%.',
                    'Grand felicitation ceremony held on campus to honour all toppers and their families.',
                ),
                'chips'  => array('100% Class X & XII', 'Top Score 95.80%'),
            ),
            array(
                'year'   => '2023',
                'label'  => 'CBSE Boards',
                'group'  => '2023',
                'tone'   => 'is-navy',
                'badge'  => 'Board Excellence',
                'bcls'   => '',
                'title'  => 'CBSE Class X & XII (Science & Arts) Board Results',
                'points' => array(
                    'Consistent board success across Class X and Class XII (Science & Arts), continuing the school’s tradition of disciplined preparation and parent-teacher partnership.',
                ),
                'chips'  => array('Class X CBSE', 'Class XII Sci & Arts'),
            ),
            array(
                'year'   => '2022',
                'label'  => '22 July 2022',
                'group'  => '2022',
                'tone'   => '',
                'badge'  => '96.80% Topper',
                'bcls'   => 'is-crimson',
                'title'  => 'CBSE Board Highs & AISSEE Sainik School Record',
                'points' => array(
                    'CBSE Class X: Shyam Sundar Khiriya topped with 96.80%.',
                    'CBSE Class XII: Science Topper 96.60% • Arts Topper 93.60%.',
                    'AISSEE 2022 (Sainik School Entrance): 13 out of 21 students qualified — setting a regional record.',
                ),
                'chips'  => array('13/21 AISSEE Qualified', 'XII Sci 96.60%', 'XII Arts 93.60%'),
            ),
            array(
                'year'   => '2021',
                'label'  => 'National Award',
                'group'  => 'early',
                'tone'   => 'is-gold',
                'badge'  => 'INSPIRE Award',
                'bcls'   => 'is-gold',
                'title'  => 'INSPIRE Award (Govt. of India) & Uninterrupted Learning',
                'points' => array(
                    '2 students selected for the INSPIRE Award 2021 by the Department of Science & Technology, Government of India (including Irfan Khan, Class XI).',
                    'Strong Class X CBSE results with uninterrupted online live classes throughout the session.',
                ),
                'chips'  => array('DST Govt. of India', '2 National Selections'),
            ),
            array(
                'year'   => '2020',
                'label'  => 'CBSE Board',
                'group'  => 'early',
                'tone'   => 'is-navy',
                'badge'  => '100% Pass',
                'bcls'   => '',
                'title'  => 'CBSE Class X — 100% Pass Result',
                'points' => array(
                    'Delivered a 100% pass result in the CBSE Class X board examination, reinforcing consistent year-on-year academic quality.',
                ),
                'chips'  => array('100% Result', 'Class X CBSE'),
            ),
            array(
                'year'   => '2019',
                'label'  => 'CBSE Merit',
                'group'  => 'early',
                'tone'   => 'is-crimson',
                'badge'  => 'Top 0.1% India',
                'bcls'   => 'is-crimson',
                'title'  => 'CBSE Top 0.1% Merit & Strong Class X Board Result',
                'points' => array(
                    'Ms. Rajneesh Kumari and Ms. Vandana awarded the CBSE Certificate of Merit for ranking in the top 0.1% nationally in Social Studies.',
                    'Class X Topper: Dilip Kumar Rewar with 94.00%.',
                    '5 students scored above 90%, 12 students above 85%, and 21 students above 75%.',
                ),
                'chips'  => array('5 Above 90%', '12 Above 85%', '21 Above 75%'),
            ),
        );
        ?>

        <div class="sr-tl-wrap" id="srTlList">
            <?php foreach ($sr_results_timeline as $row): ?>
                <article class="sr-tl-item sr-reveal <?php echo htmlspecialchars($row['tone'], ENT_QUOTES, 'UTF-8'); ?>" data-tl-group="<?php echo htmlspecialchars($row['group'], ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="sr-tl-year">
                        <strong><?php echo htmlspecialchars($row['year'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <span><?php echo htmlspecialchars($row['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <div class="sr-tl-dot-col"><span class="sr-tl-dot" aria-hidden="true"></span></div>
                    <div class="sr-tl-card">
                        <div class="sr-tl-head">
                            <h3><?php echo htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <span class="sr-tl-badge <?php echo htmlspecialchars($row['bcls'], ENT_QUOTES, 'UTF-8'); ?>"><i class="fa fa-trophy"></i> <?php echo htmlspecialchars($row['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <ul class="sr-tl-list">
                            <?php foreach ($row['points'] as $pt): ?>
                                <li><i class="fa fa-check-circle"></i> <span><?php echo htmlspecialchars($pt, ENT_QUOTES, 'UTF-8'); ?></span></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if (!empty($row['chips'])): ?>
                            <div class="sr-tl-chips">
                                <?php foreach ($row['chips'] as $ch): ?>
                                    <span class="sr-tl-chip"><?php echo htmlspecialchars($ch, ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:34px;" class="sr-reveal">
            <a href="<?php echo site_url('page/results-timeline'); ?>" class="sr-btn sr-btn-navy">
                <i class="fa fa-history"></i> View Full Results Timeline Page With Photos &rarr;
            </a>
        </div>
    </div>
</section>
<script>
(function () {
    var wrap = document.getElementById('srTlFilters');
    if (!wrap) return;
    var items = document.querySelectorAll('#srTlList .sr-tl-item');
    wrap.querySelectorAll('.sr-tl-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = btn.getAttribute('data-tl-filter');
            wrap.querySelectorAll('.sr-tl-btn').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            items.forEach(function (it) {
                var match = (filter === 'all') || (it.getAttribute('data-tl-group') === filter);
                it.hidden = !match;
            });
        });
    });
})();
</script>

<!-- THE SUNRISE ADVANTAGE (PROFESSIONAL GALAXY UI) -->
<style>
.sr-gx-section {
    position: relative;
    overflow: hidden;
    padding: 86px 0;
    background:
        radial-gradient(ellipse 60% 50% at 15% 18%, rgba(214, 31, 31, 0.20), transparent 62%),
        radial-gradient(ellipse 55% 48% at 85% 80%, rgba(245, 158, 11, 0.16), transparent 62%),
        radial-gradient(ellipse 70% 60% at 50% 50%, rgba(30, 58, 138, 0.35), transparent 72%),
        linear-gradient(150deg, #050b24 0%, #0b1a5c 52%, #07113b 100%);
    color: #fff;
}
.sr-gx-stars {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background-image:
        radial-gradient(1.5px 1.5px at 8% 16%, rgba(255,255,255,.7), transparent 60%),
        radial-gradient(1px 1px at 18% 74%, rgba(250,204,21,.65), transparent 60%),
        radial-gradient(1.5px 1.5px at 31% 32%, rgba(255,255,255,.55), transparent 60%),
        radial-gradient(1px 1px at 44% 86%, rgba(255,255,255,.5), transparent 60%),
        radial-gradient(2px 2px at 56% 12%, rgba(250,204,21,.6), transparent 60%),
        radial-gradient(1px 1px at 67% 46%, rgba(255,255,255,.45), transparent 60%),
        radial-gradient(1.5px 1.5px at 78% 22%, rgba(255,255,255,.65), transparent 60%),
        radial-gradient(1px 1px at 88% 68%, rgba(248,113,113,.6), transparent 60%),
        radial-gradient(1.5px 1.5px at 93% 14%, rgba(255,255,255,.55), transparent 60%),
        radial-gradient(1px 1px at 24% 52%, rgba(255,255,255,.4), transparent 60%);
    animation: srGxTwinkle 7s ease-in-out infinite alternate;
}
@keyframes srGxTwinkle {
    from { opacity: .55; }
    to { opacity: 1; }
}
.sr-gx-orbit {
    position: absolute;
    left: 50%;
    top: 52%;
    width: 680px;
    height: 680px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.07);
    transform: translate(-50%, -50%);
    pointer-events: none;
    animation: srGxSpin 60s linear infinite;
}
.sr-gx-orbit.is-inner {
    width: 420px;
    height: 420px;
    border-style: dashed;
    border-color: rgba(250,204,21,.13);
    animation-direction: reverse;
    animation-duration: 42s;
}
.sr-gx-orbit::after {
    content: "";
    position: absolute;
    top: -4px;
    left: 50%;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #facc15;
    box-shadow: 0 0 14px rgba(250,204,21,.85);
}
.sr-gx-orbit.is-inner::after {
    background: #f87171;
    box-shadow: 0 0 14px rgba(248,113,113,.85);
}
@keyframes srGxSpin {
    from { transform: translate(-50%, -50%) rotate(0deg); }
    to { transform: translate(-50%, -50%) rotate(360deg); }
}
.sr-gx-section .sr-container { position: relative; z-index: 2; }
.sr-gx-head { text-align: center; max-width: 720px; margin: 0 auto 48px; }
.sr-gx-kicker {
    display: inline-flex; align-items: center; gap: 7px;
    font-size: 12px; font-weight: 800; letter-spacing: .09em; text-transform: uppercase;
    color: #fde047;
    background: rgba(250,204,21,.12);
    border: 1px solid rgba(250,204,21,.28);
    padding: 6px 14px; border-radius: 999px;
    margin-bottom: 14px;
}
.sr-gx-head h2 {
    margin: 0 0 12px;
    font-size: clamp(1.95rem, 3.6vw, 2.75rem);
    font-weight: 900;
    color: #fff;
    letter-spacing: -.01em;
}
.sr-gx-head h2 span {
    background: linear-gradient(90deg, #fde047, #f59e0b);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.sr-gx-head p { margin: 0; font-size: 15.5px; color: rgba(226,232,240,.85); line-height: 1.6; }

.sr-gx-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}
.sr-gx-card {
    position: relative;
    background: rgba(255,255,255,.06);
    border: 1px solid rgba(255,255,255,.14);
    border-radius: 20px;
    padding: 26px 24px;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    transition: transform .3s cubic-bezier(.22,1,.36,1), border-color .3s ease, background .3s ease, box-shadow .3s ease;
    overflow: hidden;
}
.sr-gx-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at top right, rgba(250,204,21,.16), transparent 55%);
    opacity: 0;
    transition: opacity .35s ease;
    pointer-events: none;
}
.sr-gx-card:hover {
    transform: translateY(-6px);
    background: rgba(255,255,255,.10);
    border-color: rgba(250,204,21,.45);
    box-shadow: 0 20px 44px rgba(2,6,23,.45), 0 0 0 1px rgba(250,204,21,.18);
}
.sr-gx-card:hover::before { opacity: 1; }
.sr-gx-card.is-crimson::before {
    background: radial-gradient(circle at top right, rgba(214,31,31,.22), transparent 55%);
}
.sr-gx-card.is-crimson:hover { border-color: rgba(248,113,113,.5); }
.sr-gx-top {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 16px;
}
.sr-gx-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 20px;
    color: #fde047;
    background: linear-gradient(135deg, rgba(250,204,21,.18), rgba(245,158,11,.08));
    border: 1px solid rgba(250,204,21,.30);
    box-shadow: 0 8px 20px rgba(0,0,0,.22);
}
.sr-gx-card.is-crimson .sr-gx-icon {
    color: #fca5a5;
    background: linear-gradient(135deg, rgba(214,31,31,.26), rgba(214,31,31,.08));
    border-color: rgba(248,113,113,.35);
}
.sr-gx-num {
    font-size: 12px; font-weight: 800; letter-spacing: .08em;
    color: rgba(255,255,255,.38);
}
.sr-gx-card h3 {
    margin: 0 0 8px;
    font-size: 1.15rem;
    font-weight: 800;
    color: #fff;
}
.sr-gx-card p {
    margin: 0 0 14px;
    font-size: 13.8px;
    line-height: 1.62;
    color: rgba(226,232,240,.82);
}
.sr-gx-tag {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 700; letter-spacing: .03em;
    color: #fde047;
    background: rgba(255,255,255,.07);
    border: 1px solid rgba(255,255,255,.12);
    padding: 4px 10px;
    border-radius: 999px;
}
.sr-gx-card.is-crimson .sr-gx-tag { color: #fecaca; }

@media (max-width: 980px) {
    .sr-gx-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .sr-gx-section { padding: 62px 0; }
    .sr-gx-grid { grid-template-columns: 1fr; }
    .sr-gx-orbit { display: none; }
}
</style>

<section class="sr-gx-section" id="sunrise-advantage">
    <div class="sr-gx-stars" aria-hidden="true"></div>
    <div class="sr-gx-orbit" aria-hidden="true"></div>
    <div class="sr-gx-orbit is-inner" aria-hidden="true"></div>
    <div class="sr-container">
        <div class="sr-gx-head sr-reveal">
            <div class="sr-gx-kicker"><i class="fa fa-star"></i> Why Families Choose Us</div>
            <h2>The <span>Sunrise Advantage</span></h2>
            <p>A constellation of strong CBSE academics, foundation mentoring, campus safety, and holistic growth &mdash; designed to launch every child toward a bright future.</p>
        </div>

        <div class="sr-gx-grid">
            <article class="sr-gx-card sr-reveal" data-sr-delay="1">
                <div class="sr-gx-top">
                    <div class="sr-gx-icon"><i class="fa fa-building-o"></i></div>
                    <span class="sr-gx-num">01</span>
                </div>
                <h3>Modern Infrastructure</h3>
                <p>Spacious smart classrooms, well-equipped Physics, Chemistry, Biology &amp; Computer labs, and a curated school library built for focused learning.</p>
                <span class="sr-gx-tag"><i class="fa fa-check-circle"></i> 9,751 sq m Campus</span>
            </article>

            <article class="sr-gx-card is-crimson sr-reveal" data-sr-delay="2">
                <div class="sr-gx-top">
                    <div class="sr-gx-icon"><i class="fa fa-shield"></i></div>
                    <span class="sr-gx-num">02</span>
                </div>
                <h3>Uncompromised Safety</h3>
                <p>Walled campus under CCTV surveillance, trained support staff, GPS-tracked buses with attendants, and structured visitor verification protocols.</p>
                <span class="sr-gx-tag"><i class="fa fa-check-circle"></i> CCTV &amp; GPS Buses</span>
            </article>

            <article class="sr-gx-card sr-reveal" data-sr-delay="3">
                <div class="sr-gx-top">
                    <div class="sr-gx-icon"><i class="fa fa-user-plus"></i></div>
                    <span class="sr-gx-num">03</span>
                </div>
                <h3>Individual Attention</h3>
                <p>Optimal teacher-student ratios ensure every child is heard, mentored, and supported with remedial guidance tailored to their learning pace.</p>
                <span class="sr-gx-tag"><i class="fa fa-check-circle"></i> 86 Dedicated Teachers</span>
            </article>

            <article class="sr-gx-card is-crimson sr-reveal" data-sr-delay="1">
                <div class="sr-gx-top">
                    <div class="sr-gx-icon"><i class="fa fa-rocket"></i></div>
                    <span class="sr-gx-num">04</span>
                </div>
                <h3>Integrated Foundation Prep</h3>
                <p>Built-in coaching for CLAT, IIT-JEE, NEET, NDA, Sainik, Military Schools &amp; Olympiads alongside regular CBSE schooling &mdash; right in Nechhwa.</p>
                <span class="sr-gx-tag"><i class="fa fa-check-circle"></i> 7 CLAT 2027 Selections</span>
            </article>

            <article class="sr-gx-card sr-reveal" data-sr-delay="2">
                <div class="sr-gx-top">
                    <div class="sr-gx-icon"><i class="fa fa-trophy"></i></div>
                    <span class="sr-gx-num">05</span>
                </div>
                <h3>Proven Board Excellence</h3>
                <p>Eight consecutive years of 100% board results with All India Ranks (AIR 12 &amp; AIR 13 in 2025) and consistent 95%+ school toppers.</p>
                <span class="sr-gx-tag"><i class="fa fa-check-circle"></i> 100% Pass Streak</span>
            </article>

            <article class="sr-gx-card is-crimson sr-reveal" data-sr-delay="3">
                <div class="sr-gx-top">
                    <div class="sr-gx-icon"><i class="fa fa-heart"></i></div>
                    <span class="sr-gx-num">06</span>
                </div>
                <h3>Values, Sports &amp; Leadership</h3>
                <p>State-level sports hosting, stage speaking, robotics &amp; innovation challenges, and discipline that builds confident, responsible citizens.</p>
                <span class="sr-gx-tag"><i class="fa fa-check-circle"></i> Holistic Development</span>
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
<section class="sr-section" id="notices" aria-labelledby="sr-notices-heading">
    <div class="sr-container">
        <h2 id="sr-notices-heading" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">Latest School Notices &amp; Quick Links</h2>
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
                    <li><a href="<?php echo site_url('scholarshipregister'); ?>"><span><i class="fa fa-graduation-cap"></i> SSAT Scholarship Registration</span> <i class="fa fa-chevron-right"></i></a></li>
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
            'url'                 => base_url() . '#in-the-news',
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
        <img class="sr-cta-v2-crest" src="<?php echo $opt_base; ?>logo-160.png" alt="Sunrise International Public School, Nechhwa crest" loading="lazy">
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
