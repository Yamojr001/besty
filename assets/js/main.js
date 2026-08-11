/* =====================================================================
   assets/js/main.js
   Public-facing client logic: report form validation, image preview,
   AJAX submit, and the tracking lookup.
   ===================================================================== */
(function () {
  "use strict";

  const BASE = window.ODRMS_BASE || "";

  /* ---------------------------------------------------------------
     Image preview before upload (with count + size guard)
     --------------------------------------------------------------- */
  const imageInput = document.getElementById("images");
  const previewGrid = document.getElementById("previewGrid");
  const MAX_FILES = 5;
  const MAX_BYTES = 3 * 1024 * 1024;

  if (imageInput && previewGrid) {
    imageInput.addEventListener("change", function () {
      previewGrid.innerHTML = "";
      const files = Array.from(imageInput.files);

      if (files.length > MAX_FILES) {
        alert("You can upload at most " + MAX_FILES + " images.");
        imageInput.value = "";
        return;
      }

      files.forEach(function (file) {
        if (!file.type.startsWith("image/")) return;
        if (file.size > MAX_BYTES) {
          alert('"' + file.name + '" is larger than 3 MB and will be rejected.');
          return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
          const img = document.createElement("img");
          img.src = e.target.result;
          img.className = "thumb";
          img.alt = file.name;
          previewGrid.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  }

  /* ---------------------------------------------------------------
     Report form: client-side validation + AJAX submission
     --------------------------------------------------------------- */
  const reportForm = document.getElementById("reportForm");
  if (reportForm) {
    reportForm.addEventListener("submit", async function (event) {
      event.preventDefault();
      event.stopPropagation();

      if (!reportForm.checkValidity()) {
        reportForm.classList.add("was-validated");
        return;
      }

      const submitBtn = document.getElementById("submitBtn");
      const alertBox = document.getElementById("formAlert");
      submitBtn.disabled = true;
      submitBtn.innerHTML =
        '<span class="spinner-border spinner-border-sm"></span> Submitting...';

      try {
        const formData = new FormData(reportForm);
        const res = await fetch(BASE + "/api/submit_report.php", {
          method: "POST",
          body: formData,
        });
        const data = await res.json();

        if (data.ok) {
          // Show success panel with reference code
          const success = document.getElementById("successPanel");
          document.getElementById("refCode").textContent = data.reference_code;
          reportForm.classList.add("d-none");
          success.classList.remove("d-none");
          window.scrollTo({ top: 0, behavior: "smooth" });
        } else {
          alertBox.className = "alert alert-danger";
          alertBox.textContent = data.error || "Something went wrong.";
          alertBox.classList.remove("d-none");
        }
      } catch (err) {
        alertBox.className = "alert alert-danger";
        alertBox.textContent = "Network error. Please try again.";
        alertBox.classList.remove("d-none");
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML =
          '<i class="bi bi-send-fill"></i> Submit Report';
      }
    });
  }

  /* ---------------------------------------------------------------
     Tracking page: look up status by reference code (AJAX)
     --------------------------------------------------------------- */
  const trackForm = document.getElementById("trackForm");
  if (trackForm) {
    trackForm.addEventListener("submit", async function (event) {
      event.preventDefault();
      const codeInput = document.getElementById("refInput");
      const resultBox = document.getElementById("trackResult");
      const code = codeInput.value.trim();

      if (!code) {
        codeInput.focus();
        return;
      }

      resultBox.innerHTML =
        '<div class="text-center py-4"><span class="spinner-border text-danger"></span></div>';

      try {
        const res = await fetch(
          BASE + "/api/track.php?code=" + encodeURIComponent(code)
        );
        const data = await res.json();

        if (!data.ok) {
          resultBox.innerHTML =
            '<div class="alert alert-warning mb-0"><i class="bi bi-exclamation-circle"></i> ' +
            (data.error || "No report found for that reference code.") +
            "</div>";
          return;
        }

        const r = data.report;
        resultBox.innerHTML = `
          <div class="card card-fs">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                  <div class="text-muted small">Reference Code</div>
                  <h4 class="mb-0">${r.reference_code}</h4>
                </div>
                <span class="badge-status ${r.status_class}">${r.status_label}</span>
              </div>
              <hr>
              <dl class="row mb-0">
                <dt class="col-sm-4">Incident Type</dt><dd class="col-sm-8">${r.type_label}</dd>
                <dt class="col-sm-4">Location</dt><dd class="col-sm-8">${r.location}</dd>
                <dt class="col-sm-4">Reported On</dt><dd class="col-sm-8">${r.created_at}</dd>
                <dt class="col-sm-4">Latest Note</dt><dd class="col-sm-8">${r.latest_note || "<em>No updates yet.</em>"}</dd>
              </dl>
            </div>
          </div>`;
      } catch (err) {
        resultBox.innerHTML =
          '<div class="alert alert-danger mb-0">Network error. Please try again.</div>';
      }
    });
  }
})();
