<?php
require __DIR__ . '/includes/config.php';
// JD ASSOCIATES LLP - Our Team page
// Replace these image paths with the actual portrait files in your project.
$leaders = [
    ["name" => "PAUL CHARLES NOVA", "role" => "Director – JD Law Associates | Cluster Head – HR & IR", "image" => "assets/images/paul-charles-nova.jpg", "linkedin" => false, "email" => "Advocatechristy@gmail.com", "phone" => "9884728889", "profile" => "paul-charles-nova", "position" => "left"],
    ["name" => "ADVOCATE D. DAVIS SIMON CHRISTY DOSS", "role" => "Managing Director – JD LAW ASSOCIATES LLP | Advocate, Legal Adviser & Legal Consultant", "image" => "assets/images/doss.jpeg", "linkedin" => false, "email" => "Advocatechristy@gmail.com", "phone" => "9884728889", "profile" => "advocate-d-davis-simon-christy-doss", "position" => "center"],
    ["name" => "DHIVYA P.", "role" => "Director – JD ASSOCIATES LLP | Law Graduate | Legal Professional", "image" => "assets/images/divya.jpeg", "linkedin" => false, "email" => "dhivya.joyful@gmail.com", "phone" => "9791052489", "profile" => "dhivya-p", "position" => "right"],
];

