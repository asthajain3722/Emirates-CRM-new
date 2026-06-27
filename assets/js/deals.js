/**
 * Deals Module JavaScript
 */

$(function () {
  // Initialize deals table
  initDataTable(
    ".table-deals",
    admin_url + "deals/table",
    [0],
    [0],
    {
      view_deal_status: 'select[name="view_deal_status[]"]',
      view_deal_type: 'select[name="view_deal_type"]',
      view_agent: 'select[name="view_agent"]',
      view_date_created_from: 'input[name="view_date_created_from"]',
      view_date_created_to: 'input[name="view_date_created_to"]',
    },
    [$(".table-deals").find("th.date-created").index(), "desc"],
  );

  // Reset bulk modal when closed
  $("#deals_bulk_actions").on("hidden.bs.modal", function () {
    $("#bulk_assign_addedfrom").val("");
    $("#deals_mass_delete").prop("checked", false);
  });
});

function deals_bulk_action(btn) {
  var data = {};

  if ($("#deals_mass_delete:checked").length > 0) {
    data.mass_delete = true;
  }

  var addedfrom = $("#bulk_assign_addedfrom").val();
  if (addedfrom) {
    data.addedfrom = addedfrom;
  }

  // Get selected deal IDs
  var ids = [];
  var rows = $(
    ".table-deals tbody td .checkbox input:checkbox:checked",
  ).not("#mass_select_all");

  $.each(rows, function () {
    var id = $(this).val();
    if (id) {
      ids.push(id);
    }
  });

  if (ids.length === 0) {
    alert_float("warning", "Please select at least one deal");
    return false;
  }

  data.ids = ids;

  if (!data.mass_delete && !addedfrom) {
    alert_float("warning", "Please select an agent or select mass delete");
    return false;
  }

  $.post(admin_url + "deals/bulk_action", data)
    .done(function (response) {
      if (typeof response === "string") {
        try {
          response = JSON.parse(response);
        } catch (e) {
          alert_float("danger", "Invalid response from server");
          return;
        }
      }
      if (response.success) {
        alert_float("success", response.message);
      } else {
        alert_float("danger", response.message || "Something went wrong");
      }
      $("#deals_bulk_actions").modal("hide");
      $(".table-deals").DataTable().ajax.reload(null, false);
    })
    .fail(function (xhr, status, error) {
      alert_float("danger", "Error performing bulk action: " + error);
    });
}
