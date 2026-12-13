<?php
require_once __DIR__ . '/../config/db.php';
$current = basename($_SERVER['PHP_SELF'], '.php');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? 'NorthPoint Property Recovery — Restoration, Remediation & Reconstruction in Ontario') ?></title>
<meta name="description" content="24/7 property restoration across Ontario. Water, fire, mould, sewage, storm damage — one team from emergency mitigation to finished reconstruction.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="np-navbar navbar navbar-expand-lg fixed-top" id="mainNav">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <svg width="30" height="30" viewBox="0 0 30 30" fill="none" aria-hidden="true">
        <rect x="1" y="1" width="28" height="28" rx="7" stroke="currentColor" stroke-width="1.8"/>
        <path d="M15 6.5 L19.5 20.5 L15 17 L10.5 20.5 Z" fill="currentColor"/>
      </svg>
      <span class="np-wordmark">NorthPoint<small>Property Recovery</small></span>
    </a>
    <button class="navbar-toggler np-burger" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <span></span><span></span><span></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto np-nav-links">
        <li class="nav-item"><a class="nav-link" href="index.php#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#process">Process</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#stories">Stories</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#commercial">Commercial</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3">
        <a class="np-phone d-none d-lg-flex" href="tel:18005550199">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l1.5 4.5-2.2 1.6a13 13 0 0 0 5.6 5.6l1.6-2.2L20 15v4a1.5 1.5 0 0 1-1.7 1.5C10.5 19.6 4.4 13.5 3.5 5.7A1.5 1.5 0 0 1 5 4z"/></svg>
          1-800-555-0199
        </a>
        <a class="btn np-btn-solid btn-sm px-3" href="index.php#emergency">Emergency assistance</a>
      </div>
    </div>
  </div>
</nav>
