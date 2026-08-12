<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$pageTitle = 'Thank You | Dr. Harikrishnan Cardiology';
include 'includes/site-paths.php';
include 'includes/header.php';
?>

<main>
    <section class="thank-you-section">
        <div class="container">
            <div class="thank-you-content">
                <div class="thank-you-head">
                    <h1>Thank You</h1>
                </div>
                <h2 class="thank-you-heading">Thanks for your confirmation</h2>
                <p class="thank-you-subtitle">Thanks for submitting your details. You should receive a confirmation email soon.</p>
                <a class="btn-thank-you" href="<?php echo htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8'); ?>">GO TO HOME</a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
