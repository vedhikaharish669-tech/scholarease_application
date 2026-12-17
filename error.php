<?php
require_once __DIR__ . '/includes/functions.php';
start_secure_session();
header('Cache-Control: no-store');

$error = $_SESSION['error'] ?? ['message' => 'Something went wrong. Please try again.', 'errors' => []];
unset($_SESSION['error']);

$pageTitle = 'Please check your application';
require __DIR__ . '/includes/header.php';
?>
<section class="section cream">
  <div class="container narrow">
    <div class="card result is-fail">
      <span class="result-icon"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
      <h1>We could not process that</h1>
      <p><?= e($error['message']) ?></p>
      <?php if ($error['errors']): ?>
      <ul class="reasons">
        <?php foreach ($error['errors'] as $field => $message): ?>
        <li><strong><?= e(ucfirst(str_replace('_', ' ', $field))) ?>:</strong> <?= e($message) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php endif; ?>
      <a class="btn btn-primary" href="index.php#apply">Return to the form</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php';