// Detailed leadership profiles shown below the team grid.
$profiles = [
    [
        'id' => 'paul-charles-nova',
        'name' => 'Paul Charles Nova',
        'role' => 'Cluster Head – HR & IR | Director – JD ASSOCIATES LLP',
        'summary' => 'Paul Charles Nova is a seasoned HR and Industrial Relations professional with over 21 years of experience in Human Resources, Administration, Industrial Relations, Labour Law, Employee Relations, Statutory Compliance and Government Liaison. He brings practical experience in managing workplace relations, union and works committee matters, labour settlements, domestic enquiries, statutory compliance and legal proceedings.',
        'expertise' => [
            'Human Resources & Administration',
            'Industrial Relations (IR)',
            'Union & Works Committee Management',
            'Employee Relations & Grievance Handling',
            'Labour Negotiations & Settlements',
            'LTS / 12(3) Settlements',
            'Domestic Enquiries & Disciplinary Proceedings',
            'Labour Law & Statutory Compliance',
            'Government & Statutory Authority Liaison',
            'IMS, IATF & Social Compliance Audits',
            'Legal & Employee Relations Advisory',
        ],
        'highlights' => [
            '21+ years of experience in HR, Administration and Industrial Relations.',
            'Handled Union and Works Committee activities.',
            'Completed LTS / 12(3) Settlements.',
            'Practical experience in conducting Domestic Enquiries.',
            'Coordinated District Court and Labour Court matters.',
            'Coordinated with DCL, ACL, DISH, TNPCB, Fire & Rescue Services, ESIC, PF/EPFO and Health Department officials.',
            'Handled IMS, IATF and Social Compliance Audits.',
            'Strong experience in maintaining effective Management–Employee and Union Relations.',
        ],
        'education' => [
            'B.B.A. – Bachelor of Business Administration',
            'MLM – Master of Labour Management',
            'LL.B. – Bachelor of Laws',
        ],
        'vision' => 'To contribute extensive experience in HR, Industrial Relations and Labour Law to build harmonious workplaces, strengthen employee relations, ensure statutory compliance and support sustainable organizational growth through effective people and legal practices.',
        'visionLabel' => 'Professional Vision',
    ],
    [
        'id' => 'advocate-d-davis-simon-christy-doss',
        'name' => 'Advocate D. Davis Simon Christy Doss',
        'role' => 'Managing Director – JD ASSOCIATES LLP | Advocate, Legal Adviser & Legal Consultant',
        'summary' => 'Advocate D. Davis Simon Christy Doss is a legal professional with more than 10 years of experience in legal practice and service. He practises before the Madras High Court, Thiruvallur District Court and Kanchipuram District Court, and serves as Managing Director of JD ASSOCIATES LLP and State Joint Secretary of the Federation Bar Association.',
        'experience' => [
            'More than 10 years of legal practice and service.',
            'Practice before the Madras High Court.',
            'Practice before Thiruvallur District Court.',
            'Practice before Kanchipuram District Court.',
            'Civil and criminal litigation.',
            'Corporate and commercial legal matters.',
            'Labour and employment legislation.',
            'Industrial relations and trade union matters.',
            'Arbitration and dispute resolution.',
            'Corporate legal advisory and consultancy.',
        ],
        'associations' => [
            'Managing Director – JD ASSOCIATES LLP',
            'State Joint Secretary – Federation Bar Association',
            'Advocate, Legal Adviser & Legal Consultant',
            'Legal Adviser and Legal Consultant to five corporate organisations.',
        ],
        'corporate' => [
            'EVP Groups',
            'J Kumar Infrastructure Private Limited',
            'Alpha Sonic Private Limited',
            'SPK Groups',
            'Hyundai Private Limited',
        ],
        'education' => [
            'LL.B. – Sri Venkateswara University',
            'M.A. Philosophy & Psychology – Madras Christian College, Tambaram',
            'B.A. Philosophy – Madras Christian College, Tambaram',
        ],
        'particulars' => [
            'Qualification' => 'M.A., B.L.',
            'Profession' => 'Advocate, Legal Adviser & Legal Consultant',
            'Enrolment Number' => 'MS 2732/2017',
            'Date of Enrolment' => '02 December 2017',
            'Experience' => 'More than 10 years',
            'Organisation' => 'JD ASSOCIATES LLP',
            'Designation' => 'Managing Director',
            'Courts of Practice' => 'Madras High Court, Thiruvallur District Court and Kanchipuram District Court',
            'Professional Association' => 'State Joint Secretary, Federation Bar Association',
        ],
        'philosophy' => 'Committed to justice, constitutional values, professional ethics, integrity and the responsible administration of law.',
        'tagline' => 'JUSTICE • INTEGRITY • PROFESSIONALISM',
    ],
    [
        'id' => 'dhivya-p',
        'name' => 'Dhivya P.',
        'role' => 'Director – JD ASSOCIATES LLP | Law Graduate | Legal Professional',
        'summary' => 'Dhivya P. is a law graduate and legal professional serving as a Director of JD ASSOCIATES LLP, with an academic background spanning law, computer applications, human resource management and administration. She holds a Bachelor of Laws (LL.B. Honours) with First Class from Sri Eshwar Reddy College of Law, Tirupati, awarded in 2025. Her multidisciplinary educational background and diverse professional experience provide a foundation in legal research, documentation, analytical thinking, communication and organisational administration. As part of the leadership structure, she brings an academic perspective and a commitment to continuous learning, professional integrity and the responsible application of legal principles.',
        'labels' => [
            'expertise' => 'Legal Knowledge & Professional Interests',
            'highlights' => 'Practical Legal Exposure',
            'experience' => 'Professional Background',
            'competencies' => 'Core Competencies',
            'education' => 'Academic Qualifications',
            'particulars' => 'Professional Particulars',
        ],
        'expertise' => [
            'Corporate Law',
            'Statutory and Regulatory Compliance',
            'Legal Research and Analysis',
            'Contract Drafting and Documentation',
            'Litigation Support',
            'Case Preparation',
            'Civil and Criminal Law',
            'Legal Procedures and Documentation',
        ],
        'highlights' => [
            'Legal internships at law firms.',
            'Legal research and case analysis.',
            'Preparation and organisation of legal documents.',
            'Contract drafting exposure.',
            'Case preparation and litigation support.',
            'Familiarity with court proceedings and legal procedures.',
        ],
        'experience' => [
            'Education and academic administration.',
            'Editorial assistance and content-related work.',
            'Administrative coordination.',
            'Communication and organisational activities.',
        ],
        'competencies' => [
            'Legal Research and Analysis',
            'Contract Drafting',
            'Legal Documentation',
            'Corporate Compliance',
            'Analytical and Critical Thinking',
            'Communication and Interpersonal Skills',
            'Organisation and Time Management',
            'Problem-Solving',
            'Microsoft Office Suite',
        ],
        'education' => [
            'LL.B. Honours – First Class (2025) – Sri Eshwar Reddy College of Law, Tirupati.',
            'Master of Computer Applications (MCA) – 2015 – University of Madras, Chennai.',
            'Post Graduate Diploma in Human Resource Management (PGDHRM) – 2011 – MCC School of Continuing Education.',
            'Bachelor of Computer Applications (BCA) – 2010 – Madras Christian College, Chennai.',
        ],
        'particulars' => [
            'Name' => 'Dhivya P.',
            'Designation' => 'Director – JD ASSOCIATES LLP (internal management designation)',
            'Qualification' => 'LL.B. Honours, MCA, PGDHRM, BCA',
            'Legal Graduation' => '2025',
            'Location' => 'Chennai, Tamil Nadu, India',
        ],
        'vision' => 'To contribute meaningfully to the development of a responsible and progressive legal institution by applying academic knowledge, practical legal exposure and multidisciplinary professional skills, while continuously developing expertise in corporate law, statutory compliance, legal research and legal practice.',
        'visionLabel' => 'Professional Objective',
        'philosophy' => 'Law empowers people. I believe in making a difference.',
        'tagline' => 'KNOWLEDGE • INTEGRITY • SERVICE • A STRONGER, FAIRER TOMORROW',
    ],
];

