<?php
$page_title = 'Contact Us | Student Freelancing Hub';
require_once __DIR__ . '/db.php';

$form_values = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'subject' => '',
    'message' => '',
];
$form_errors = [];
$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form_values as $field => $value) {
        $form_values[$field] = trim($_POST[$field] ?? '');
    }

    if ($form_values['name'] === '') {
        $form_errors[] = 'Please enter your full name.';
    }
    if (!filter_var($form_values['email'], FILTER_VALIDATE_EMAIL)) {
        $form_errors[] = 'Please enter a valid email address.';
    }
    if ($form_values['phone'] === '') {
        $form_errors[] = 'Please enter your phone number.';
    }
    if ($form_values['subject'] === '') {
        $form_errors[] = 'Please enter a subject.';
    }
    if ($form_values['message'] === '') {
        $form_errors[] = 'Please enter your message.';
    }

    if (!$form_errors) {
        $statement = mysqli_prepare($connection, 'INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
        if ($statement) {
            mysqli_stmt_bind_param($statement, 'sssss', $form_values['name'], $form_values['email'], $form_values['phone'], $form_values['subject'], $form_values['message']);
            $message_sent = mysqli_stmt_execute($statement);
            if (!$message_sent) {
                $form_errors[] = 'Your message could not be saved. Please try again.';
            }
            mysqli_stmt_close($statement);
        } else {
            $form_errors[] = 'The form is temporarily unavailable. Please try again later.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="contact-page">
    <section class="page-banner">
        <div class="container text-center reveal-on-scroll">
            <p class="eyebrow">Let’s start a conversation</p>
            <h1>Contact Us</h1>
            <p>Have a question or an idea? We would love to hear from you.</p>
        </div>
    </section>

    <section class="section-padding contact-section">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5 reveal-on-scroll">
                    <p class="eyebrow eyebrow-dark">Get in touch</p>
                    <h2 class="section-title">Your next opportunity could start with a message.</h2>
                    <p class="section-copy">Reach out to learn more about our services, partnerships, or how Student Freelancing Hub can support your goals.</p>
                    <div class="contact-details mt-4">
                        <div class="contact-detail"><div class="contact-detail-icon"><i class="bi bi-envelope" aria-hidden="true"></i></div><div><strong>Email</strong><a href="mailto:hello@studentfreelancinghub.com">hello@studentfreelancinghub.com</a></div></div>
                        <div class="contact-detail"><div class="contact-detail-icon"><i class="bi bi-telephone" aria-hidden="true"></i></div><div><strong>Phone</strong><a href="tel:+15550123456">+1 (555) 012-3456</a></div></div>
                        <div class="contact-detail"><div class="contact-detail-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></div><div><strong>Address</strong><span>Student Innovation Center, Main Campus</span></div></div>
                        <div class="contact-detail"><div class="contact-detail-icon"><i class="bi bi-clock" aria-hidden="true"></i></div><div><strong>Working hours</strong><span>Monday - Friday, 9:00 AM - 5:00 PM</span></div></div>
                    </div>
                </div>

                <div class="col-lg-7 reveal-on-scroll">
                    <div class="contact-form-card">
                        <?php if ($message_sent): ?><div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-2" aria-hidden="true"></i>Your message has been sent successfully. We will get back to you soon.</div><?php endif; ?>
                        <?php if ($form_errors): ?><div class="alert alert-danger" role="alert"><strong>Please check the form:</strong><ul class="mb-0 mt-2"><?php foreach ($form_errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
                        <h2>Send us a message</h2>
                        <p class="form-intro">Fill in the form and our team will respond as soon as possible.</p>
                        <form method="post" class="needs-validation" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label" for="name">Full Name</label><input class="form-control" type="text" id="name" name="name" value="<?= htmlspecialchars($form_values['name']) ?>" required><div class="invalid-feedback">Please enter your full name.</div></div>
                                <div class="col-md-6"><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($form_values['email']) ?>" required><div class="invalid-feedback">Please enter a valid email address.</div></div>
                                <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" type="tel" id="phone" name="phone" value="<?= htmlspecialchars($form_values['phone']) ?>" required><div class="invalid-feedback">Please enter your phone number.</div></div>
                                <div class="col-md-6"><label class="form-label" for="subject">Subject</label><input class="form-control" type="text" id="subject" name="subject" value="<?= htmlspecialchars($form_values['subject']) ?>" required><div class="invalid-feedback">Please enter a subject.</div></div>
                                <div class="col-12"><label class="form-label" for="message">Message</label><textarea class="form-control" id="message" name="message" rows="6" required><?= htmlspecialchars($form_values['message']) ?></textarea><div class="invalid-feedback">Please enter your message.</div></div>
                                <div class="col-12"><button class="btn btn-accent btn-lg" type="submit">Send Message <i class="bi bi-send ms-2" aria-hidden="true"></i></button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
