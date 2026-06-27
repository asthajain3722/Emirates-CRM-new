/**
 * Properties Module JavaScript
 */

// Initialize property modal
function init_property(id, isEdit) {
  if ($("#task-modal").is(":visible")) {
    $("#task-modal").modal("hide");
  }
  // Load modal data
  if (init_property_modal_data(id, undefined, isEdit)) {
    $("#lead-modal").modal("show");
  }
}

// Initialize property modal data
function init_property_modal_data(id, url, isEdit) {
  var requestURL =
    (typeof url != "undefined" ? url : "properties/property/") +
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
      _property_init_data(response, id);
    })
    .fail(function (data) {
      alert_float("danger", data.responseText);
    });

  return true;
}

// Initialize property data in modal
function _property_init_data(data, id) {
  var $leadModal = $("#lead-modal");

  $leadModal.find(".data").html(data.propertyView.data);

  $leadModal.modal({
    show: true,
    backdrop: "static",
  });

  init_selectpicker();
  init_datepicker();
  validate_property_form();
}

// Validate property form
function validate_property_form() {
  var validationObject = {
    project_name: "required",
    property_reference: {
      required: true,
      remote: {
        url: admin_url + "properties/check_property_reference_exists",
        type: "post",
        data: {
          property_reference: function () {
            return $('input[name="property_reference"]').val();
          },
          id: function () {
            return $('input[name="id"]').val();
          },
        },
      },
    },
    property_type: "required",
    purpose: "required",
    developer: "required",
    unit_type: "required",
    area: "required",
    bedrooms: "required",
    bathrooms: "required",
    furnishing: "required",
    location: "required",
    latitude: "required",
    longitude: "required",
    property_status: "required",
    assigned_agent: "required",
  };

  appValidateForm($("#property-form"), validationObject, property_form_handler);
}

// Custom validation for complex fields
function validatePropertyCustomFields() {
  var errors = [];
  var hasErrors = false;
  var isEdit = $('#property-form input[name="id"]').val() !== "";

  // Clear all previous error messages
  $(
    ".description-error, .near-by-locations-error, .payment-plans-error, .amenities-error, .thumbnail-error",
  )
    .hide()
    .text("");

  // Validate thumbnail image (required for new properties)
  // Validate thumbnail image (required for new properties)
  if (!isEdit) {
    if (typeof thumbnailDropzone !== "undefined" && thumbnailDropzone) {
      var thumbnailFiles = thumbnailDropzone.getQueuedFiles();
      if (thumbnailFiles.length === 0) {
        $(".thumbnail-error").text("Thumbnail Image is required").show();
        hasErrors = true;
      }
    }
  }

  // Validate gallery images count (Architecture images + Existing)
  var existingImagesCount = 0;
  var queuedImagesCount = 0;

  // Count existing images in the DOM
  existingImagesCount = $(
    ".architecture-previews img, .col-md-3 .thumbnail-wrapper img",
  ).length;
  // Note: The above selector counts both new preview images (if any rendered) and existing ones.
  // However, .thumbnail-wrapper img is the structure we used for existing images in the view.
  // The architecture-previews might contain dropzone previews.

  // Let's be more specific:
  // Count existing saved images:
  var savedImages = $(".thumbnail-wrapper img").length;

  // Count queued files in Dropzone
  if (typeof architectureDropzone !== "undefined" && architectureDropzone) {
    queuedImagesCount = architectureDropzone.getQueuedFiles().length;
  }

  var totalImages = savedImages + queuedImagesCount;

  if (totalImages < 6) {
    if (!$(".architecture-error").length) {
      // create error container if not exists
      $("#architecture-form").after(
        '<p class="text-danger architecture-error" style="display:none;"></p>',
      );
    }
    $(".architecture-error")
      .text("Minimum of 6 images required (Current: " + totalImages + ")")
      .show();
    hasErrors = true;
  } else {
    $(".architecture-error").hide();
  }

  // Validate TinyMCE description
  if (typeof tinymce !== "undefined") {
    var descEditor = tinymce.get("description");
    if (descEditor) {
      var descContent = descEditor.getContent({ format: "text" }).trim();
      if (!descContent) {
        $(".description-error").text("Description is required").show();
        hasErrors = true;
      }
    }

    // Validate TinyMCE near_by_locations
    var nearbyEditor = tinymce.get("near_by_locations");
    if (nearbyEditor) {
      var nearbyContent = nearbyEditor.getContent({ format: "text" }).trim();
      if (!nearbyContent) {
        $(".near-by-locations-error")
          .text("Nearby Locations is required")
          .show();
        hasErrors = true;
      }
    }
  }

  // Validate amenities - if any amenity row exists, name must be filled
  var amenityErrors = false;
  $("#amenities-container .amenity-item").each(function () {
    var $amenity = $(this);
    var name = $amenity.find("select.amenity-name").val();
    if (!name || name.trim() === "") {
      amenityErrors = true;
    }
  });
  if (amenityErrors) {
    $(".amenities-error")
      .text("All amenities must have a name selected")
      .show();
    hasErrors = true;
  }

  // Validate payment plans
  var paymentPlanErrors = [];
  $("#payment-plans-container .payment-plan-item").each(function () {
    var $plan = $(this);
    var planName = $plan.find(".plan-name").val();
    if (!planName || planName.trim() === "") {
      if (
        paymentPlanErrors.indexOf("All payment plans must have a name") === -1
      ) {
        paymentPlanErrors.push("All payment plans must have a name");
      }
    }

    // Check each step in this plan
    $plan.find(".step-row").each(function () {
      var $step = $(this);
      var percentage = $step.find(".step-percentage").val();
      var description = $step.find(".step-description").val();

      if (!percentage || percentage.trim() === "") {
        if (
          paymentPlanErrors.indexOf(
            "All payment plan steps must have a percentage",
          ) === -1
        ) {
          paymentPlanErrors.push(
            "All payment plan steps must have a percentage",
          );
        }
      }
      if (!description || description.trim() === "") {
        if (
          paymentPlanErrors.indexOf(
            "All payment plan steps must have a description",
          ) === -1
        ) {
          paymentPlanErrors.push(
            "All payment plan steps must have a description",
          );
        }
      }
    });
  });
  if (paymentPlanErrors.length > 0) {
    $(".payment-plans-error").text(paymentPlanErrors.join(". ")).show();
    hasErrors = true;
  }

  return !hasErrors;
}

