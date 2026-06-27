<html>
    <head>
        <title>InvesQ | CRM Call Report</title>
        <link rel="shortcut icon" id="favicon" href="https://crm.invesq.com/new-crm/uploads/company/favicon.png">
        <link rel="apple-touch-icon”" id="favicon-apple-touch-icon" href="https://crm.invesq.com/new-crm/uploads/company/favicon.png">
        <!-- Styles -->
        <style>
        #chartdiv {
          width: 100%;
          height: 93%;
          margin:5px;
        }
        </style>
        <!-- Resources -->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    </head>
    <body>
        <div class="top-aside-logo tw-py-2 tw-px-2 tw-h-[63px] tw-flex tw-items-center" style="height: 63px; align-items: center;text-align: center;">
            <?php 
                $company_logo = get_option('company_logo_dark');
                $company_name = get_option('companyname');
            ?>
            <img src="<?php echo base_url('uploads/company/' . $company_logo); ?>" style="height: 63px;">
        </div>
        <!-- HTML -->
        <div id="chartdiv"></div><!-- Chart code -->
        
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script>
        
            $(function(){
                get_chart_data();
            });
            
            var _base_url = '<?php echo base_url(); ?>';
            function get_chart_data()
            {
                $.get(_base_url + 'admin/call_counters/get_call_data/').done(function(response) {
                   response = JSON.parse(response);
                   if(response.errcode == 0)
                   {
                       var options = {
                          series: [{
                          data: response.calls
                        }],
                          chart: {
                          height: 950,
                          type: 'bar',
                          events: {
                            click: function(chart, w, e) {
                              // console.log(chart, w, e)
                            }
                          }
                        },
                        // colors: colors,
                        plotOptions: {
                          bar: {
                            columnWidth: '10%',
                            distributed: true,
                            borderRadius: 5,
                            horizontal: true,
                          },
                        },
                        dataLabels: {
                            enabled: true,
                            offsetX: 0,
                            style: {
                              fontSize: '14px',
                              fontWeight: 900
                            }
                        },
                        legend: {
                          show: false
                        },
                        xaxis: {
                          categories: response.users,
                          labels: {
                            style: {
                            //   colors: colors,
                              fontSize: '12px'
                            }
                          }
                        }
                        };
                        
                        $("#chartdiv").html('');    
                        var chart = new ApexCharts(document.querySelector("#chartdiv"), options);
                        chart.render();
                   }
               });
            }
            
            // setInterval(function () {
            //     get_chart_data();
            // },60000);
            
        </script>
    </body>
</html>







