<?php
require_once __DIR__ . '/includes/functions.php';
start_secure_session();

// Values kept after a server-side error (passwords are never kept).
$old = $_SESSION['old'] ?? [];
$val = fn(string $k): string => e($old[$k] ?? '');

$pageTitle = 'Scholarship Application';
require __DIR__ . '/includes/header.php';

/** Print one labelled input with its helper and error text. */
function field(string $name, string $label, string $type, string $value, string $attrs = '', string $help = ''): void
{ ?>
  <div class="field">
    <label for="<?= $name ?>"><?= $label ?> <span class="req" aria-hidden="true">*</span></label>
    <input id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>" value="<?= $value ?>" required
           aria-describedby="<?= $help ? "$name-help " : '' ?><?= $name ?>-error" <?= $attrs ?>>
    <?php if ($help): ?><small class="help" id="<?= $name ?>-help"><?= $help ?></small><?php endif; ?>
    <span class="error" id="<?= $name ?>-error" aria-live="polite"></span>
  </div>
<?php }
?>

<section id="home" class="hero">
  <div class="container hero-grid">
    <div class="hero-text">
      <p class="pill"><i class="fa-solid fa-star" aria-hidden="true"></i> Scholarships for determined students</p>
      <h1>Your Dreams Deserve <em>a Chance.</em></h1>
      <h2>Let Nothing Stop Your Education.</h2>
      <p>Discover scholarship opportunities, apply with confidence, and take one step closer to your future.</p>
      <div class="actions">
        <a class="btn btn-gold" href="#apply">Apply for Scholarship <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        <a class="btn btn-outline-light" href="#about">Learn More</a>
      </div>
    </div>
    <div class="hero-art">
      <div class="photo hero-main"><?= photo('hero', 1000, false) ?></div>
      <div class="photo hero-small"><?= photo('student', 400, false) ?></div>
      <div class="float-card"><i class="fa-solid fa-heart" aria-hidden="true"></i><span>Your financial situation should never stop you from achieving your dreams.</span></div>
    </div>
  </div>
</section>

<section id="about" class="section">
  <div class="container">
    <header class="section-head">
      <p class="eyebrow">Why ScholarEase</p>
      <h2>Education changes more than one life</h2>
      <p>A little support at the right time can keep a student in class, a family hopeful and a community moving forward.</p>
    </header>
    <div class="cards three">
      <?php foreach ([
          ['student', 'Every Dream Matters', 'Whether you want to be an engineer, a doctor or a teacher, your goal deserves a fair opportunity.'],
          ['family', 'Support That Changes Lives', 'Families give everything they can. A scholarship helps share the weight of fees and books.'],
          ['graduation', 'A Brighter Tomorrow', 'Today’s application can become tomorrow’s degree, first job and new beginning.'],
      ] as [$img, $title, $text]): ?>
      <article class="card photo-card reveal">
        <div class="photo"><?= photo($img, 600) ?></div>
        <h3><?= $title ?></h3>
        <p><?= $text ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="how" class="section cream">
  <div class="container">
    <header class="section-head">
      <p class="eyebrow">How it works</p>
      <h2>Four simple steps</h2>
    </header>
    <ol class="steps">
      <?php foreach ([
          ['fa-user-plus', 'Register', 'Enter your personal details and create a password.'],
          ['fa-file-pen', 'Complete Your Application', 'Add your study, family and income information.'],
          ['fa-shield-halved', 'Eligibility Verification', 'Our server checks every rule separately.'],
          ['fa-square-poll-vertical', 'View Your Result', 'See your result and the reason for each check.'],
      ] as [$icon, $title, $text]): ?>
      <li class="card reveal"><span class="icon"><i class="fa-solid <?= $icon ?>" aria-hidden="true"></i></span><h3><?= $title ?></h3><p><?= $text ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section id="eligibility" class="section">
  <div class="container split">
    <div class="photo tall reveal"><?= photo('campus', 800) ?></div>
    <div>
      <p class="eyebrow">Eligibility</p>
      <h2>Who can qualify?</h2>
      <p>You need to meet <strong>all three</strong> conditions:</p>
      <ul class="rules">
        <li><i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i><span>Annual family income of <strong>₹<?= format_rupees(MAX_FAMILY_INCOME) ?> or less</strong></span></li>
        <li><i class="fa-solid fa-chart-line" aria-hidden="true"></i><span>At least <strong><?= MIN_MARKS ?>%</strong> in your previous examination</span></li>
        <li><i class="fa-solid fa-users" aria-hidden="true"></i><span>Category: <strong><?= e(implode(', ', ELIGIBLE_CATEGORIES)) ?></strong></span></li>
      </ul>
      <p class="note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> These are demonstration rules for a college project, not official government scholarship rules.</p>
    </div>
  </div>
</section>

