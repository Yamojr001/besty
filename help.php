<?php
/**
 * help.php — User manual / help page
 */
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Help & User Manual — FUD Fire Service';
$active = 'help';
require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="text-center mb-5">
          <h1 class="text-balance">Help &amp; User Manual</h1>
          <p class="text-muted">Everything you need to know to use the ODRMS effectively.</p>
        </div>

        <!-- Emergency callout -->
        <div class="alert alert-danger d-flex align-items-center gap-3">
          <i class="bi bi-telephone-fill fs-3"></i>
          <div>
            <strong>Life-threatening emergency?</strong> Call <strong><?= e(EMERGENCY_HOTLINE) ?></strong> immediately and evacuate before filing an online report.
          </div>
        </div>

        <div class="accordion mt-4" id="helpAccordion">
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                How do I report an incident?
              </button>
            </h2>
            <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
              <div class="accordion-body">
                Go to <a href="<?= BASE_URL ?>/report.php">Report an Incident</a>, fill in your details and the incident details,
                optionally attach up to 5 photos, and submit. You&apos;ll receive a unique reference code.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                How do I check the status of my report?
              </button>
            </h2>
            <div id="q2" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
              <div class="accordion-body">
                Visit the <a href="<?= BASE_URL ?>/track.php">Track Report</a> page and enter your reference code.
                Statuses are: <span class="badge-status badge-pending">Pending</span>,
                <span class="badge-status badge-progress">In Progress</span>, and
                <span class="badge-status badge-resolved">Resolved</span>.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                What incident types can I report?
              </button>
            </h2>
            <div id="q3" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
              <div class="accordion-body">
                Fire, Flood, Gas Leak, Building Collapse, Accident, and Other hazards on campus.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4">
                Do I need an account to report?
              </button>
            </h2>
            <div id="q4" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
              <div class="accordion-body">
                No. Reporting is open to all students and staff without login. Only fire officers require accounts to manage reports.
              </div>
            </div>
          </div>
        </div>

        <div class="card card-fs mt-5">
          <div class="card-body p-4">
            <h5><i class="bi bi-shield-check text-danger"></i> Safety Reminders</h5>
            <ul class="mb-0">
              <li>Always evacuate to a safe assembly point before reporting.</li>
              <li>Never use elevators during a fire — use the stairs.</li>
              <li>For gas leaks, do not switch electrical devices on or off.</li>
              <li>Keep exits and corridors clear at all times.</li>
            </ul>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
