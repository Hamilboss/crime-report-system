<?php
declare(strict_types=1);

$language = $_GET['lang'] ?? 'en';
$language = in_array($language, ['en', 'ha'], true) ? $language : 'en';
$translations = require __DIR__ . '/lang/' . $language . '.php';
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function t(string $key): string { global $translations; return $translations[$key] ?? $key; }
?>
<!doctype html>
<html lang="<?= e($language) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Nigerian Crime Reporting and Management System project demo.">
  <title><?= e(t('site_name')) ?> | <?= e(t('hero_title')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
  <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="site-header sticky-top">
  <nav class="navbar navbar-expand-lg container py-3" aria-label="Main navigation">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><span class="brand-mark"><i class="fa-solid fa-shield-halved"></i></span><span><strong>NCRMS</strong><small>Nigeria</small></span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
      <li class="nav-item"><a class="nav-link active" href="index.php"><?= e(t('home')) ?></a></li><li class="nav-item"><a class="nav-link" href="#about"><?= e(t('about')) ?></a></li>
      <li class="nav-item"><a class="nav-link" href="register.php"><?= e(t('report_crime')) ?></a></li><li class="nav-item"><a class="nav-link" href="login.php"><?= e(t('track_report')) ?></a></li>
      <li class="nav-item"><a class="nav-link" href="login.php"><?= e(t('login')) ?></a></li><li class="nav-item"><a class="btn btn-primary ms-lg-2" href="register.php"><?= e(t('register')) ?></a></li>
      <li class="nav-item dropdown ms-lg-2"><a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa-solid fa-language"></i> <?= strtoupper(e($language)) ?></a><ul class="dropdown-menu"><li><a class="dropdown-item" href="?lang=en">English</a></li><li><a class="dropdown-item" href="?lang=ha">Hausa</a></li></ul></li>
    </ul></div>
  </nav>
</header>
<main id="main-content">
  <section class="hero-section"><div class="container"><div class="row align-items-center g-5"><div class="col-lg-7"><p class="eyebrow"><i class="fa-solid fa-lock"></i> Secure community reporting</p><h1><?= e(t('hero_title')) ?></h1><p class="lead"><?= e(t('hero_subtitle')) ?></p><div class="d-flex flex-wrap gap-3 mt-4"><a class="btn btn-primary btn-lg" href="register.php"><i class="fa-solid fa-file-shield me-2"></i><?= e(t('report_a_crime')) ?></a><a class="btn btn-outline-light btn-lg" href="login.php"><i class="fa-solid fa-magnifying-glass me-2"></i><?= e(t('track_a_report')) ?></a></div></div><div class="col-lg-5"><div class="hero-card"><i class="fa-solid fa-people-group"></i><h2>Built around people</h2><p>A clear, structured foundation for responsible incident reporting and case management.</p></div></div></div></div></section>
  <section class="py-5" id="about"><div class="container"><div class="section-heading text-center"><p class="eyebrow text-primary">NCRMS foundation</p><h2><?= e(t('features_title')) ?></h2><p>Designed for a secure, accessible, and accountable public-service experience.</p></div><div class="row g-4 mt-1">
<?php $features = [['fa-shield-halved','Secure Crime Reporting','A structured starting point for safely recording incident reports.'],['fa-route','Report Tracking','A future-ready path for checking the progress of submitted reports.'],['fa-file-arrow-up','Evidence Submission','A dedicated, controlled evidence area is planned for later development.'],['fa-clipboard-check','Investigation Updates','Designed to support clear progress updates when case workflows are added.'],['fa-triangle-exclamation','Emergency Alerts','A foundation for responsible emergency-alert capabilities.']]; foreach ($features as [$icon, $title, $description]): ?>
  <div class="col-sm-6 col-lg"><article class="feature-card h-100"><span class="feature-icon"><i class="fa-solid <?= e($icon) ?>"></i></span><h3><?= e($title) ?></h3><p><?= e($description) ?></p></article></div>
<?php endforeach; ?>
  </div></div></section>
  <section class="disclaimer-section"><div class="container"><div class="alert alert-warning mb-0" role="note"><i class="fa-solid fa-circle-info me-2"></i><strong>Disclaimer:</strong> <?= e(t('disclaimer')) ?></div></div></section>
</main>
<footer class="site-footer"><div class="container d-flex flex-column flex-md-row justify-content-between gap-2"><span>&copy; <?= date('Y') ?> NCRMS. Project foundation.</span><span>Privacy-first by design</span></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script><script src="public/js/app.js"></script>
</body></html>