<section id="apply" class="section cream">
  <div class="container">
    <header class="section-head">
      <p class="eyebrow">Application form</p>
      <h2>Tell us about yourself</h2>
      <p>Fields marked <span class="req">*</span> are required.</p>
    </header>
    <noscript><p class="alert">Please enable JavaScript to load categories and use this form.</p></noscript>

    <div class="apply-grid">
      <aside class="progress-card" aria-label="Application progress">
        <div class="progress-top"><span>Completion</span><strong id="progress-percent">0%</strong></div>
        <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="Form completion">
          <div class="progress-fill"></div>
        </div>
        <p id="progress-message" aria-live="polite">Let's get started!</p>
      </aside>

      <form id="application-form" action="process.php" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <fieldset class="card">
          <legend><span>1</span> Personal Information</legend>
          <div class="grid">
            <?php
            field('full_name', 'Full name', 'text', $val('full_name'), 'maxlength="60" autocomplete="name" placeholder="As on your marks card"');
            field('email', 'Email address', 'email', $val('email'), 'maxlength="100" autocomplete="email" placeholder="name@example.com"');
            field('mobile', 'Mobile number', 'tel', $val('mobile'), 'maxlength="16" autocomplete="tel" placeholder="+91 98765 43210"');
            field('dob', 'Date of birth', 'date', $val('dob'), 'min="1900-01-01" max="' . date('Y-m-d') . '"');
            field('password', 'Password', 'password', '', 'maxlength="64" autocomplete="new-password"', 'At least 8 characters: capital, small letter, number and symbol.');
            field('confirm_password', 'Confirm password', 'password', '', 'maxlength="64" autocomplete="new-password"');
            ?>
          </div>
          <div class="field group" role="radiogroup" aria-labelledby="gender-label" aria-describedby="gender-error">
            <span class="label" id="gender-label">Gender <span class="req" aria-hidden="true">*</span></span>
            <div class="choices">
              <?php foreach (GENDERS as $g): ?>
              <label class="choice"><input type="radio" name="gender" value="<?= e($g) ?>" required <?= ($old['gender'] ?? '') === $g ? 'checked' : '' ?>> <?= e($g) ?></label>
              <?php endforeach; ?>
            </div>
            <span class="error" id="gender-error" aria-live="polite"></span>
          </div>
        </fieldset>

        <fieldset class="card">
          <legend><span>2</span> Academic Information</legend>
          <div class="grid">
            <div class="field">
              <label for="category">Scholarship category <span class="req" aria-hidden="true">*</span></label>
              <select id="category" name="category" required data-old="<?= $val('category') ?>" aria-describedby="category-status category-error">
                <option value="">Loading categories…</option>
              </select>
              <small class="help" id="category-status" aria-live="polite">Loading categories…</small>
              <button type="button" id="retry-categories" class="link-button" hidden>Try loading again</button>
              <span class="error" id="category-error" aria-live="polite"></span>
            </div>
            <div class="field">
              <label for="course">Course applying for <span class="req" aria-hidden="true">*</span></label>
              <select id="course" name="course" required aria-describedby="course-error">
                <option value="">Select a course</option>
                <?php foreach (COURSES as $c): ?>
                <option value="<?= e($c) ?>" <?= ($old['course'] ?? '') === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
              </select>
              <span class="error" id="course-error" aria-live="polite"></span>
            </div>
            <?php
            field('marks', 'Previous examination marks (%)', 'number', $val('marks'), 'min="0" max="100" step="0.01" placeholder="For example 78"');
            field('institution', 'Institution name', 'text', $val('institution'), 'maxlength="120" placeholder="Your school or college"');
            ?>
          </div>
        </fieldset>

        <fieldset class="card">
          <legend><span>3</span> Family and Financial Information</legend>
          <?php field('income', 'Annual family income (₹)', 'number', $val('income'), 'min="0" step="0.01" placeholder="180000"', 'Numbers only, without commas.'); ?>
          <div class="field group" role="group" aria-labelledby="documents-label" aria-describedby="documents-error">
            <span class="label" id="documents-label">Supporting documents available <span class="req" aria-hidden="true">*</span></span>
            <small class="help">Select at least one. No upload is needed.</small>
            <div class="choices">
              <?php foreach (DOCUMENTS as $key => $name): ?>
              <label class="choice"><input type="checkbox" name="documents[]" value="<?= $key ?>" <?= in_array($key, $old['documents'] ?? [], true) ? 'checked' : '' ?>> <?= $name ?></label>
              <?php endforeach; ?>
            </div>
            <span class="error" id="documents-error" aria-live="polite"></span>
          </div>
        </fieldset>

        <fieldset class="card">
          <legend><span>4</span> Declaration and Submission</legend>
          <div class="field">
            <label for="reason">Why do you need this scholarship? <span class="req" aria-hidden="true">*</span></label>
            <textarea id="reason" name="reason" rows="5" maxlength="<?= REASON_MAX ?>" required aria-describedby="reason-help reason-error" placeholder="Share your goals and how this support would help."><?= $val('reason') ?></textarea>
            <small class="help" id="reason-help">Minimum <?= REASON_MIN ?> characters. <span id="reason-count">0</span>/<?= REASON_MAX ?></small>
            <span class="error" id="reason-error" aria-live="polite"></span>
          </div>
          <div class="field group">
            <label class="choice wide"><input type="checkbox" id="declaration" name="declaration" value="yes" required aria-describedby="declaration-error"> I declare that the information above is true to the best of my knowledge. <span class="req" aria-hidden="true">*</span></label>
            <span class="error" id="declaration-error" aria-live="polite"></span>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Submit Application <i class="fa-solid fa-paper-plane" aria-hidden="true"></i></button>
        </fieldset>
      </form>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container">
    <h2>Your Future Starts With One Step.</h2>
    <p>It takes only a few minutes to check your eligibility.</p>
    <a class="btn btn-gold" href="#apply">Apply Now</a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php';
