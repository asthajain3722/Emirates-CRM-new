(function ($) {
  "use strict";
  function init_dashboard_commission_chart() {
    var data = {};
    data.from_date = $('input[name="commission_periodfrom"]').val();
    data.to_date = $('input[name="commission_periodto"]').val();
    data.staff_filter = $('select[name="dashboard_staff_filter"]').val();

    $.post(admin_url + "commission/dashboard_commission_chart", data).done(
      function (response) {
        response = JSON.parse(response);

        $("#dashboard_total_sales").text(response.total_sales_card);
        $("#dashboard_paid_commission").text(response.paid_commission_card);
        $("#dashboard_unpaid_commission").text(response.unpaid_commission_card);
        $("#dashboard_company_profit").text(response.company_profit_card);

        Highcharts.setOptions({
          chart: {
            style: {
              fontFamily: "inherit !important",
              fill: "black",
            },
          },
          colors: [
            "#119EFA",
            "#ef370dc7",
            "#15f34f",
            "#791db2d1",
            "#DDDF00",
            "#24CBE5",
            "#64E572",
            "#FF9655",
            "#FFF263",
            "#6AF9C4",
            "#50B432",
            "#0d91efc7",
            "#ED561B",
          ],
        });

        Highcharts.chart("commission_chart", {
          chart: {
            type: "column",
          },
          title: {
            text: response.chart_title,
          },
          subtitle: {
            text: "",
          },
          credits: {
            enabled: false,
          },
          xAxis: {
            categories: response.month,
            crosshair: true,
          },
          yAxis: {
            min: 0,
            title: {
              text: response.name,
            },
          },
          tooltip: {
            headerFormat: "<span>{point.key}</span><table>",
            pointFormat:
              "<tr><td>{series.name}: </td>" +
              "<td><b> {point.y:.0f}</b></td></tr>",
            footerFormat: "</table>",
            shared: true,
            useHTML: true,
          },
          plotOptions: {
            column: {
              pointPadding: 0.2,
              borderWidth: 0,
            },
          },
          series: [
            {
              name: response.total_label,
              data: response.data_total,
            },
            {
              name: response.paid_label,
              data: response.data_paid,
            },
          ],
        });
      },
    );
  }

  window.refresh_dashboard_commission_chart = function () {
    init_dashboard_commission_chart();
  };

  window.clear_dashboard_commission_filters = function () {
    $('select[name="dashboard_staff_filter"]').val([]).selectpicker("refresh");
    $('input[name="commission_periodfrom"]').val("");
    $('input[name="commission_periodto"]').val("");
    init_dashboard_commission_chart();
  };

  init_dashboard_commission_chart();
})(jQuery);
