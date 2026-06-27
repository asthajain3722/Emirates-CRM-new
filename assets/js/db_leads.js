// DB Leads JavaScript Functions

var dbLeadsAreaFilterDebounceTimer;

function init_db_leads_area_loader() {
  var $areaInput = $("input[name='view_area']");
  if ($areaInput.length === 0) {
    return;
  }

  var $group = $areaInput.closest(".form-group");
  if ($group.length === 0 || $group.find(".db-leads-area-loader").length > 0) {
    return;
  }

  $group.css("position", "relative");
  $areaInput.css("padding-right", "32px");
  $group.append(
    '<span class="db-leads-area-loader hide" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);z-index:5;"><i class="fa fa-spinner fa-spin text-muted"></i></span>',
  );
}

function set_db_leads_area_loader(isLoading) {
  var $loader = $(".db-leads-area-loader");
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
function init_db_lead(id, isEdit) {
  if ($("#task-modal").is(":visible")) {
    $("#task-modal").modal("hide");
  }
  // Load modal data
  if (init_db_lead_modal_data(id, undefined, isEdit)) {
    $("#lead-modal").modal("show");
  }
}

// Fetches db_lead modal data
function init_db_lead_modal_data(id, url, isEdit) {
  var requestURL =
    (typeof url != "undefined" ? url : "db_leads/db_lead/") +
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
      _db_lead_init_data(response, id);
    })
    .fail(function (data) {
      alert_float("danger", data.responseText);
    });

  return true;
}

// Add db_lead data returned from server to the lead modal
function _db_lead_init_data(data, id) {
  var $leadModal = $("#lead-modal");

  $leadModal.find(".data").html(data.leadView.data);

  $leadModal.modal({
    show: true,
    backdrop: "static",
  });

  init_selectpicker();
  init_datepicker();
  validate_db_lead_form();

  // Initialize assignment field toggle
  if (typeof toggleAssignmentFields === "function") {
    toggleAssignmentFields();
  }
}

// DB Lead form validation
function validate_db_lead_form() {
  var validationObject = {
    mobile_number: {
      required: true,
      remote: {
        url: admin_url + "db_leads/validate_mobile",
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
        url: admin_url + "db_leads/validate_email",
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
    campaign_id: {
      required: function () {
        var sourceName = $("#source option:selected").text();
        return sourceName && sourceName.toLowerCase().includes("campaign");
      },
    },
    assigned: {
      required: function () {
        var sourceName = $("#source option:selected").text();
        return !(sourceName && sourceName.toLowerCase().includes("campaign"));
      },
    },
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
    campaign_id: {
      required: "Please select a campaign when source is Campaign",
    },
    assigned: {
      required: "Please assign to an agent",
    },
  };

  appValidateForm(
    $("#db_lead_form"),
    validationObject,
    db_lead_profile_form_handler,
    messages,
  );
}

// DB Lead profile form handler
function db_lead_profile_form_handler(form) {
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

        // Reload table or kanban
        if ($.fn.DataTable.isDataTable(".table-db_leads")) {
          $(".table-db_leads").DataTable().ajax.reload(null, false);
        } else if ($("body").hasClass("kan-ban-body")) {
          db_leads_kanban();
        }

        // Close modal if new lead, reload if editing
        if (!db_lead_id) {
          $("#lead-modal").modal("hide");
        } else {
          _db_lead_init_data(response, response.id);
        }
      } else {
        if (response.message) {
          alert_float("danger", response.message);
        }
      }

      $(".db-lead-save-btn").removeClass("disabled");
    })
    .fail(function (data) {
      alert_float("danger", data.responseText);
      $(".db-lead-save-btn").removeClass("disabled");
      return false;
    });

  return false;
}