// Property form submit handler
function property_form_handler(form) {
  form = $(form);

  // Sync TinyMCE content to textareas before creating FormData
  if (typeof tinymce !== "undefined") {
    tinymce.triggerSave();
  }

  // Collect payment plans and amenities data
  if (typeof collectPaymentPlansData === "function") {
    collectPaymentPlansData();
  }
  if (typeof collectAmenitiesData === "function") {
    collectAmenitiesData();
  }

  // Run custom validation
  if (!validatePropertyCustomFields()) {
    // Scroll to first visible error
    var $firstError = $(".text-danger:visible").first();
    if ($firstError.length) {
      $(".modal-body").animate(
        {
          scrollTop: $firstError.position().top - 50,
        },
        300,
      );
    }
    return false; // Prevent AJAX submission
  }

  // Prepare FormData with all form fields
  var formData = new FormData(form[0]);

  // Add thumbnail from Dropzone if exists
  if (
    typeof thumbnailDropzone !== "undefined" &&
    thumbnailDropzone &&
    thumbnailDropzone.getQueuedFiles().length > 0
  ) {
    var thumbnailFile = thumbnailDropzone.getQueuedFiles()[0];
    formData.append("thumbnail", thumbnailFile);
  }

  // Add master plan image from Dropzone if exists
  if (
    typeof masterplanDropzone !== "undefined" &&
    masterplanDropzone &&
    masterplanDropzone.getQueuedFiles().length > 0
  ) {
    var masterplanFile = masterplanDropzone.getQueuedFiles()[0];
    formData.append("master_plan_image", masterplanFile);
  }

  // Add architecture images from Dropzone if exist
  if (
    typeof architectureDropzone !== "undefined" &&
    architectureDropzone &&
    architectureDropzone.getQueuedFiles().length > 0
  ) {
    var archFiles = architectureDropzone.getQueuedFiles();
    for (var i = 0; i < archFiles.length; i++) {
      formData.append("architecture_images[]", archFiles[i]);
    }
  }

  // Add lobby images from Dropzone if exist
  if (
    typeof lobbyDropzone !== "undefined" &&
    lobbyDropzone &&
    lobbyDropzone.getQueuedFiles().length > 0
  ) {
    var lobbyFiles = lobbyDropzone.getQueuedFiles();
    for (var i = 0; i < lobbyFiles.length; i++) {
      formData.append("lobby_images[]", lobbyFiles[i]);
    }
  }

  // Add interior images from Dropzone if exist
  if (
    typeof interiorDropzone !== "undefined" &&
    interiorDropzone &&
    interiorDropzone.getQueuedFiles().length > 0
  ) {
    var interiorFiles = interiorDropzone.getQueuedFiles();
    for (var i = 0; i < interiorFiles.length; i++) {
      formData.append("interior_images[]", interiorFiles[i]);
    }
  }

  // Add amenity images from file inputs
  var amenityIndex = 0;
  $("#amenities-container .amenity-item").each(function () {
    var $amenity = $(this);
    var fileInput = $amenity.find(".amenity-image-input")[0];
    if (fileInput && fileInput.files && fileInput.files.length > 0) {
      formData.append(
        "amenity_images[" + amenityIndex + "]",
        fileInput.files[0],
      );
    }
    amenityIndex++;
  });

  $(".save-property-btn").addClass("disabled");

  $.ajax({
    url: form.attr("action"),
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (response) {
      response = typeof response === "string" ? JSON.parse(response) : response;

      if (response.propertyid) {
        // Success - show message, reload table and close modal
        if (response.message) {
          alert_float("success", response.message);
        }
        if ($.fn.DataTable && $(".table-properties").length > 0) {
          $(".table-properties").DataTable().ajax.reload(null, false);
        }
        $("#lead-modal").modal("hide");
      } else {
        alert_float("danger", response.message || "An error occurred");
        $(".save-property-btn").removeClass("disabled");
      }
    },
    error: function (error) {
      alert_float("danger", "An error occurred");
      $(".save-property-btn").removeClass("disabled");
    },
  });

  return false;
}

