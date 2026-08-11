<?php
/**
 * admin/includes/admin_footer.php — closes the admin shell + scripts.
 */
?>
    </div><!-- /.p-3 -->
  </div><!-- /main column -->
</div><!-- /.d-flex -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($includeCharts)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<?php endif; ?>
<script src="<?= BASE_URL ?>/assets/js/dashboard.js"></script>
</body>
</html>
