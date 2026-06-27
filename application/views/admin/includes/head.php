<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $isRTL = (is_rtl() ? 'true' : 'false'); ?>

<!DOCTYPE html>
<html lang="<?php echo $locale; ?>" dir="<?php echo ($isRTL == 'true') ? 'rtl' : 'ltr' ?>">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title><?php echo isset($title) ? $title : get_option('companyname'); ?></title>

    <?php echo app_compile_css(); ?>
    <?php render_admin_js_variables(); ?>

    <script>
    var totalUnreadNotifications = <?php echo $current_user->total_unread_notifications; ?>,
        proposalsTemplates = <?php echo json_encode(get_proposal_templates()); ?>,
        contractsTemplates = <?php echo json_encode(get_contract_templates()); ?>,
        billingAndShippingFields = ['billing_street', 'billing_city', 'billing_state', 'billing_zip', 'billing_country',
            'shipping_street', 'shipping_city', 'shipping_state', 'shipping_zip', 'shipping_country'
        ],
        isRTL = '<?php echo $isRTL; ?>',
        taskid, taskTrackingStatsData, taskAttachmentDropzone, taskCommentAttachmentDropzone, newsFeedDropzone,
        expensePreviewDropzone, taskTrackingChart, cfh_popover_templates = {},
        _table_api;
    </script>
    <?php app_admin_head(); ?>
    
    <style type="text/css">
        @media (max-width: 768px) {
          .top-aside-logo {
            display: none;
          }
        }
        .text-white
        {
            color: white !important;
        }
        .btn-bg-1
        {
            background: #5DA2A4 !important;
            color: white;
            border: 1px solid #459597;
        }
        .btn-bg-2
        {
            background: #8FA6B7 !important;
            color: white;
            border: 1px solid #8098AA;
        }
        .btn-bg-3
        {
            background: #5F8DAE !important;
            color: white;
            border: 1px solid #4E7C9D;
        }
        .btn-bg-4
        {
            background: #0C4A79 !important;
            color: white;
            border: 1px solid #083659;
        }
        .bg-dash-dark-blue
        {
            background: #94B5B6 !important;
            border: 1px solid #94caca !important;
            border-radius: 10px !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .bg-dash-light-blue
        {
            background: #23608F !important;
            border: 1px solid #005937 !important;
            border-radius: 10px !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .bg-dash-dark-purple
        {
            background: #749BB7 !important;
            border: 1px solid #5c8ead !important;
            border-radius: 10px !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .bg-dash-light-purple
        {
            background: #AABBC7 !important;
            border: 1px solid #aac1d0 !important;
            border-radius: 10px !important;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .bg-dash-card-dark
        {
            background-color: #1C325E;
        }
        .top_caller .card{
            padding: 1.5em .5em .5em;
            border-radius: 2em;
            text-align: center;
            box-shadow: 0 5px 10px rgba(0,0,0,.2);
        }
        .top_caller.card-title{
            font-weight: 700;
            font-size: 1.5em;
        }
        .top_caller.btn{
            border-radius:2em;
            background-color: teal;
            color: #ffffff;
            padding: .5em 1.5em;
        }
        .top_caller.btn:hover {
          background-color: rgba(0, 128, 128, 0.7);
          color: #ffffff;
          box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }
        .card-img-top{
            height: 50px;
            width: 50px;
            border-radius: 50%;
            margin: 0 auto;
            box-shadow: 0 0 10px rgba(0,0,0,.2);
            border: 1px solid #000 !important;
        }
        .btn-1
        {
            background-color: #07bda2 !important;
        }
        .card-bg-1
        {
            background: #1bcfb4 !important;
        }
        .btn-2
        {
            background-color: #30b5d7 !important;
        }
        .card-bg-2
        {
            background: #4bcbeb !important;
        }
        .btn-3
        {
            background-color: #e86e70 !important;
        }
        .card-bg-3
        {
            background: #fe9496 !important;
        }
        .btn-4
        {
            background-color: #7a40ca !important;
        }
        .card-bg-4
        {
            background: #9e58ff !important;
        }
        .card-bg-5
        {
            background-color: #17a4b8 !important;
        }
        .card-bg-6
        {
            background-color: #423a83 !important;
        }
        
        /* css for floating radial button*/
         .radial .triggerButton {
             position: absolute;
             z-index: 9;
             left: 50%;
             top: 50%;
             display: flex;
             justify-content: center;
             align-items: center;
             width: 65px;
             height: 65px;
             border: none;
             color: #fff;
             font-size: 20px;
             border-radius: 50%;
             text-decoration: none;
             background-color: #4b40cc;
             box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.15), 0px 4px 8px rgba(0, 0, 0, 0.2);
             transition: all 0.15s ease-in-out;
             transform: translate(-50%, -50%);
        }
         .radial .triggerButton i {
             transition: all 0.2s ease-in-out;
        }
         .radial .radialMenu {
             --width: 300px;
             width: var(--width);
             height: var(--width);
             position: absolute;
             top: 50%;
             left: 50%;
             padding: 0;
             margin: 0;
             transform: translate(-50%, -50%);
        }
         .radial .radialItem {
             list-style: none;
             position: absolute;
             top: 50%;
             left: 50%;
             width: 60px;
             height: 60px;
             transform: translate(-50%, -50%);
             transition: all 0.3s ease;
        }
         .radial .radialItem a {
             display: flex;
             align-items: center;
             justify-content: center;
             width: 100%;
             height: 100%;
             color: #fff;
             border-radius: 50%;
             background-color: #232e50;
             box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.15), 0px 4px 8px rgba(0, 0, 0, 0.2);
             text-decoration: none;
             transition: 0.25s;
        }
         .radial .radialItem a:hover {
             transition-delay: 0s;
             background-color: #1b243e;
        }
         .radial.active .triggerButton i {
             transform: rotateZ(135deg) translate(-1px, 3px);
        }
         .radial.active .radialItem {
             --angle: 0deg;
             --star-angle: 0deg;
             --point-size: 60px;
             --countItem: 8;
            /* we subtract the point size to place point inside circle */
             --radius: calc((var(--width) / 2) - (var(--point-size) / 2));
             --x: calc(var(--radius) * cos(var(--angle) + var(--star-angle)));
             --y: calc(var(--radius) * sin(var(--angle) + var(--star-angle)));
            /* position point at center of circle with radius. We add x and y values to move to edge of circle. */
             top: calc(var(--radius) + var(--y) + (var(--point-size) / 2));
             left: calc(var(--radius) + var(--x) + (var(--point-size) / 2));
             width: var(--point-size);
             height: var(--point-size);
        }

        .radial.half-top {
             position: fixed;
              bottom: 50px;
              right: 155px;
              z-index: 999;
              cursor: pointer;
        }
         .radial.half-top.active .radialItem {
             --angle: 0deg;
             --star-angle: 180deg;
             --point-size: 60px;
             --countItem: 8;
             width: var(--point-size);
             height: var(--point-size);
        }
         .radial.half-top.active .radialItem:nth-child(1) {
             --angle: calc((360deg / var(--countItem)) * 0);
             transition-delay: 0.05s;
        }
         .radial.half-top.active .radialItem:nth-child(2) {
             --angle: calc((360deg / var(--countItem)) * 1);
             transition-delay: 0.1s;
        }
         .radial.half-top.active .radialItem:nth-child(3) {
             --angle: calc((360deg / var(--countItem)) * 2);
             transition-delay: 0.15s;
        }
         .radial.half-top.active .radialItem:nth-child(4) {
             --angle: calc((360deg / var(--countItem)) * 3);
             transition-delay: 0.2s;
        }
         .radial.half-top.active .radialItem:nth-child(5) {
             --angle: calc((360deg / var(--countItem)) * 4);
             transition-delay: 0.25s;
        }
         .radial.half-top .triggerButton {
             background: #fb2175;
            /*background: linear-gradient(0deg, rgba(251, 33, 117, 1) 0%, rgba(234, 76, 137, 1) 100%);*/
            background: linear-gradient(0deg, rgb(20, 149, 213) 0%, rgb(20, 149, 213) 100%);
        }
         .radial.half-top .radialItem a {
             background: #ed6ea0;
            /*background-image: linear-gradient(135deg, #ed6ea0, #f7186a);*/
            background: linear-gradient(0deg, rgb(20, 149, 213) 0%, rgb(20, 149, 213) 100%);
        }
         .radial.half-top .radialItem a:hover {
             transform: translateY(-5px);
        }

        /* new sidebar css*/
        .sidebar-floating {
             position: fixed;
             z-index: 9;
             bottom: 250px;
             left: 15px;
             background-image: linear-gradient(90deg, rgba(255, 255, 255, 0) 0, rgba(255, 255, 255, 0.2) 20%, rgba(255, 255, 255, 0.5) 60%, rgba(255, 255, 255, 0));
        }
        .hamburgerButton {
             display: flex;
             align-items: center;
             justify-content: center;
             width: 60px;
             height: 60px;
             border-radius: 7px;
             background-color: #1950ff;
             transition: all 0.2s ease-in;
             cursor: pointer;
        }
        .hamburgerButton:hover {
             background-color: #0036e0;
        }
        .hamburgerButton.open {
             border-top-left-radius: 0;
             border-top-right-radius: 0;
        }
        .hamburgerButton .hamburgerIcon {
             position: relative;
             width: 50%;
        }
        .hamburgerButton .hamburgerIcon .hamburgerLine {
             height: 3px;
             border-radius: 2px;
             background-color: #fff;
        }
        .hamburgerButton .hamburgerIcon .hamburgerLine:not(:first-child):not(:last-child) {
             animation-name: hamburger;
             animation-duration: 0.15s;
             animation-delay: 0.15s;
             transform: scaleX(0);
        }
        .hamburgerButton .hamburgerIcon .hamburgerLine, .hamburgerButton .hamburgerIcon .hamburgerLine:first-child, .hamburgerButton .hamburgerIcon .hamburgerLine:last-child {
             animation-fill-mode: forwards;
        }
        .hamburgerButton .hamburgerIcon .hamburgerLine:first-child, .hamburgerButton .hamburgerIcon .hamburgerLine:last-child {
             position: absolute;
             width: 100%;
             transform-origin: 50%;
             transition: all 0.1s ease-out;
             animation-duration: 0.3s;
        }
        .hamburgerButton .hamburgerIcon .hamburgerLine:first-child {
             top: 0;
             animation-name: hamburgerFirst;
             transform: rotate(45deg);
        }
        .hamburgerButton .hamburgerIcon .hamburgerLine:last-child {
             top: 0;
             animation-name: hamburgerLast;
             transform: rotate(-45deg);
        }
        .hamburgerButton .hamburgerIcon.hamburgerOpen .hamburgerLine:not(:first-child):not(:last-child) {
             animation-name: hamburgerOpen;
             transform: scaleX(100%);
        }
        .hamburgerButton .hamburgerIcon.hamburgerOpen .hamburgerLine:first-child {
             top: -10px;
             transform: rotate(0);
             animation-name: hamburgerFirstOpen;
        }
        .hamburgerButton .hamburgerIcon.hamburgerOpen .hamburgerLine:last-child {
             top: 10px;
             transform: rotate(0);
             animation-name: hamburgerLastOpen;
        }
        @keyframes hamburger {
             0% {
                 transform: scaleX(0);
            }
             100% {
                 transform: scaleX(1);
            }
        }
        @keyframes hamburgerOpen {
             0% {
                 transform: scaleX(1);
            }
             100% {
                 transform: scaleX(0);
            }
        }
        @keyframes hamburgerFirst {
             0% {
                 top: 0;
                 transform: rotate(45deg);
            }
             50% {
                 top: 0;
                 transform: rotate(0);
            }
             100% {
                 top: 10px;
                 transform: rotate(0);
            }
        }
        @keyframes hamburgerLast {
             0% {
                 top: 0;
                 transform: rotate(-45deg);
            }
             50% {
                 top: 0;
                 transform: rotate(0);
            }
             100% {
                 top: -10px;
                 transform: rotate(0);
            }
        }
        @keyframes hamburgerFirstOpen {
             0% {
                 top: 10px;
                 transform: rotate(0);
            }
             50% {
                 top: 0;
                 transform: rotate(0);
            }
             100% {
                 top: 0;
                 transform: rotate(45deg);
            }
        }
        @keyframes hamburgerLastOpen {
             0% {
                 top: -12px;
                 transform: rotate(0);
            }
             50% {
                 top: 0;
                 transform: rotate(0);
            }
             100% {
                 top: 0;
                 transform: rotate(-45deg);
            }
        }
        .navItem {
             position: absolute;
             bottom: 0;
             left: 0;
             z-index: -1;
             display: flex;
             align-items: center;
             justify-content: center;
             width: 60px;
             height: 60px;
             cursor: pointer;
             background-color: #1950ff;
             transition: all 0.2s ease-in-out;
        }
        .navItem:hover {
             background-color: #0036e0;
        }
        .navItem:hover .navItem__text {
             right: 120%;
             opacity: 1;
             visibility: visible;
        }
        .navItem:last-child {
             border-top-left-radius: 7px;
             border-top-right-radius: 7px;
        }
        .navItem .navItem__text {
             color: #1950ff;
             position: absolute;
             left: 105%;
             opacity: 0;
             visibility: hidden;
             cursor: default;
             pointer-events: none;
             font-size: 18px;
             font-weight: 500;
             white-space: nowrap;
             transition: all 0.3s ease-in-out;
        }
        .navItem svg {
             color: #fff;
             stroke-width: 2.5;
             width: 26px;
             height: 26px;
        }
        .navItem svg path {
             fill: #fff;
        }
        .navOpen .navItem {
             visibility: visible;
        }
        .navOpen .navItem:first-child {
             bottom: 60px;
             transition-duration: 0.15s;
             z-index: -1;
        }
        .navOpen .navItem:nth-child(2) {
             bottom: calc(60px * 2);
             transition-duration: 0.3s;
             z-index: -2;
        }
        .navOpen .navItem:nth-child(3) {
             bottom: calc(60px * 3);
             transition-duration: 0.45s;
             z-index: -3;
        }
        .navOpen .navItem:nth-child(4) {
             bottom: calc(60px * 4);
             transition-duration: 0.6s;
             z-index: -4;
        }
        .navOpen .navItem:last-child {
             bottom: calc(60px * 5);
             transition-duration: 0.75s;
             z-index: -5;
        }
    </style>
    
    <!-- new style for dashboard - start -->
    <style type="text/css">
        .counter_chart .card {
            /* width: 100%;*/
            width: 8rem;
            padding: 10px;
            margin: 6px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            /* text-align: center;*/
            background-color: white;
            /* display: flex;*/
            display:inline-table;
            /* align-items: center;*/
            /* justify-content: center;*/
            flex-direction: row;
            gap: 10px;
            cursor: pointer;
            height: 6rem;
            text-align: center;
        }
        .counter_chart .card h1 {
            margin: 0;
            font-size: 1.5rem;
            color: #333;
            align-self: end;
            padding-bottom: 15px;
        }
        .counter_chart .card p {
            margin: 0 0;
            font-size: 12px;
            color: #000;
            align-self: end;
        }
        .counter_chart .card img {
          width: 50px;
          margin-bottom: 15px;
          height: 50px;
        }
        .counter_chart .card.coi_s {
            border-top: 5px solid #06ADFF;
        }
        .counter_chart .card.am_s {
            border-top: 5px solid #3658FF;
        }
        .counter_chart .card.hm_s {
            border-top: 5px solid #79F;
        }
        .counter_chart .card.sv_s {
            border-top: 5px solid #49778A;
        }
        .counter_chart .card.sfv_s {
            border-top: 5px solid #86E9FF;
        }
        .counter_chart .card.ssv_s {
            border-top: 5px solid #55DDC4;
        }
        .counter_chart .card.hmm_s {
            border-top: 5px solid #CC83FF;
        }
        .counter_chart .card.de_s {
            border-top: 5px solid #02A223;
        }
        .counter_chart .card.rem_s {
            border-top: 5px solid #FFA500;
        }
        .counter_chart .card.cls_s {
            border-top: 5px solid #FF4D4D;
        }

        .calendar_dashboard {
            width: 100%;
            /* max-width: 400px;*/
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            height: 390px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .calendar_dashboard .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 16px;
            /* border-bottom: 1px solid #ddd;*/
            font-size: 16px;
            font-weight: bold;
        }

        .calendar_dashboard .calendar-body {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            padding: 5px 10px 10px 5px;
            gap: 4px;
            border-bottom: 1px solid #ddd;
        }

        .calendar_dashboard .calendar-day {
            padding: 8px 0;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }

        .calendar_dashboard .calendar-day.selected {
            background-color: #122B66;
            color: white;
        }

        .calendar_dashboard .calendar-day:hover {
            background-color: #122B66;
            color: white;
        }

        .calendar_dashboard .calendar-footer {
            padding: 10px;
            background-color: #fff;
        }

        .calendar_dashboard .events-card {
            max-height: 200px;
            overflow-y: auto;
            padding: 10px;
            /*border: 1px solid #ddd;
            border-radius: 8px;
            background: #f7f7f7;*/
            font-size: 14px;
            color: #333;
        }

        .calendar_dashboard .event {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2px 10px 2px 10px;
            margin-bottom: 10px;
            border-left: 4px solid;
            border-radius: 6px;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .calendar_dashboard .event.blue {
            border-color: #4a90e2;
        }

        .calendar_dashboard .event.orange {
            border-color: #f5a623;
        }

        .calendar_dashboard .event.green {
            border-color: #7ed321;
        }

        .calendar_dashboard .event .details {
            flex-grow: 1;
            margin-left: 10px;
        }

        .calendar_dashboard .event .details .time {
            font-weight: bold;
            margin-bottom: 4px;
        }

        .calendar_dashboard .event .details .title {
            font-size: 14px;
            margin-bottom: 4px;
        }

        .calendar_dashboard .event .details .lead {
            font-size: 12px;
            color: #888;
            margin-bottom: 2px !important;
        }

        .calendar_dashboard .event .action {
            padding: 6px 12px;
            font-size: 12px;
            color: #4a90e2;
            background: #f0f8ff;
            border: 1px solid #4a90e2;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        @media (min-width: 600px) {
            .calendar_dashboard {
            width: 100%;
            height: 390px;
            /* max-width: 600px;*/
            }

            .calendar_dashboard .calendar-body {
                gap: 6px;
            }

            .calendar_dashboard .calendar-day {
                font-size: 14px;
            }

            .calendar_dashboard .events-card {
                max-height: 250px;
            }
        }

        /* performance table for dashboard */
        /*.table-container {
          overflow-x: auto;
          margin: 0 auto;
          background: #ffffff;
          padding: 0 15px 15px 15px;
          border-radius: 8px;
          box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }*/

        .table-container-dashboard .responsive-table {
          width: 100%;
          border-collapse: collapse;
          text-align: left;
        }

        .table-container-dashboard .responsive-table thead {
          background-color: #1e2651;
          color: #fff;
        }

        .responsive-table .tbl-dash-head{
            background: #122B66 !important;
            color: #fff !important;
        }

        .table-container-dashboard .responsive-table td {
          padding: 12px 15px;
          vertical-align: middle;
        }

        .table-container-dashboard .responsive-table tbody tr:nth-child(even) {
          background-color: #f4f4f4;
        }

        .table-container-dashboard .responsive-table tbody tr:hover {
          background-color: #f0f8ff;
        }

        .table-container-dashboard .item {
          display: flex;
          align-items: center;
          gap: 10px;
        }

        .table-container-dashboard .item img {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          object-fit: cover;
        }

        .table-container-dashboard .item-info .item-name {
          font-weight: bold;
          display: block;
        }

        .table-container-dashboard .item-info .item-author {
          color: #777;
          font-size: 0.9em;
        }

        /* Progress styles */
        .table-container-dashboard .progress {
          padding: 5px 10px;
          border-radius: 15px;
          font-weight: bold;
          font-size: 0.9em;
        }

        .table-container-dashboard .progress.positive {
          color: #28a745;
          background-color: #eaf9f0;
        }

        .table-container-dashboard .progress.negative {
          color: #dc3545;
          background-color: #fdecea;
        }

        /* Status styles */
        .table-container-dashboard .status {
          padding: 5px 10px;
          border-radius: 15px;
          font-weight: bold;
          font-size: 0.9em;
        }

        .table-container-dashboard .status.in-process {
          color: #673ab7;
          background-color: #f3eaff;
        }

        .table-container-dashboard .status.on-hold {
          color: #ff9800;
          background-color: #fff3e0;
        }

        .table-container-dashboard .status.completed {
          color: #28a745;
          background-color: #eaf9f0;
        }

        /* Chart styles */
        .table-container-dashboard .chart.green {
          color: #28a745;
          font-size: 20px !important;
        }

        .table-container-dashboard .chart.red {
          color: #dc3545;
          font-size: 20px !important;
        }

        .table-container-dashboard .chart.yellow {
          color: #f08716;
          font-size: 20px !important;
        }

        /* View Icon */
        .table-container-dashboard .view {
          font-weight: bold;
          font-size: 1.2em;
          color: #aaa;
          cursor: pointer;
        }

        .table-container-dashboard .view:hover {
          color: #1e2651;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
          .table-container-dashboard .responsive-table thead {
            display: none;
          }

          .table-container-dashboard .responsive-table tbody tr {
            display: flex;
            flex-direction: column;
            gap: 10px;
          }

          .table-container-dashboard .responsive-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
          }

          .table-container-dashboard .responsive-table tbody td::before {
            content: attr(data-label);
            font-weight: bold;
          }
        }
    </style>
    <!-- new style for dashboard - end -->

</head>

<body <?php echo admin_body_class(isset($bodyclass) ? $bodyclass : ''); ?>>
    <?php hooks()->do_action('after_body_start'); ?>
    
    <div class="calling_div" id="calling_div"></div>
    <div id="incomingCalls"></div>
    <div id="sessions"></div>
    <div id="cause"></div>
    <div id="error"></div>