$(function () {
  "use strict";

  // Initialize DataTable
  if ($(".table-properties").length > 0) {
    initDataTable(
      ".table-properties",
      typeof properties_table_url !== "undefined"
        ? properties_table_url
        : admin_url + "properties/table",
      [0, 11],
      [0, 11],
      {
        view_property_type: "select[name='view_property_type']",
        view_property_status: "select[name='view_property_status']",
        view_unit_type: "select[name='view_unit_type']",
        view_assigned_agent: "select[name='view_assigned_agent']",
        view_date_created_from: "input[name='view_date_created_from']",
        view_date_created_to: "input[name='view_date_created_to']",
      },
      [$(".table-properties").find("th.date-created").index(), "desc"],
    );

    // Mark Actions column as not-export after table initialization
    setTimeout(function () {
      $(".table-properties thead th#th-actions").addClass("not-export");
    }, 100);

    // Filter handlers
    $("select[name='view_property_type']").on("change", function () {
      $(".table-properties").DataTable().ajax.reload();
    });

    $("select[name='view_property_status']").on("change", function () {
      $(".table-properties").DataTable().ajax.reload();
    });

    $("select[name='view_unit_type']").on("change", function () {
      $(".table-properties").DataTable().ajax.reload();
    });

    $("select[name='view_assigned_agent']").on("change", function () {
      $(".table-properties").DataTable().ajax.reload();
    });

    $(
      "input[name='view_date_created_from'], input[name='view_date_created_to']",
    ).on("change", function () {
      $(".table-properties").DataTable().ajax.reload();
    });
  }

  // Bulk actions
  $("#bulk_actions").on("show.bs.dropdown", function () {
    if (
      $(".table-properties").find('tbody input[type="checkbox"]:checked')
        .length === 0
    ) {
      return false;
    }
  });

  $("#property_modal").on("hidden.bs.modal", function (event) {
    $("#property_modal .modal-content").html("");
  });

  // Bulk delete properties
  _table_bulk_actions(".table-properties", "properties");
});

// Clear all filters
function clear_properties_filters() {
  $("select[name='view_property_type']").val("").selectpicker("refresh");
  $("select[name='view_property_status']").val("").selectpicker("refresh");
  $("select[name='view_unit_type']").val("").selectpicker("refresh");
  $("select[name='view_assigned_agent']").val("").selectpicker("refresh");
  $("input[name='view_date_created_from']").val("");
  $("input[name='view_date_created_to']").val("");
  $(".table-properties").DataTable().ajax.reload();
}

// Bulk action function for properties (similar to leads)
function properties_bulk_action(event) {
  if (confirm_delete()) {
    var mass_delete = $("#mass_delete").prop("checked");
    var ids = [];
    var data = {};

    if (mass_delete == false || typeof mass_delete == "undefined") {
      data.property_status = $("#property_status_bulk").val();
      data.assigned_agent = $("#assigned_agent_bulk").val();

      if (data.property_status === "" && data.assigned_agent === "") {
        return;
      }
    } else {
      data.mass_delete = true;
    }

    var rows = $(".table-properties").find("tbody tr");
    $.each(rows, function () {
      var checkbox = $($(this).find("td").eq(0)).find("input");
      if (checkbox.prop("checked") === true) {
        ids.push(checkbox.val());
      }
    });

    data.ids = ids;
    $(event).addClass("disabled");

    setTimeout(function () {
      $.post(admin_url + "properties/bulk_action", data)
        .done(function () {
          window.location.reload();
        })
        .fail(function (data) {
          alert_float("danger", data.responseText);
        });
    }, 200);
  }
}

// Helper function for table bulk actions (mimicking db_leads pattern)
function _table_bulk_actions(table, module_name) {
  var serverData = {};
  var hidden = $("._hidden_inputs._filters input");

  $.each(hidden, function () {
    serverData[$(this).attr("name")] = '[name="' + $(this).attr("name") + '"]';
  });

  var dataParams = $(".table-" + module_name)
    .dataTable()
    .fnSettings().aoServerParams;

  for (var i in dataParams) {
    serverData[dataParams[i].name] = '[name="' + dataParams[i].name + '"]';
  }

  var defaultOrderIndex =
    $(table).find("th.date-created").length > 0
      ? $(table).find("th.date-created").index()
      : 12;

  var data_table = initDataTable(
    table,
    window.location.href,
    [0, 11],
    [0, 11],
    serverData,
    [defaultOrderIndex, "desc"],
  );
}
