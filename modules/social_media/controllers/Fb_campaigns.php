<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Fb_campaigns extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('fb_campaigns_model');
    }

    public function index()
    {
        if (!has_permission('social_media_report', '', 'view')) {
            access_denied('Facebook Campaigns');
        }

        $data['title'] = 'Facebook Campaigns';

        $this->load->view('admin/fb_campaigns/manage', $data);
    }

    public function sync()
    {
        if (!has_permission('social_media_report', '', 'create')) {
            access_denied('Facebook Campaign Sync');
        }

        $access_token = get_option('fb_access_token');
        $ad_account   = trim((string) ($this->input->get('ad_account_id') ?: $this->input->post('ad_account_id')));

        if (empty($access_token)) {
            set_alert('danger', 'Facebook account is not connected. Connect it from Settings → Meta API Configuration.');
            redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_campaigns'));
        }

        $expires_at = get_option('fb_token_expires_at');
        if (!empty($expires_at) && strtotime($expires_at) < time()) {
            set_alert('danger', 'Facebook access token has expired. Please reconnect from Settings → Meta API Configuration.');
            redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_campaigns'));
        }

        if (empty($ad_account)) {
            set_alert('danger', 'No Ad Account specified for sync.');
            redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_campaigns'));
        }

        $start_year = 2014;
        $end_year   = date('Y');

        for ($year = $start_year; $year <= $end_year; $year++) {
            $since = $year . '-01-01';
            $until = ($year == date('Y')) ? date('Y-m-d') : $year . '-12-31';

            $params = [
                'level'        => 'campaign',
                'fields'       => 'campaign_id,campaign_name,spend,reach,impressions,actions,cost_per_action_type,created_time',
                'time_range'   => [
                    'since' => $since,
                    'until' => $until,
                ],
                'access_token' => $access_token,
            ];

            $url      = "https://graph.facebook.com/v18.0/act_" . $ad_account . "/insights?" . http_build_query($params);
            $response = @file_get_contents($url);

            if ($response === FALSE) {
                set_alert('danger', "Unable to connect to Facebook API for year $year.");
                continue;
            }

            $result = json_decode($response, true);

            if (isset($result['error'])) {
                set_alert('danger', "Facebook API error for year $year: " . $result['error']['message']);
                continue;
            }

            if (!empty($result['data'])) {
                do {
                    foreach ($result['data'] as $row) {
                        $campaign_id   = $row['campaign_id'];
                        $campaign_name = $row['campaign_name'] ?? '';
                        $spend         = isset($row['spend']) ? (float) $row['spend'] : 0;
                        $reach         = isset($row['reach']) ? (int) $row['reach'] : 0;
                        $impressions   = isset($row['impressions']) ? (int) $row['impressions'] : 0;
                        $date          = isset($row['created_time']) ? $row['created_time'] : null;

                        $leads = 0;
                        if (!empty($row['actions'])) {
                            foreach ($row['actions'] as $action) {
                                if ($action['action_type'] === 'lead') {
                                    $leads = (int) $action['value'];
                                    break;
                                }
                            }
                            if ($leads === 0) {
                                foreach ($row['actions'] as $action) {
                                    if ($action['action_type'] === 'onsite_conversion.messaging_conversation_started_7d') {
                                        $leads = (int) $action['value'];
                                        break;
                                    }
                                }
                            }
                        }

                        $cpl = 0;
                        if (!empty($row['cost_per_action_type'])) {
                            foreach ($row['cost_per_action_type'] as $cost) {
                                if ($cost['action_type'] === 'lead') {
                                    $cpl = (float) $cost['value'];
                                    break;
                                }
                            }
                            if ($cpl === 0 && $leads > 0) {
                                foreach ($row['cost_per_action_type'] as $cost) {
                                    if ($cost['action_type'] === 'onsite_conversion.messaging_conversation_started_7d') {
                                        $cpl = (float) $cost['value'];
                                        break;
                                    }
                                }
                            }
                        }

                        if ($cpl === 0 && $leads > 0) {
                            $cpl = $spend / $leads;
                        }

                        $this->fb_campaigns_model->save_insights([
                            'campaign_id'        => $campaign_id,
                            'campaign_name'      => $campaign_name,
                            'ad_account_id'      => $ad_account,
                            'date'               => $date,
                            'spend'              => $spend,
                            'reach'              => $reach,
                            'impressions'        => $impressions,
                            'leads'              => $leads,
                            'cpl'                => $cpl,
                            'investor_leads'     => 0,
                            'interested_leads'   => 0,
                            'disqualified_leads' => 0,
                        ]);
                    }

                    if (isset($result['paging']['next'])) {
                        $next   = @file_get_contents($result['paging']['next']);
                        $result = json_decode($next, true);
                    } else {
                        $result = null;
                    }
                } while ($result);
            }
        }

        set_alert('success', 'Facebook historical campaigns synced successfully.');
        redirect(admin_url(SOCIAL_MEDIA_MODULE_NAME . '/fb_campaigns'));
    }

    public function insights($campaign_id)
    {
        if (!has_permission('social_media_report', '', 'view')) {
            access_denied('Facebook Campaign Insights');
        }

        $data['insights'] = $this->fb_campaigns_model->get_insights($campaign_id);
        $data['campaign'] = $this->fb_campaigns_model->get_by_campaign_id($campaign_id);
        $data['title']    = 'Campaign Insights';

        $this->load->view('admin/fb_campaigns/insights', $data);
    }

    public function dashboard()
    {
        if (!has_permission('social_media_report', '', 'view')) {
            access_denied('Campaign Dashboard');
        }

        $data['summary']     = $this->fb_campaigns_model->get_summary();
        $data['performance'] = $this->fb_campaigns_model->get_performance_chart();
        $data['results']     = $this->fb_campaigns_model->get_campaign_results();
        $data['title']       = 'Campaigns Dashboard';

        $this->load->view('admin/fb_campaigns/dashboard', $data);
    }

    public function get_campaigns_dropdown()
    {
        if (!has_permission('social_media_report', '', 'view')) {
            ajax_access_denied();
        }

        $ad_account_id = $this->input->post('ad_account_id');
        $campaigns     = $this->fb_campaigns_model->get_all_campaigns($ad_account_id);

        echo json_encode(['campaigns' => $campaigns]);
    }

    public function get_summary_data()
    {
        if (!has_permission('social_media_report', '', 'view')) {
            ajax_access_denied();
        }

        $filter        = $this->input->post('filter');
        $from          = $this->input->post('from');
        $to            = $this->input->post('to');
        $campaign_id   = $this->input->post('campaign_id');
        $ad_account_id = $this->input->post('ad_account_id');

        $summary = $this->fb_campaigns_model->get_summary($filter, $from, $to, $campaign_id, $ad_account_id);

        if (!$summary) {
            echo json_encode([
                'total_spent'       => 0,
                'total_leads'       => 0,
                'total_reach'       => 0,
                'total_impressions' => 0,
                'avg_cpl'           => 0,
            ]);
            exit;
        }

        echo json_encode($summary);
    }

    public function get_campaign_results_table()
    {
        if (!has_permission('social_media_report', '', 'view')) {
            ajax_access_denied();
        }

        $filter        = $this->input->post('filter');
        $from          = $this->input->post('from');
        $to            = $this->input->post('to');
        $campaign_id   = $this->input->post('campaign_id');
        $ad_account_id = $this->input->post('ad_account_id');

        $results = $this->fb_campaigns_model->get_campaign_details($filter, $from, $to, $campaign_id, $ad_account_id);

        $data = [];
        foreach ($results as $row) {
            $cpl    = ($row->total_leads > 0) ? ($row->total_spent / $row->total_leads) : 0;
            $data[] = [
                $row->campaign_name ?: 'Unknown',
                '-',
                '<span class="label label-info">Facebook</span>',
                number_format($row->total_spent, 2),
                $row->total_leads,
                number_format($cpl, 2),
                $row->total_reach,
                $row->total_impressions,
            ];
        }

        echo json_encode(['data' => $data]);
        die();
    }

    public function get_campaign_breakdown_table()
    {
        if (!has_permission('social_media_report', '', 'view')) {
            ajax_access_denied();
        }

        $ad_account_id = $this->input->post('ad_account_id') ?: $this->input->get('ad_account_id');
        $results       = $this->fb_campaigns_model->get_campaign_results($ad_account_id);

        $data = [];
        foreach ($results as $row) {
            $data[] = [
                $row->campaign_id,
                $row->campaign_name ?: 'Unknown',
                '<span class="label label-info">Facebook</span>',
                $row->total_leads,
                number_format($row->cpl, 2),
                number_format($row->total_spent, 2),
                $row->total_reach,
                $row->total_impressions,
            ];
        }

        echo json_encode(['data' => $data]);
        die();
    }

    public function get_performance_chart_data()
    {
        if (!has_permission('social_media_report', '', 'view')) {
            ajax_access_denied();
        }

        $type          = $this->input->post('type') ?? 'spend';
        $filter        = $this->input->post('filter') ?? 'month';
        $from          = $this->input->post('from');
        $to            = $this->input->post('to');
        $campaign_id   = $this->input->post('campaign_id');
        $ad_account_id = $this->input->post('ad_account_id');

        $data = $this->fb_campaigns_model->get_performance_chart($filter, $from, $to, $campaign_id, $ad_account_id);

        if ($filter == 'custom' && $from && $to) {
            $start = $from;
            $end   = $to;
        } elseif ($filter == 'week') {
            $start = date('Y-m-d', strtotime('-7 days'));
            $end   = date('Y-m-d');
        } elseif ($filter == 'year') {
            $start = date('Y-m-d', strtotime('-1 year'));
            $end   = date('Y-m-d');
        } else {
            $start = date('Y-m-d', strtotime('-30 days'));
            $end   = date('Y-m-d');
        }

        $period = new DatePeriod(
            new DateTime($start),
            new DateInterval('P1D'),
            (new DateTime($end))->modify('+1 day')
        );

        $all_dates = [];
        foreach ($period as $date) {
            $all_dates[$date->format('Y-m-d')] = [
                'spend'       => 0,
                'leads'       => 0,
                'reach'       => 0,
                'impressions' => 0,
                'cpl'         => 0,
            ];
        }

        foreach ($data as $row) {
            $date = $row->date;
            if (isset($all_dates[$date])) {
                $all_dates[$date] = [
                    'spend'       => (float) $row->spend,
                    'leads'       => (int) $row->leads,
                    'reach'       => (int) $row->reach,
                    'impressions' => (int) $row->impressions,
                    'cpl'         => (float) $row->cpl,
                ];
            }
        }

        $labels = [];
        $values = [];

        foreach ($all_dates as $date => $row) {
            $labels[] = date('d M Y', strtotime($date));

            switch ($type) {
                case 'leads':
                    $values[] = $row['leads'];
                    break;
                case 'reach':
                    $values[] = $row['reach'];
                    break;
                case 'impressions':
                    $values[] = $row['impressions'];
                    break;
                case 'cpl':
                    $values[] = $row['cpl'];
                    break;
                case 'spend':
                default:
                    $values[] = $row['spend'];
                    break;
            }
        }

        echo json_encode([
            'labels' => $labels,
            'values' => $values,
        ]);
    }
}
