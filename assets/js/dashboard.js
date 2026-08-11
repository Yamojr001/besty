/* =====================================================================
   assets/js/dashboard.js
   Admin dashboard: AJAX filtering/search of the reports table, plus the
   status-update modal handler on the report detail page.
   ===================================================================== */
(function () {
  "use strict";
  const BASE = window.ODRMS_BASE || "";

  /* ---------------------------------------------------------------
     Dashboard reports table (only runs where #reportsBody exists)
     --------------------------------------------------------------- */
  const reportsBody = document.getElementById("reportsBody");
  const filterForm = document.getElementById("filterForm");

  function rowTemplate(r) {
    const officer = r.officer_name
      ? r.officer_name
      : '<span class="text-muted">Unassigned</span>';
    const cam = r.image_count
      ? ` <i class="bi bi-camera-fill text-muted" title="${r.image_count} photo(s)"></i>`
      : "";
    return `
      <tr data-href="${BASE}/admin/report_detail.php?id=${r.id}">
        <td class="fw-semibold">${r.reference_code}${cam}</td>
        <td>${r.type_label}</td>
        <td>${r.location}</td>
        <td>${r.reporter_name}</td>
        <td class="small">${r.incident_datetime}</td>
        <td class="small">${officer}</td>
        <td><span class="badge-status ${r.status_class}">${r.status_label}</span></td>
        <td class="text-end"><i class="bi bi-chevron-right text-muted"></i></td>
      </tr>`;
  }

  async function loadReports() {
    if (!reportsBody) return;
    reportsBody.innerHTML =
      '<tr><td colspan="8" class="text-center py-5"><span class="spinner-border text-danger"></span></td></tr>';

    const params = new URLSearchParams(new FormData(filterForm));
    try {
      const res = await fetch(BASE + "/api/get_reports.php?" + params.toString());
      const data = await res.json();
      const countEl = document.getElementById("resultCount");

      if (!data.ok) {
        reportsBody.innerHTML =
          '<tr><td colspan="8" class="text-center text-danger py-4">Failed to load reports.</td></tr>';
        return;
      }
      if (countEl) countEl.textContent = data.count + " report(s)";

      if (data.reports.length === 0) {
        reportsBody.innerHTML =
          '<tr><td colspan="8" class="text-center text-muted py-5">No reports match your filters.</td></tr>';
        return;
      }
      reportsBody.innerHTML = data.reports.map(rowTemplate).join("");

      // Make rows clickable
      reportsBody.querySelectorAll("tr[data-href]").forEach(function (tr) {
        tr.addEventListener("click", function () {
          window.location.href = tr.getAttribute("data-href");
        });
      });
    } catch (err) {
      reportsBody.innerHTML =
        '<tr><td colspan="8" class="text-center text-danger py-4">Network error.</td></tr>';
    }
  }

  if (filterForm && reportsBody) {
    // Initial load
    loadReports();

    // Apply filters
    filterForm.addEventListener("submit", function (e) {
      e.preventDefault();
      loadReports();
    });

    // Live search (debounced)
    let t;
    filterForm.addEventListener("input", function (e) {
      if (e.target.name === "search") {
        clearTimeout(t);
        t = setTimeout(loadReports, 350);
      }
    });

    // Reset
    const resetBtn = document.getElementById("resetFilters");
    if (resetBtn) {
      resetBtn.addEventListener("click", function () {
        setTimeout(loadReports, 0);
      });
    }
  }

  /* ---------------------------------------------------------------
     Report detail: status update form (AJAX)
     --------------------------------------------------------------- */
  const statusForm = document.getElementById("statusForm");
  if (statusForm) {
    statusForm.addEventListener("submit", async function (e) {
      e.preventDefault();
      const btn = document.getElementById("statusSaveBtn");
      const alertBox = document.getElementById("statusAlert");
      btn.disabled = true;
      btn.innerHTML =
        '<span class="spinner-border spinner-border-sm"></span> Saving...';

      try {
        const res = await fetch(BASE + "/api/update_status.php", {
          method: "POST",
          body: new FormData(statusForm),
        });
        const data = await res.json();
        alertBox.classList.remove("d-none", "alert-success", "alert-danger");

        if (data.ok) {
          alertBox.classList.add("alert-success");
          alertBox.textContent = "Report updated. Reloading…";
          setTimeout(function () {
            window.location.reload();
          }, 700);
        } else {
          alertBox.classList.add("alert-danger");
          alertBox.textContent = data.error || "Update failed.";
        }
      } catch (err) {
        alertBox.classList.remove("d-none", "alert-success");
        alertBox.classList.add("alert-danger");
        alertBox.textContent = "Network error. Please try again.";
      } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save"></i> Update Report';
      }
    });
  }
})();