$pageTitle = 'Our Team | JD ASSOCIATES LLP';
$metaDesc = 'Meet the experienced legal team at JD ASSOCIATES LLP - Partners and founding members.';

function icon($name)
{
    $paths = [
        'scales' => '<path d="M16 4v24M9 28h14M6 11h20M16 4l-2 3h4zM7 11l-5 10h10zM25 11l-5 10h10zM2 21q5 6 10 0M20 21q5 6 10 0"/>',
        'document' => '<path d="M8 3h12l6 6v20H8zM20 3v7h6M12 14h10M12 18h10M12 22h6M4 7v22h4"/><path d="m24 20 5 2v4q-1 4-5 5-4-1-5-5v-4zM22 25l2 2 3-3"/>',
        'briefcase' => '<rect x="3" y="10" width="26" height="17" rx="2"/><path d="M11 10V5h10v5M3 17q13 6 26 0M14 17h4v5h-4z"/>',
        'leaf' => '<path d="M16 28V13M16 19C3 19 5 5 5 5s14 1 11 14zM16 14C15 3 28 3 28 3s1 12-12 11zM7 27h18M10 24h12M10 9l6 10M23 8l-7 6"/>',
        'shield' => '<path d="m16 3 10 5v9q0 8-10 13C6 25 6 21 6 17V8zM11 16l4 4 7-9M2 14v9l5 6M30 14v9l-5 6"/>',
        'people' => '<circle cx="16" cy="7" r="4"/><circle cx="5" cy="16" r="3"/><circle cx="27" cy="16" r="3"/><path d="M10 18v-3q6-5 12 0v3M1 29v-5q4-5 8 0l5 2M31 29v-5q-4-5 8 0l-5 2M10 30l6-6 6 6M10 20l6 4 6-4"/>',
        'gavel' => '<path d="m10 4 5-2 14 14-2 5zM7 7l4-4 18 18-4 4zM15 17 4 28l-3-3 11-11M17 27h12v4H15v-2z"/>',
    ];
    return '<svg viewBox="0 0 32 34" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';
}

