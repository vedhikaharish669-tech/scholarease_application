<?php /* Shared top of every page. Set $pageTitle before including. */
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="ScholarEase - a demonstration scholarship application portal.">
  <title><?= e($pageTitle) ?> | ScholarEase</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
 <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
  <nav class="container nav" aria-label="Main">
    <a class="logo" href="index.php"><span class="logo-mark"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span><span>Scholar<b>Ease</b></span></a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-menu" aria-label="Open menu"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
    <ul id="nav-menu" class="nav-menu">
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#about">About</a></li>
      <li><a href="index.php#eligibility">Eligibility</a></li>
      <li><a href="index.php#how">How It Works</a></li>
      <li><a class="btn btn-gold btn-small" href="index.php#apply">Apply Now</a></li>
    </ul>
  </nav>
</header>
<main id="main">