// Initialize DB Leads DataTable
$(function () {
  if ($(".table-db_leads").length > 0) {
    initDataTable(
      ".table-db_leads",
      admin_url + "db_leads/table",
      [0],
      [0],
      {
        assigned: "select[name='view_assigned']",
        status: "select[name='view_status[]']",
        source: "select[name='view_source']",
        campaign: "select[name='view_campaign']",
        area: "input[name='view_area']",
        start_date: "input[name='view_periodfrom']",
        end_date: "input[name='view_periodto']",
      },
      [$(".table-db_leads").find("th.date-created").index(), "desc"],
    );

    init_db_leads_area_loader();

    $(".table-db_leads").on(
      "processing.dt",
      function (e, settings, processing) {
        set_db_leads_area_loader(processing);
      },
    );

    // Filter handlers
    $("select[name='view_assigned']").on("change", function () {
      $(".table-db_leads").DataTable().ajax.reload();
    });

    $("select[name='view_status[]']").on("change", function () {
      $(".table-db_leads").DataTable().ajax.reload();
    });

    $("select[name='view_source']").on("change", function () {
      $(".table-db_leads").DataTable().ajax.reload();
    });

    $("select[name='view_campaign']").on("change", function () {
      $(".table-db_leads").DataTable().ajax.reload();
    });

    $("input[name='view_periodfrom'], input[name='view_periodto']").on(
      "change",
      function () {
        $(".table-db_leads").DataTable().ajax.reload();
      },
    );

    $("input[name='view_area']").on("input", function () {
      clearTimeout(dbLeadsAreaFilterDebounceTimer);
      set_db_leads_area_loader(true);
      dbLeadsAreaFilterDebounceTimer = setTimeout(function () {
        $(".table-db_leads").DataTable().ajax.reload();
      }, 400);
    });
  }
});

// Clear filters function
function clear_db_leads_filters() {
  $("select[name='view_assigned']").val("").selectpicker("refresh");
  $("select[name='view_status[]']").val("").selectpicker("refresh");
  $("select[name='view_source']").val("").selectpicker("refresh");
  $("select[name='view_campaign']").val("").selectpicker("refresh");
  $("input[name='view_area']").val("");
  $("input[name='view_periodfrom']").val("");
  $("input[name='view_periodto']").val("");

  // Hide campaign filter
  $("#campaign-filter-wrapper").hide();

  $(".table-db_leads").DataTable().ajax.reload();
}

// DB Leads Kanban
function db_leads_kanban() {
  var $kanban = $("#kan-ban");
  if ($kanban.length === 0) {
    return;
  }

  var search = $('input[name="search"]').val();
  var data = {
    search: search,
  };

  $.post(admin_url + "db_leads/kanban", data).done(function (response) {
    $kanban.html(response);
    // Initialize kanban functionality
    init_db_leads_kanban_sortable();
  });
}

// Initialize kanban sortable
function init_db_leads_kanban_sortable() {
  // Similar to leads kanban sortable implementation
  // This would need the kan-ban.php view to be created
}

// Bulk actions handler
// function db_leads_bulk_action(btn) {
//   var $btn = $(btn);
//   var data = {};

//   if ($("input[name='mass_delete']:checked").length > 0) {
//     data.mass_delete = true;
//   }

//   if ($("select[name='move_to_status_db_leads_bulk']").val()) {
//     data.status = $("select[name='move_to_status_db_leads_bulk']").val();
//   }

//   if ($("select[name='move_to_source_db_leads_bulk']").val()) {
//     data.source = $("select[name='move_to_source_db_leads_bulk']").val();
//   }

//   if ($("input[name='db_leads_bulk_visibility']:checked").val()) {
//     data.visibility = $("input[name='db_leads_bulk_visibility']:checked").val();
//   }

//   var ids = [];
//   // Get checkboxes from the DataTable, excluding the "select all" checkbox
//   var rows = $(".table-db_leads tbody td .checkbox input:checkbox:checked").not(
//     "#mass_select_all",
//   );

//   console.log("Found checkboxes:", rows.length);

//   $.each(rows, function () {
//     var id = $(this).val();
//     console.log("Checkbox value:", id);
//     if (id) {
//       ids.push(id);
//     }
//   });

//   console.log("IDs to send:", ids);

//   if (ids.length === 0) {
//     alert_float("warning", "Please select at least one DB Lead");
//     return false;
//   }

//   data.ids = ids;

