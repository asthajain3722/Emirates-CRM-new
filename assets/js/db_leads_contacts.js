// DB Leads Employee JavaScript Functions

var dbLeadsContactsAreaFilterDebounceTimer;

function init_db_leads_contacts_area_loader() {
  var $areaInput = $("input[name='view_area']");
  if ($areaInput.length === 0) {
    return;
  }

  var $group = $areaInput.closest(".form-group");
  if (
    $group.length === 0 ||
    $group.find(".db-leads-contacts-area-loader").length > 0
  ) {
    return;
  }

  $group.css("position", "relative");
  $areaInput.css("padding-right", "32px");
  $group.append(
    '<span class="db-leads-contacts-area-loader hide" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);z-index:5;"><i class="fa fa-spinner fa-spin text-muted"></i></span>',
  );
}

function set_db_leads_contacts_area_loader(isLoading) {
  var $loader = $(".db-leads-contacts-area-loader");
  if ($loader.length === 0) {
    return;
  }

  if (isLoading) {
    $loader.removeClass("hide");
  } else {
    $loader.addClass("hide");
  }
}

// Initialize DB Lead modal (view/add/edit)
function init_db_lead_contacts(id, isEdit) {
  if ($("#task-modal").is(":visible")) {
    $("#task-modal").modal("hide");
  }
  // Load modal data
  if (init_db_lead_contacts_modal_data(id, undefined, isEdit)) {
    $("#lead-modal").modal("show");
  }
}

// Fetches db_lead modal data
function init_db_lead_contacts_modal_data(id, url, isEdit) {
  var requestURL =
    (typeof url != "undefined" ? url : "db_leads_contacts/db_lead/") +
    (typeof id != "undefined" ? id : "");

  if (isEdit === true) {
    var concat = "?";
    if (requestURL.indexOf("?") > -1) {
      concat += "&";
    }
    requestURL += concat + "edit=true";
  }

  requestGetJSON(requestURL)
    .done(function (response) {
      _db_lead_contacts_init_data(response, id);
    })
    .fail(function (data) {
      alert_float("danger", data.responseText);
    });

  return true;
}

// Add db_lead data returned from server to the lead modal
function _db_lead_contacts_init_data(data, id) {
  var $leadModal = $("#lead-modal");

  $leadModal.find(".data").html(data.leadView.data);

  $leadModal.modal({
    show: true,
    backdrop: "static",
  });

  init_selectpicker();
  init_datepicker();
  validate_db_lead_contacts_form();
}

// DB Lead form validation
function validate_db_lead_contacts_form() {
  var validationObject = {
    mobile_number: {
      required: true,
      remote: {
        url: admin_url + "db_leads_contacts/validate_mobile",
        type: "post",
        data: {
          mobile_number: function () {
            return $('input[name="mobile_number"]').val();
          },
          db_lead_id: function () {
            return $('input[name="db_lead_id"]').val();
          },
        },
      },
    },
    email: {
      email: true,
      remote: {
        url: admin_url + "db_leads_contacts/validate_email",
        type: "post",
        data: {
          email: function () {
            return $('input[name="email"]').val();
          },
          db_lead_id: function () {
            return $('input[name="db_lead_id"]').val();
          },
        },
      },
    },
    source: "required",
  };

  var messages = {
    mobile_number: {
      remote:
        app.lang.db_lead_mobile_already_exists ||
        "Mobile number already exists",
    },
    email: {
      remote: app.lang.db_lead_email_already_exists || "Email already exists",
    },
  };

  appValidateForm(
    $("#db_lead_form"),
    validationObject,
    db_lead_contacts_profile_form_handler,
    messages,
  );
}

// DB Lead profile form handler
function db_lead_contacts_profile_form_handler(form) {
  form = $(form);
  var data = form.serialize();
  var db_lead_id = $('input[name="db_lead_id"]').val();

  $(".db-lead-save-btn").addClass("disabled");

  $.post(form.attr("action"), data)
    .done(function (response) {
      response = JSON.parse(response);

      if (response.success) {
        if (response.message !== "") {
          alert_float("success", response.message);
        }

        if (typeof response.leadView !== "undefined" && response.leadView) {
          _db_lead_contacts_init_data(response, db_lead_id);
        }

        if (
          $(".table-db_leads_contacts").length > 0 &&
          typeof $(".table-db_leads_contacts").DataTable != "undefined"
        ) {
          $(".table-db_leads_contacts").DataTable().ajax.reload(null, false);
        }

        $("#lead-modal").modal("hide");
      } else {
        if (response.message !== "") {
          alert_float("danger", response.message);
        }
      }

      $(".db-lead-save-btn").removeClass("disabled");
    })
    .fail(function (error) {
      alert_float("danger", error.responseText);
      $(".db-lead-save-btn").removeClass("disabled");
    });

  return false;
}

