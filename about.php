<?php
$page_title = 'About Us | Student Freelancing Hub';
require_once __DIR__ . '/includes/header.php';
?>

<main class="about-page">
    <section class="page-banner">
        <div class="container text-center reveal-on-scroll">
            <p class="eyebrow">Our story, your opportunity</p>
            <h1>About Us</h1>
            <p>Creating a clearer path from student potential to professional independence.</p>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 reveal-on-scroll"><p class="eyebrow eyebrow-dark">Who we are</p><h2 class="section-title">A community built around your potential.</h2></div>
                <div class="col-lg-7 reveal-on-scroll"><p class="section-copy">Student Freelancing Hub is a platform designed to help students develop professional skills and enter the freelancing industry with confidence. We connect learning with practical action, giving students a place to grow their skills, portfolios, and professional networks.</p><p class="section-copy mb-0">Whether you are exploring your first skill or ready for your first client, our hub helps you take the next step with clarity.</p></div>
            </div>
        </div>
    </section>

    <section class="mission-section section-padding">
        <div class="container"><div class="row g-4">
            <div class="col-md-6 reveal-on-scroll"><article class="purpose-card h-100"><div class="purpose-icon"><i class="bi bi-compass" aria-hidden="true"></i></div><p class="eyebrow eyebrow-dark">Our mission</p><h2>Make opportunity feel achievable.</h2><p>To empower students with the skills, guidance, resources, and opportunities they need to begin and grow a meaningful freelancing career.</p></article></div>
            <div class="col-md-6 reveal-on-scroll"><article class="purpose-card purpose-card-dark h-100"><div class="purpose-icon"><i class="bi bi-eye" aria-hidden="true"></i></div><p class="eyebrow">Our vision</p><h2>A future led by independent student talent.</h2><p>To create a strong community of skilled and independent student freelancers who are ready to contribute, collaborate, and shape their own professional futures.</p></article></div>
        </div></div>
    </section>

    <section class="section-padding bg-white">
        <div class="container"><div class="section-heading reveal-on-scroll"><p class="eyebrow eyebrow-dark">What guides us</p><h2 class="section-title">Our values show up in the work.</h2><p class="section-copy">We keep these principles at the center of every lesson, connection, and opportunity.</p></div><div class="row g-4 mt-2">
            <?php
            $values = [
                ['bi-book', 'Learning', 'Stay curious, keep practicing, and turn every experience into progress.'],
                ['bi-lightning-charge', 'Innovation', 'Find fresh ways to solve problems and create value for clients.'],
                ['bi-people', 'Collaboration', 'Grow faster by sharing knowledge and building with others.'],
                ['bi-bar-chart-line', 'Growth', 'Set meaningful goals and take consistent steps toward them.'],
                ['bi-award', 'Professionalism', 'Bring reliability, respect, and care to every project.'],
            ];
            foreach ($values as $value):
            ?>
                <div class="col-md-6 col-lg reveal-on-scroll"><article class="card value-card h-100"><div class="icon-box"><i class="bi <?= $value[0] ?>" aria-hidden="true"></i></div><h3><?= $value[1] ?></h3><p><?= $value[2] ?></p></article></div>
            <?php endforeach; ?>
        </div></div>
    </section>

    <section class="origin-section section-padding">
        <div class="container"><div class="row align-items-center g-5"><div class="col-lg-5 reveal-on-scroll"><div class="origin-mark"><i class="bi bi-chat-square-quote" aria-hidden="true"></i></div><p class="eyebrow eyebrow-dark">Why we started</p><h2 class="section-title">Talent should not be held back by access.</h2></div><div class="col-lg-7 reveal-on-scroll"><p class="section-copy">Many talented students have the drive and ability to succeed, but lack the guidance, infrastructure, clients, and professional support needed to get started. That gap can make a promising path feel unnecessarily difficult.</p><p class="section-copy mb-0">Student Freelancing Hub was created to close that gap. We bring the practical resources and human connections students need to turn their skills into confidence, experience, and opportunity.</p></div></div></div>
    </section>

    <section class="cta-section section-padding"><div class="container"><div class="cta-panel reveal-on-scroll"><div><p class="eyebrow eyebrow-dark">Start where you are</p><h2>Build your future with us.</h2><p>Bring your curiosity, your skills, and your next big idea. We will help you move it forward.</p></div><a class="btn btn-dark btn-lg" href="contact.php">Join the Hub <i class="bi bi-arrow-up-right ms-2" aria-hidden="true"></i></a></div></div></section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
