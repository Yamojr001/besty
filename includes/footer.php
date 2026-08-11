<?php
/**
 * includes/footer.php
 * -------------------
 * Shared footer + closing scripts for public pages.
 */
?>
  </main>
  <footer class="odrms-footer">
    <div class="container">
      <div class="row gy-4">
        <div class="col-md-5">
          <h5 class="d-flex align-items-center gap-2"><i class="bi bi-fire"></i> FUD Fire Service ODRMS</h5>
          <p class="mb-1">Online Disaster Report Management System for the Fire Service Department, Federal University Dutse.</p>
          <p class="mb-0"><i class="bi bi-telephone-fill"></i> Emergency: <strong><?= e(EMERGENCY_HOTLINE) ?></strong></p>
        </div>
        <div class="col-6 col-md-3">
          <h6>Quick Links</h6>
          <ul class="list-unstyled footer-links">
            <li><a href="./report.php">Report an Incident</a></li>
            <li><a href="./track.php">Track a Report</a></li>
            <li><a href="./help.php">User Manual</a></li>
            <li><a href="./admin/login.php">Officer Login</a></li>
          </ul>
        </div>
        <div class="col-6 col-md-4">
          <h6>Safety Tips</h6>
          <ul class="list-unstyled footer-links">
            <li>Evacuate first, report second.</li>
            <li>Do not use lifts during a fire.</li>
            <li>Report gas leaks — do not switch anything on/off.</li>
          </ul>
        </div>
      </div>
      <hr class="footer-divider">
      <p class="text-center mb-0 small">&copy; <?= date('Y') ?> Federal University Dutse Fire Service Department. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