//   $.post(admin_url + "db_leads/bulk_action", data)
//     .done(function (response) {
//       // Check if response is already an object or needs parsing
//       if (typeof response === "string") {
//         if (response.trim() === "") {
//           console.error("Empty response from server");
//           alert_float("danger", "Empty response from server");
//           return;
//         }
//         try {
//           response = JSON.parse(response);
//         } catch (e) {
//           console.error("JSON parse error:", e);
//           alert_float("danger", "Invalid response from server");
//           return;
//         }
//       }
//       if (response.success === true || response.success == "true") {
//         alert_float("success", response.message);
//       }
//       $("#db_leads_bulk_actions").modal("hide");
//       $(".table-db_leads").DataTable().ajax.reload(null, false);
//     })
//     .fail(function (xhr, status, error) {
//       console.error("AJAX Error:", status, error);
//       alert_float("danger", "Error performing bulk action: " + error);
//     });
// }

function db_leads_bulk_action(btn) {
  var $btn = $(btn);
  var data = {};

  if ($("input[name='mass_delete']:checked").length > 0) {
    data.mass_delete = true;
  }

  if ($("select[name='move_to_status_db_leads_bulk']").val()) {
    data.status = $("select[name='move_to_status_db_leads_bulk']").val();
  }

  if ($("select[name='move_to_source_db_leads_bulk']").val()) {
    data.source = $("select[name='move_to_source_db_leads_bulk']").val();
  }

  if ($("input[name='db_leads_bulk_visibility']:checked").val()) {
    data.visibility = $("input[name='db_leads_bulk_visibility']:checked").val();
  }

  var ids = [];
  // Get checkboxes from the DataTable, excluding the "select all" checkbox
  var rows = $(".table-db_leads tbody td .checkbox input:checkbox:checked").not(
    "#mass_select_all",
  );

  console.log("Found checkboxes:", rows.length);

  $.each(rows, function () {
    var id = $(this).val();
    console.log("Checkbox value:", id);
    if (id) {
      ids.push(id);
    }
  });

  console.log("IDs to send:", ids);

  if (ids.length === 0) {
    alert_float("warning", "Please select at least one DB Lead");
    return false;
  }

  data.ids = ids;

  var assigned = $("select[name='assign_to_leads_bulk[]']").val(); // returns array of selected staff IDs
  if (assigned && assigned.length > 0) {
    data.assigned = assigned; // PHP will receive this as an array
  }

  $.post(admin_url + "db_leads/bulk_action", data)
    .done(function (response) {
      // Check if response is already an object or needs parsing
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
      }
      $("#db_leads_bulk_actions").modal("hide");
      $(".table-db_leads").DataTable().ajax.reload(null, false);
    })
    .fail(function (xhr, status, error) {
      console.error("AJAX Error:", status, error);
      alert_float("danger", "Error performing bulk action: " + error);
    });
}

// Toggle assignment fields based on selection
function toggleAssignmentFields() {
  var assignmentType = $('select[name="assignment_type"]').val();

  if (assignmentType === "agent") {
    $("#agent-assignment-group").show();
    $("#campaign-assignment-group").hide();
    $('select[name="campaign_id"]').val("");
  } else if (assignmentType === "campaign") {
    $("#agent-assignment-group").hide();
    $("#campaign-assignment-group").show();
    $('select[name="assigned"]').val("");
  }

  // Refresh selectpicker
  if ($.fn.selectpicker) {
    $('select[name="assigned"]').selectpicker("refresh");
    $('select[name="campaign_id"]').selectpicker("refresh");
  }
}

// Mark DB lead as a specific status
function db_lead_mark_as(status_id, lead_id) {
  var data = {};
  data.status = status_id;
  data.leadid = lead_id;
  $.post(admin_url + "db_leads/update_db_lead_status", data)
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
        $(".table-db_leads").DataTable().ajax.reload();
      } else {
        console.log("Failed to update status:", response);
        alert_float("danger", response.message || "Failed to update status");
      }
    })
    .fail(function (xhr, status, error) {
      alert_float("danger", "Failed to update status: " + error);
    });
}
