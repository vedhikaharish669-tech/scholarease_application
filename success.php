<?php
require_once __DIR__ . '/includes/functions.php';
start_secure_session();
header('Cache-Control: no-store');

// The result comes only from this visitor's session, never from the URL.
$result = $_SESSION['result'] ?? null;
if (!$result || time() - $result['time'] > RESULT_TIMEOUT) {
    unset($_SESSION['result']);
    fail('There is no active application to show. Please complete the form to see your result.');
}

$d        = $result['data'];
$eligible = $result['eligible'];
$failed   = array_filter($result['checks'], fn($c) => !$c['passed']);

$pageTitle = 'Your Result';
require __DIR__ . '/includes/header.php';
?>
<section class="section cream">
  <div class="container narrow">
    <div class="card result <?= $eligible ? 'is-pass' : 'is-fail' ?>">
      <span class="result-icon"><i class="fa-solid <?= $eligible ? 'fa-check' : 'fa-hand-holding-heart' ?>" aria-hidden="true"></i></span>
      <h1><?= $eligible ? 'Congratulations! You Meet the Eligibility Criteria.' : 'Thank you for applying. You do not meet all the criteria this time.' ?></h1>
      <p><?= $eligible
            ? 'Meeting the criteria does not guarantee a final scholarship award. Documents would still need to be verified.'
            : 'This result covers only this scholarship. It says nothing about your ability or your future.' ?></p>
      <p class="app-id">Application ID: <strong><?= e($result['id']) ?></strong></p>
    </div>

    <?php if (!$eligible): ?>
    <div class="card">
      <h2>What was not satisfied</h2>
      <ul class="reasons">
        <?php foreach ($failed as $c): ?>
        <li><strong><?= e($c['label']) ?>:</strong> <?= e($c['why']) ?> (Yours: <?= e($c['value']) ?>. <?= e($c['rule']) ?>.)</li>
        <?php endforeach; ?>
      </ul>
      <p>Do look at other options: government scholarship portals, your college scholarship office and trusts in your area may have different criteria.</p>
    </div>
    <?php endif; ?>

    <div class="card">
      <h2>Eligibility checks</h2>
      <ul class="checks">
        <?php foreach ($result['checks'] as $c): ?>
        <li class="<?= $c['passed'] ? 'pass' : 'fail' ?>">
          <i class="fa-solid <?= $c['passed'] ? 'fa-circle-check' : 'fa-circle-xmark' ?>" aria-hidden="true"></i>
          <div><strong><?= e($c['label']) ?></strong><span><?= e($c['rule']) ?> · Yours: <?= e($c['value']) ?></span></div>
          <b><?= $c['passed'] ? 'Met' : 'Not met' ?></b>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="card">
      <h2>Submitted details</h2>
      <dl class="details">
        <?php foreach ([
            'Name'          => $d['full_name'],
            'Email'         => $d['email'],
            'Course'        => $d['course'],
            'Institution'   => $d['institution'],
            'Category'      => $d['category'],
            'Marks'         => $d['marks'] . '%',
            'Family income' => '₹' . format_rupees((float) $d['income']),
        ] as $label => $value): ?>
        <div><dt><?= $label ?></dt><dd><?= e($value) ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </div>

    <div class="actions center">
      <a class="btn btn-primary" href="index.php">Back to Home</a>
      <button type="button" class="btn btn-outline" id="print-result"><i class="fa-solid fa-print" aria-hidden="true"></i> Print</button>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php';
