<?php
session_start();

$current_email = strtolower(trim($_SESSION['userEmail'] ?? $_SESSION['email'] ?? ''));
$current_name  = trim($_SESSION['username'] ?? '');

$is_admin = (
    ($current_email === 'admin1@gmail.com' || $current_email === 'admin2@gmail.com')
    && strtolower($current_name) === 'admin'
);

$contact_status = '';
$contact_feedback = '';

if (isset($_GET['sent']) && $_GET['sent'] === '1') {
    $contact_status = 'success';
    $contact_feedback = 'Thank you! Your message has been sent.';
} elseif (isset($_GET['error']) && $_GET['error'] === '1') {
    $contact_status = 'error';
    $contact_feedback = 'Please fill out all fields correctly and try again.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ScaleUp | Connect Ideas to Opportunity</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php">Scale<span>Up</span></a>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="index.php#about">About</a>
      <a href="index.php#opportunities">Opportunities</a>
      <a href="listings.php">Listings</a>
      <a href="index.php#contact">Contact</a>
      <a class="nav-button" href="profile.php">My Dashboard</a>
    </nav>
  </header>

  <main>
    <section class="hero">
      <div class="hero-content">
        <p class="eyebrow">IDEAS GROW HERE</p>
        <h1>Turn great ideas into <span>real opportunities.</span></h1>
        <p class="hero-copy">ScaleUp connects idea owners, investors, and manufacturers in one ecosystem to help bring innovative products to life.</p>
        <a class="button button-primary" href="#opportunities">Get Started</a>
      </div>
      <div class="hero-art" aria-hidden="true">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="hero-symbol">S<span>+</span></div>
        <div class="floating-card card-idea">💡 <b>Ideas</b></div>
        <div class="floating-card card-invest">📈 <b>Investment</b></div>
        <div class="floating-card card-build">🏭 <b>Production</b></div>
      </div>
    </section>

    <section class="section" id="opportunities">
      <div class="section-heading">
        <p class="eyebrow">JOIN THE ECOSYSTEM</p>
        <h2>Choose your role</h2>
        <p>Start by selecting how you want to participate in ScaleUp.</p>
      </div>
      <div class="role-grid">
        <article class="role-card"><div class="role-icon">💡</div><h3>Idea Owner</h3><p>Share your idea and find the right partners to develop it.</p><a href="page1.php" class="text-link">Submit an idea →</a></article>
        <article class="role-card"><div class="role-icon">💰</div><h3>Investor</h3><p>Discover promising ideas and define your investment interests.</p><a href="page3.php" class="text-link">Join as investor →</a></article>
        <article class="role-card"><div class="role-icon">🏭</div><h3>Factory Owner</h3><p>Showcase your manufacturing capabilities and connect with projects.</p><a href="page2.php" class="text-link">Join as manufacturer →</a></article>
      </div>
    </section>

    <section class="section about-section" id="about">
      <div class="section-heading"><p class="eyebrow">ABOUT SCALEUP</p><h2>Innovation works better together.</h2></div>
      <div class="info-grid">
        <article><h3>Who We Are</h3><p>ScaleUp is a platform that connects innovators, investors, and manufacturers in one ecosystem. We help transform great ideas into successful products by creating opportunities for funding, production, and business growth.</p></article>
        <article><h3>Our Mission</h3><p>To support innovators by connecting them with investors and manufacturers, making it easier to bring ideas to life and create successful business opportunities.</p></article>
        <article><h3>Why Choose ScaleUp</h3><ul><li>Connect with potential partners.</li><li>Explore innovative business opportunities.</li><li>Simplify collaboration between all parties.</li><li>Support business growth and commercialization.</li></ul></article>
      </div>
    </section>

    <section class="contact-section" id="contact">
      <?php if ($is_admin): ?>
        <div>
          <p class="eyebrow">ADMIN PANEL</p>
          <h2>Incoming Messages</h2>
          <p>Review messages sent by users through the contact form.</p>
        </div>
        <div>
          <a class="button button-light" href="admin_messages.php">View User Messages →</a>
        </div>
      <?php else: ?>
        <div><p class="eyebrow">LET'S CONNECT</p><h2>Have a question?</h2><p>Send us a message and our team will get back to you.</p></div>
        <form id="contact-form-php" class="contact-form" action="contact_form.php" method="post" novalidate>
          <label for="contact-name">Name</label><input id="contact-name" name="name" type="text" placeholder="Your name" required>
          <label for="contact-email">Email</label><input id="contact-email" name="email" type="email" placeholder="name@example.com" required>
          <label for="contact-message">Message</label><textarea id="contact-message" name="message" rows="3" placeholder="How can we help?" required></textarea>
          <button class="button button-light" type="submit">Send Message</button>
          <p class="form-message <?php echo htmlspecialchars($contact_status, ENT_QUOTES, 'UTF-8'); ?>" id="contact-feedback" role="status"><?php echo htmlspecialchars($contact_feedback, ENT_QUOTES, 'UTF-8'); ?></p>
        </form>
      <?php endif; ?>
    </section>
  </main>
  <footer class="site-footer"><a class="brand brand-footer" href="index.php">Scale<span>Up</span></a><p>Connecting ideas, investment, and manufacturing.</p><span>© 2026 ScaleUp</span></footer>
</body>
</html>