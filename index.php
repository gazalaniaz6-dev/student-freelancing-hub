<?php
$page_title = 'Student Freelancing Hub | Build Your Freelancing Future';
require_once __DIR__ . '/includes/header.php';
?>

<main class="home-page">
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7 reveal-on-scroll">
                    <p class="eyebrow"><i class="bi bi-stars me-2" aria-hidden="true"></i>Learn. Create. Earn.</p>
                    <h1>Empowering Students to Build Their Freelancing Future</h1>
                    <p class="hero-copy">Build practical skills, learn from experienced mentors, and connect with real freelancing opportunities designed to help students grow with confidence.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn btn-accent btn-lg" href="services.php">Explore Services <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i></a>
                        <a class="btn btn-outline-light btn-lg" href="contact.php">Contact Us</a>
                    </div>
                    <div class="hero-note mt-4"><i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>Flexible support for every stage of your student journey</div>
                </div>
                <div class="col-lg-5 reveal-on-scroll">
                    <div class="hero-panel">
                        <div class="hero-panel-top"><span class="status-dot"></span> Your next opportunity starts here</div>
                        <img class="hero-panel-image" src="assets/images/hero.jpg" alt="Students collaborating on laptops in a professional workspace">
                        <div class="hero-panel-icon"><i class="bi bi-laptop" aria-hidden="true"></i></div>
                        <h2>Turn your skills into momentum.</h2>
                        <p>From your first portfolio piece to your next client, you have a community behind you.</p>
                        <div class="mini-progress"><span style="width: 78%"></span></div>
                        <div class="d-flex justify-content-between small"><span>Freelancing readiness</span><strong>78%</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white" id="about-preview">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 reveal-on-scroll"><p class="eyebrow eyebrow-dark">Who we are</p><h2 class="section-title">A launchpad for student talent.</h2></div>
                <div class="col-lg-7 reveal-on-scroll"><p class="section-copy">Student Freelancing Hub is a practical community where ambitious students turn curiosity into career-ready skills. We bring learning, mentorship, and opportunity together in one supportive place.</p><a class="btn btn-outline-dark" href="about.php">About Us <i class="bi bi-arrow-up-right ms-1" aria-hidden="true"></i></a></div>
            </div>
        </div>
    </section>

    <section class="section-padding services-preview">
        <div class="container">
            <div class="section-heading reveal-on-scroll"><p class="eyebrow eyebrow-dark">What we offer</p><h2 class="section-title">Everything you need to move forward.</h2><p class="section-copy">Choose the support that fits your goals today and keep building from there.</p></div>
            <div class="row g-4 mt-2">
                <?php
                $services = [
                    ['bi-lightbulb', 'Skill Training', 'Learn in-demand skills through focused, practical sessions.'],
                    ['bi-building', 'Workspace & Infrastructure', 'Access the tools and space you need to do your best work.'],
                    ['bi-person-hearts', 'Mentorship & Guidance', 'Get thoughtful direction from people who understand the journey.'],
                    ['bi-people', 'Client Matching', 'Find opportunities that align with your strengths and ambitions.'],
                    ['bi-clipboard-check', 'Administrative Support', 'Spend more time creating with help on the details behind the work.'],
                    ['bi-graph-up-arrow', 'Career Development', 'Build a portfolio, reputation, and path toward long-term growth.'],
                ];
                foreach ($services as $service):
                ?>
                    <div class="col-md-6 col-lg-4 reveal-on-scroll"><article class="card feature-card h-100"><div class="icon-box"><i class="bi <?= $service[0] ?>" aria-hidden="true"></i></div><h3><?= $service[1] ?></h3><p><?= $service[2] ?></p><a href="services.php" aria-label="Learn more about <?= $service[1] ?>"><i class="bi bi-arrow-up-right" aria-hidden="true"></i></a></article></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section-padding why-section">
        <div class="container"><div class="row g-5 align-items-center"><div class="col-lg-5 reveal-on-scroll"><p class="eyebrow">Why students choose us</p><h2 class="section-title text-white">Your ambition deserves a real support system.</h2><p class="section-copy text-light">We make the freelancing journey feel clearer, more practical, and more connected.</p></div><div class="col-lg-7"><div class="row g-3">
            <?php foreach (['Student-focused environment', 'Experienced mentorship', 'Practical skill development', 'Freelancing opportunities', 'Professional support'] as $feature): ?><div class="col-sm-6 reveal-on-scroll"><div class="why-item"><i class="bi bi-check2-circle" aria-hidden="true"></i><span><?= $feature ?></span></div></div><?php endforeach; ?>
        </div></div></div></div>
    </section>

    <section class="stats-section"><div class="container"><div class="row g-4 text-center">
        <?php foreach ([['500', '+', 'Students Trained'], ['25', '+', 'Mentors'], ['120', '+', 'Projects Completed'], ['30', '+', 'Skills Offered']] as $stat): ?><div class="col-6 col-lg-3 reveal-on-scroll"><div class="stat-item"><strong class="counter" data-target="<?= $stat[0] ?>">0</strong><span><?= $stat[1] ?></span><p><?= $stat[2] ?></p></div></div><?php endforeach; ?>
    </div></div></section>

    <section class="cta-section section-padding"><div class="container"><div class="cta-panel reveal-on-scroll"><div><p class="eyebrow eyebrow-dark">Your next chapter</p><h2>Ready to build something meaningful?</h2><p>Join a growing community of students turning their skills into real possibilities.</p></div><a class="btn btn-dark btn-lg" href="contact.php">Join the Hub <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i></a></div></div></section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