function h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function profileLabel($profile, $key, $default)
{
    return h($profile['labels'][$key] ?? $default);
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <base href="<?php echo rtrim(BASE_PATH, '/') . '/'; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
    <link rel="stylesheet" href="assets/css/pages/our-team.css">
    <link rel="stylesheet" href="assets/css/components/legal-motifs.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="preload" as="image" href="assets/images/our-team.jpg" fetchpriority="high">
</head>

<body>
    <?php require __DIR__ . '/includes/nav.php'; ?>
    <section class="hero practice-hero" aria-labelledby="team-title"
        style="background-image: url('assets/images/our-team.jpg');">
        <div class="hero-inner">
            <div class="hero-copy">
                <!-- <p class="eyebrow">OUR TEAM</p> -->
                <h1 id="team-title">Our Team</h1>
                <p class="hero-subtitle">Leading with Purpose</p>
                <p class="hero-description">Meet the experienced partners and legal professionals driving our firm's
                    success.</p>
            </div>
        </div>
    </section>
    <section class="practice-section" aria-labelledby="team-title">
        <span class="legal-motif legal-motif--gown legal-motif--corner-left" aria-hidden="true">
            <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                <path d="M31 12l9 6 9-6 8 8-5 8-3-1v30l9 11H21l9-11V27l-3 1-5-8z" />
                <path d="M35 17l5 8 5-8" />
                <path d="M36 20h3v11h-3zM42 20h3v11h-3z" />
                <path d="M27 42l-7 15M40 46v22M53 42l7 15" />
                <path d="M32 34l-4 8M48 34l4 8" />
            </svg>
        </span>
        <span class="legal-motif legal-motif--coat" aria-hidden="true">
            <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                <path d="M40 4v8a4 4 0 1 1-4 4" />
                <path d="M40 12L22 24M40 12l18 12" />
                <path d="M22 24l-7 12 10 6v26h30V42l10-6-7-12-14 8h-8z" />
                <path d="M32 24l8 12 8-12" />
                <path d="M40 36v32M36 40l-3 20M44 40l3 20" />
                <circle cx="40" cy="48" r="1.5" />
            </svg>
        </span>
        <span class="legal-motif legal-motif--stamp" aria-hidden="true">
            <svg viewBox="0 0 80 80" focusable="false" role="presentation">
                <path d="M35 10h10v16H35z" />
                <path d="M31 26h18l5 18H26z" />
                <path d="M22 44h36v14H22z" />
                <path d="M30 58v8M50 58v8" />
                <ellipse cx="40" cy="70" rx="9" ry="4" />
            </svg>
        </span>
        <header class="practice-heading">
            <h1>Our Team</h1>
            <p>Leading with Purpose</p>
        </header>
        <div class="team-carousel" data-carousel role="region" aria-roledescription="carousel"
            aria-label="Leadership profiles">
            <button class="team-carousel__arrow team-carousel__arrow--prev" type="button" data-dir="-1"
                aria-label="Previous profile">&#8249;</button>

            <div class="team-carousel__viewport">
                <div class="team-carousel__track">
                    <?php foreach ($leaders as $i => $leader): ?>
                        <article class="team-carousel__card" data-index="<?= $i ?>"
                            data-profile="<?= htmlspecialchars($leader['profile'], ENT_QUOTES, 'UTF-8') ?>">
                            <img class="leader-photo" src="<?= htmlspecialchars($leader['image'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="Portrait of <?= htmlspecialchars($leader['name'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="leader-info">
                                <h2><?= htmlspecialchars($leader['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p><?= htmlspecialchars($leader['role'], ENT_QUOTES, 'UTF-8') ?></p>
                                <nav class="team-preview-social"
                                    aria-label="Contact <?= htmlspecialchars($leader['name'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?php if (!empty($leader['email'])): ?><a
                                            href="mailto:<?= htmlspecialchars($leader['email'], ENT_QUOTES, 'UTF-8') ?>"
                                            aria-label="Email <?= htmlspecialchars($leader['name'], ENT_QUOTES, 'UTF-8') ?>"><svg
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path
                                                    d="M2.2 5.1A2.4 2.4 0 0 1 4.5 3.5h15a2.4 2.4 0 0 1 2.3 1.6L12 11.4 2.2 5.1Zm-.2 2.2v11.2a2.5 2.5 0 0 0 2.5 2.5h15a2.5 2.5 0 0 0 2.5-2.5V7.3l-9.5 6.1a1 1 0 0 1-1.1 0L2 7.3Z" />
                                            </svg></a><?php endif; ?>
                                    <?php if (!empty($leader['phone'])): ?><a
                                            href="tel:<?= htmlspecialchars($leader['phone'], ENT_QUOTES, 'UTF-8') ?>"
                                            aria-label="Call <?= htmlspecialchars($leader['name'], ENT_QUOTES, 'UTF-8') ?>"><svg
                                                viewBox="0 0 24 24" aria-hidden="true">
                                                <path
                                                    d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.58 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .58 3.6 1 1 0 0 1-.24 1l-2.24 2.2Z" />
                                            </svg></a><?php endif; ?>
                                </nav>
                                <a class="leader-view"
                                    href="#<?= htmlspecialchars($leader['profile'], ENT_QUOTES, 'UTF-8') ?>">View
                                    Profile</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="team-carousel__arrow team-carousel__arrow--next" type="button" data-dir="1"
                aria-label="Next profile">&#8250;</button>
        </div>
    </section>

    <section class="practice-section" aria-labelledby="profiles-title">
        <header class="practice-heading">
            <h2 id="profiles-title">The People Behind Your Legal Journey</h2>
            <p>Meet the experienced leaders who bring integrity, insight and a personal commitment to every matter we
                handle — so you always know who is standing beside you.</p>
        </header>
        <div class="profile-details">
            <div class="team-carousel team-carousel--profiles" id="profiles-carousel" data-carousel role="region"
                aria-roledescription="carousel" aria-label="Detailed leadership profiles">
                <button class="team-carousel__arrow team-carousel__arrow--prev" type="button" data-dir="-1"
                    aria-label="Previous profile">&#8249;</button>
                <div class="team-carousel__viewport">
                    <div class="team-carousel__track">
                        <?php foreach ($profiles as $profile): ?>
                            <article class="profile-card team-carousel__card team-carousel__card--profile"
                                id="<?= h($profile['id']) ?>" data-profile="<?= h($profile['id']) ?>">
                                <h2><?= h($profile['name']) ?></h2>
                                <p class="profile-card__role"><?= h($profile['role']) ?></p>
                                <p class="profile-card__summary"><?= h($profile['summary']) ?></p>

                                <?php if (!empty($profile['expertise'])): ?>
                                    <div class="profile-block">
                                        <h3><?= profileLabel($profile, 'expertise', 'Core Expertise') ?></h3>
                                        <ul class="profile-list">
                                            <?php foreach ($profile['expertise'] as $item): ?>
                                                <li><?= h($item) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($profile['highlights'])): ?>
                                    <div class="profile-block">
                                        <h3><?= profileLabel($profile, 'highlights', 'Professional Highlights') ?></h3>
                                        <ul class="profile-list">
                                            <?php foreach ($profile['highlights'] as $item): ?>
                                                <li><?= h($item) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($profile['experience'])): ?>
                                    <div class="profile-block">
                                        <h3><?= profileLabel($profile, 'experience', 'Professional Experience') ?></h3>
                                        <ul class="profile-list">
                                            <?php foreach ($profile['experience'] as $item): ?>
                                                <li><?= h($item) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($profile['competencies'])): ?>
                                    <div class="profile-block">
                                        <h3><?= profileLabel($profile, 'competencies', 'Core Competencies') ?></h3>
                                        <ul class="profile-list">
                                            <?php foreach ($profile['competencies'] as $item): ?>
                                                <li><?= h($item) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($profile['associations'])): ?>
                                    <div class="profile-block">
                                        <h3><?= profileLabel($profile, 'associations', 'Leadership & Professional Associations') ?>
                                        </h3>
                                        <ul class="profile-list">
                                            <?php foreach ($profile['associations'] as $item): ?>
                                                <li><?= h($item) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($profile['corporate'])): ?>
                                    <div class="profile-block">
                                        <h3><?= profileLabel($profile, 'corporate', 'Corporate Legal Associations') ?></h3>
                                        <ul class="profile-list">
                                            <?php foreach ($profile['corporate'] as $item): ?>
                                                <li><?= h($item) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($profile['education'])): ?>
                                    <div class="profile-block">
                                        <h3><?= profileLabel($profile, 'education', 'Education') ?></h3>
                                        <ul class="profile-list">
                                            <?php foreach ($profile['education'] as $item): ?>
                                                <li><?= h($item) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($profile['particulars'])): ?>
                                    <div class="profile-block">
                                        <h3><?= profileLabel($profile, 'particulars', 'Professional Particulars') ?></h3>
                                        <dl class="profile-facts">
                                            <?php foreach ($profile['particulars'] as $label => $value): ?>
                                                <dt><?= h($label) ?></dt>
                                                <dd><?= h($value) ?></dd>
                                            <?php endforeach; ?>
                                        </dl>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($profile['vision'])): ?>
                                    <blockquote class="profile-quote">
                                        <p><?= h($profile['vision']) ?></p>
                                        <span><?= h($profile['visionLabel']) ?></span>
                                    </blockquote>
                                <?php endif; ?>

                                <?php if (!empty($profile['philosophy'])): ?>
                                    <blockquote class="profile-quote">
                                        <p><?= h($profile['philosophy']) ?></p>
                                        <span><?= h($profile['tagline']) ?></span>
                                    </blockquote>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button class="team-carousel__arrow team-carousel__arrow--next" type="button" data-dir="1"
                    aria-label="Next profile">&#8250;</button>
            </div>
        </div>
    </section>

    <script>
        (function () {
            var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var lockMs = reduce ? 0 : 600;
            var instances = [];

            function init(root) {
                var cards = Array.prototype.slice.call(root.querySelectorAll('.team-carousel__card'));
                var n = cards.length;
                if (n < 2) return;

                var current = 1; // start with the centre profile prominent
                var animating = false;

                function render() {
                    cards.forEach(function (card, i) {
                        var rel = (i - current + n) % n; // 0 = active, 1 = next, n-1 = prev
                        card.classList.remove('is-active', 'is-prev', 'is-next');
                        if (rel === 0) {
                            card.classList.add('is-active');
                            card.setAttribute('aria-hidden', 'false');
                        } else if (rel === n - 1) {
                            card.classList.add('is-prev');
                            card.setAttribute('aria-hidden', 'true');
                        } else {
                            card.classList.add('is-next');
                            card.setAttribute('aria-hidden', 'true');
                        }
                    });
                }

                function go(dir) {
                    if (animating) return; // block rapid clicks mid-animation
                    animating = true;
                    current = (current + dir + n) % n;
                    render();
                    syncOthers(); // update the paired carousel at the same time
                    window.setTimeout(function () { animating = false; }, lockMs);
                }

                function showProfile(id) {
                    for (var i = 0; i < n; i++) {
                        if (cards[i].getAttribute('data-profile') === id) {
                            current = i;
                            render();
                            break;
                        }
                    }
                }

                function currentId() {
                    return cards[current] ? cards[current].getAttribute('data-profile') : null;
                }

                // Keep the other carousel(s) on the same person
                function syncOthers() {
                    var id = currentId();
                    instances.forEach(function (inst) {
                        if (inst.root !== root) inst.showProfile(id);
                    });
                }

                root.querySelectorAll('.team-carousel__arrow').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        go(parseInt(btn.getAttribute('data-dir'), 10) || 1);
                    });
                });

                // Keyboard support when focus is inside the carousel
                root.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
                    else if (e.key === 'ArrowRight') { e.preventDefault(); go(1); }
                });

                // Touch / swipe support
                var startX = null;
                var viewport = root.querySelector('.team-carousel__viewport');
                if (viewport) {
                    viewport.addEventListener('touchstart', function (e) {
                        startX = e.touches[0].clientX;
                    }, { passive: true });
                    viewport.addEventListener('touchend', function (e) {
                        if (startX === null) return;
                        var dx = e.changedTouches[0].clientX - startX;
                        if (Math.abs(dx) > 40) go(dx < 0 ? 1 : -1);
                        startX = null;
                    }, { passive: true });
                }

                // View Profile: reveal the matching detailed profile, then scroll to it
                root.querySelectorAll('.leader-view').forEach(function (link) {
                    link.addEventListener('click', function (e) {
                        var id = (link.getAttribute('href') || '').replace('#', '');
                        var target = id && document.getElementById(id);
                        if (!target) return;
                        e.preventDefault();

                        // Sync the detailed-profiles carousel to the chosen person
                        instances.forEach(function (inst) {
                            if (inst.root !== root && inst.root.id === 'profiles-carousel') {
                                inst.showProfile(id);
                            }
                        });

                        var nav = document.querySelector('.jdnav');
                        var offset = (nav ? nav.offsetHeight : 0) + 24;
                        var y = target.getBoundingClientRect().top + window.pageYOffset - offset;
                        window.scrollTo({ top: y < 0 ? 0 : y, behavior: reduce ? 'auto' : 'smooth' });
                    });
                });

                render();
                instances.push({ root: root, showProfile: showProfile, currentId: currentId });
            }

            document.querySelectorAll('[data-carousel]').forEach(init);
        })();
    </script>
    <?php require __DIR__ . '/includes/footer-quote.php'; ?>
</body>

</html>