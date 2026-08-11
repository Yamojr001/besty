<?php
/**
 * report.php — Public incident report form
 * Client-side validation + image preview handled by assets/js/main.js.
 * Submission is via AJAX to api/submit_report.php.
 */
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Report an Incident — FUD Fire Service';
$active = 'report';

// Campus locations (dropdown). Extend as needed.
$locations = [
    'Male Hostel Block A', 'Male Hostel Block B', 'Male Hostel Block C',
    'Female Hostel Block A', 'Female Hostel Block B',
    'Central Cafeteria', 'Faculty of Science', 'Faculty of Arts',
    'Faculty of Computing', 'Central Library', 'Administrative Block',
    'Senate Building', 'Sports Complex', 'Staff Quarters',
    'Main Gate', 'Generator House', 'Laboratory Complex', 'Other',
];

require __DIR__ . '/includes/header.php';
?>
<script>window.ODRMS_BASE = "<?= BASE_URL ?>";</script>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">

        <div class="text-center mb-4">
          <h1 class="text-balance">Report an Incident</h1>
          <p class="text-muted">Provide as much detail as possible. Fields marked <span class="text-danger">*</span> are required.</p>
        </div>

        <!-- SUCCESS PANEL (hidden until submit succeeds) -->
        <div id="successPanel" class="card card-fs d-none">
          <div class="card-body text-center py-5">
            <div class="feature-icon mx-auto" style="width:64px;height:64px;font-size:2rem;background:rgba(47,158,68,.14);color:#2f9e44;">
              <i class="bi bi-check-lg"></i>
            </div>
            <h3 class="mt-3">Report Submitted Successfully</h3>
            <p class="text-muted mb-3">Please save your tracking reference code:</p>
            <div class="display-6 fw-bold text-danger mb-4" id="refCode">—</div>
            <p class="text-muted">Use this code on the <a href="<?= BASE_URL ?>/track.php">Track Report</a> page to check the status.</p>
            <div class="d-flex justify-content-center gap-2 mt-3">
              <a href="<?= BASE_URL ?>/track.php" class="btn btn-fs"><i class="bi bi-search"></i> Track This Report</a>
              <a href="<?= BASE_URL ?>/report.php" class="btn btn-outline-fs">File Another Report</a>
            </div>
          </div>
        </div>

        <!-- REPORT FORM -->
        <div class="card card-fs">
          <div class="card-body p-4 p-md-5">
            <div id="formAlert" class="alert d-none" role="alert"></div>

            <form id="reportForm" class="needs-validation" novalidate enctype="multipart/form-data">

              <h5 class="mb-3"><i class="bi bi-person-badge text-danger"></i> Reporter Details</h5>
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label for="reporter_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="reporter_name" name="reporter_name" required maxlength="120">
                  <div class="invalid-feedback">Please enter your name.</div>
                </div>
                <div class="col-md-6">
                  <label for="matric_or_staff_no" class="form-label">Matric / Staff No.</label>
                  <input type="text" class="form-control" id="matric_or_staff_no" name="matric_or_staff_no" maxlength="60">
                </div>
                <div class="col-md-6">
                  <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                  <input type="tel" class="form-control" id="phone" name="phone" required pattern="[0-9+\s-]{7,20}" maxlength="30">
                  <div class="invalid-feedback">Enter a valid phone number.</div>
                </div>
                <div class="col-md-6">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email" maxlength="160">
                  <div class="invalid-feedback">Enter a valid email address.</div>
                </div>
              </div>

              <h5 class="mb-3"><i class="bi bi-exclamation-diamond text-danger"></i> Incident Details</h5>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="incident_type" class="form-label">Incident Type <span class="text-danger">*</span></label>
                  <select class="form-select" id="incident_type" name="incident_type" required>
                    <option value="">Select type…</option>
                    <option value="fire">Fire</option>
                    <option value="flood">Flood</option>
                    <option value="gas_leak">Gas Leak</option>
                    <option value="building_collapse">Building Collapse</option>
                    <option value="accident">Accident</option>
                    <option value="other">Other</option>
                  </select>
                  <div class="invalid-feedback">Please choose an incident type.</div>
                </div>
                <div class="col-md-6">
                  <label for="location" class="form-label">Location on Campus <span class="text-danger">*</span></label>
                  <select class="form-select" id="location" name="location" required>
                    <option value="">Select location…</option>
                    <?php foreach ($locations as $loc): ?>
                      <option value="<?= e($loc) ?>"><?= e($loc) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback">Please choose a location.</div>
                </div>
                <div class="col-md-6">
                  <label for="incident_datetime" class="form-label">Date &amp; Time of Incident <span class="text-danger">*</span></label>
                  <input type="datetime-local" class="form-control" id="incident_datetime" name="incident_datetime" required max="<?= date('Y-m-d\TH:i') ?>">
                  <div class="invalid-feedback">Please provide when it happened.</div>
                </div>
                <div class="col-12">
                  <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                  <textarea class="form-control" id="description" name="description" rows="4" required minlength="10" maxlength="2000" placeholder="Describe what happened, severity, injuries, spread, etc."></textarea>
                  <div class="invalid-feedback">Please describe the incident (at least 10 characters).</div>
                </div>

                <div class="col-12">
                  <label for="images" class="form-label">Photo Evidence <span class="text-muted small">(up to 5 images, max 3 MB each — JPG/PNG/WEBP)</span></label>
                  <input type="file" class="form-control" id="images" name="images[]" accept="image/png,image/jpeg,image/webp" multiple>
                  <div id="previewGrid" class="preview-grid mt-3"></div>
                </div>
              </div>

              <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-fs btn-lg" id="submitBtn"><i class="bi bi-send-fill"></i> Submit Report</button>
                <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline-secondary btn-lg">Cancel</a>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