// Bulk actions
function db_leads_contacts_bulk_action(btn) {
  var $btn = $(btn);
  var data = {};

  // Collect selected staff IDs for bulk assign
  var assigned = $("select[name='assign_to_db_leads_contacts_bulk[]']").val();
  if (!assigned || assigned.length === 0) {
    alert_float("warning", "Please select at least one agent to assign");
    return false;
  }
  data.assigned = assigned;

  var ids = [];
  var rows = $(
    ".table-db_leads_contacts tbody td .checkbox input:checkbox:checked",
  ).not("#mass_select_all");

  $.each(rows, function () {
    var id = $(this).val();
    if (id) {
      ids.push(id);
    }
  });

  if (ids.length === 0) {
    alert_float("warning", "Please select at least one DB Lead");
    return false;
  }

  data.ids = ids;

  $.post(admin_url + "db_leads_contacts/bulk_action", data)
    .done(function (response) {
      if (typeof response === "string") {
        if (response.trim() === "") {
          console.error("Empty response from server");
          alert_float("danger", "Empty response from server");
          return;
        }
        try {
          response = JSON.parse(response);
        } catch (e) {
          console.error("JSON parse error:", e);
          alert_float("danger", "Invalid response from server");
          return;
        }
      }
      if (response.success === true || response.success == "true") {
        alert_float("success", response.message);
      } else {
        alert_float("danger", response.message || "Bulk action failed");
      }
      $("#db_leads_contacts_bulk_actions").modal("hide");
      $(".table-db_leads_contacts").DataTable().ajax.reload(null, false);
    })
    .fail(function (xhr, status, error) {
      console.error("AJAX Error:", status, error);
      alert_float("danger", "Error performing bulk action: " + error);
    });
}

// Clear filters
function clear_db_leads_contacts_filters() {
  $("select[name='view_status[]']").val("").selectpicker("refresh");
  $("select[name='view_source']").val("").selectpicker("refresh");
  $("select[name='view_campaign']").val("").selectpicker("refresh");
  $("select[name='view_assigned']").val("").selectpicker("refresh");
  $("input[name='view_area']").val("");
  $("input[name='view_periodfrom']").val("");
  $("input[name='view_periodto']").val("");

  if ($(".table-db_leads_contacts").length > 0) {
    $(".table-db_leads_contacts").DataTable().ajax.reload();
  }
}

// Mark DB lead as a specific status (for contacts/employee view)
function db_lead_contacts_mark_as(status_id, lead_id) {
  var data = {};
  data.status = status_id;
  data.leadid = lead_id;
  $.post(admin_url + "db_leads_contacts/update_db_lead_status", data)
    .done(function (response) {
      // Parse JSON if it's a string
      if (typeof response === "string") {
        try {
          response = JSON.parse(response);
        } catch (e) {
          alert_float("danger", "Invalid response from server");
          return;
        }
      }

      if (response.success) {
        console.log("Status updated successfully:", response);
        alert_float("success", response.message);
        // Reload the DB leads table for non-conversion status changes
        $(".table-db_leads_contacts").DataTable().ajax.reload();
      } else {
        console.log("Failed to update status:", response);
        alert_float("danger", response.message || "Failed to update status");
      }
    })
    .fail(function (xhr, status, error) {
      alert_float("danger", "Failed to update status: " + error);
    });
}

$(function () {
  if ($(".table-db_leads_contacts").length > 0) {
    var DbLeadsContactsServerParams = {
      status: "[name='view_status[]']",
      source: "[name='view_source']",
      campaign: "[name='view_campaign']",
      assigned: "[name='view_assigned']",
      area: "[name='view_area']",
      periodfrom: "[name='view_periodfrom']",
      periodto: "[name='view_periodto']",
    };

    initDataTable(
      ".table-db_leads_contacts",
      admin_url + "db_leads_contacts/table",
      [],
      [],
      DbLeadsContactsServerParams,
      [$(".table-db_leads_contacts").find("th.date-created").index(), "desc"],
    );

    init_db_leads_contacts_area_loader();

    $(".table-db_leads_contacts").on(
      "processing.dt",
      function (e, settings, processing) {
        set_db_leads_contacts_area_loader(processing);
      },
    );

    // Filter change handlers
    $("select[name='view_status[]']").on("change", function () {
      $(".table-db_leads_contacts").DataTable().ajax.reload();
    });

    $("select[name='view_source']").on("change", function () {
      $(".table-db_leads_contacts").DataTable().ajax.reload();
    });

    $("select[name='view_campaign']").on("change", function () {
      $(".table-db_leads_contacts").DataTable().ajax.reload();
    });

    $("select[name='view_assigned']").on("change", function () {
      $(".table-db_leads_contacts").DataTable().ajax.reload();
    });

    $("input[name='view_periodfrom'], input[name='view_periodto']").on(
      "change",
      function () {
        $(".table-db_leads_contacts").DataTable().ajax.reload();
      },
    );

    $("input[name='view_area']").on("input", function () {
      clearTimeout(dbLeadsContactsAreaFilterDebounceTimer);
      set_db_leads_contacts_area_loader(true);
      dbLeadsContactsAreaFilterDebounceTimer = setTimeout(function () {
        $(".table-db_leads_contacts").DataTable().ajax.reload();
      }, 400);
    });
  }
});
