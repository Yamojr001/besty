<?php
/**
 * track.php — Public report tracking page
 * User enters a reference code; status is fetched via api/track.php (AJAX).
 */
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Track a Report — FUD Fire Service';
$active = 'track';
require __DIR__ . '/includes/header.php';
?>
<script>window.ODRMS_BASE = "<?= BASE_URL ?>";</script>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="text-center mb-4">
          <h1 class="text-balance">Track Your Report</h1>
          <p class="text-muted">Enter the reference code you received when you filed your report.</p>
        </div>

        <div class="card card-fs mb-4">
          <div class="card-body p-4">
            <form id="trackForm" class="row g-2">
              <div class="col-sm-8">
                <label for="refInput" class="visually-hidden">Reference Code</label>
                <input type="text" class="form-control form-control-lg text-uppercase" id="refInput" placeholder="e.g. ODR-7F3K9A" autocomplete="off">
              </div>
              <div class="col-sm-4 d-grid">
                <button type="submit" class="btn btn-fs btn-lg"><i class="bi bi-search"></i> Check Status</button>
              </div>
            </form>
          </div>
        </div>

        <div id="trackResult"></div>

        <p class="text-center text-muted small mt-4">
          Lost your code? Call the fire service desk at <strong><?= e(EMERGENCY_HOTLINE) ?></strong>.
        </p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
