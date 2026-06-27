<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Fb_campaigns_model extends App_Model
{
    protected $insights_table;
    protected $campaigns_table;

    public function __construct()
    {
        parent::__construct();
        $this->insights_table  = db_prefix() . 'fb_campaign_insights';
        $this->campaigns_table = db_prefix() . 'fb_campaigns';
    }

    public function get_insights($campaign_id)
    {
        return $this->db->where('campaign_id', $campaign_id)
            ->order_by('date', 'DESC')
            ->get($this->insights_table)
            ->result_array();
    }

    public function get_by_campaign_id($campaign_id)
    {
        return $this->db->where('campaign_id', $campaign_id)
            ->get($this->campaigns_table)
            ->row();
    }

    public function save_insights($data)
    {
        $existing = $this->db
            ->where('campaign_id', $data['campaign_id'])
            ->where('date', $data['date'])
            ->get($this->insights_table)
            ->row();

        if ($existing) {
            $this->db->where('id', $existing->id);
            return $this->db->update($this->insights_table, $data);
        }

        return $this->db->insert($this->insights_table, $data);
    }

    public function get_summary($filter = null, $from = null, $to = null, $campaign_id = null, $ad_account_id = null)
    {
        $this->db->select("
            SUM(spend) as total_spent,
            SUM(leads) as total_leads,
            SUM(reach) as total_reach,
            SUM(impressions) as total_impressions,
            AVG(cpl) as avg_cpl
        ");
        $this->db->from($this->insights_table);

        if (!empty($ad_account_id)) {
            $this->db->where('ad_account_id', $ad_account_id);
        }

        if (!empty($campaign_id)) {
            $this->db->where('campaign_id', $campaign_id);
        }

        if ($filter == 'week') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($filter == 'month') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-30 days')));
        } elseif ($filter == 'year') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-1 year')));
        } elseif ($filter == 'custom') {
            if ($from) {
                $this->db->where('date >=', $from);
            }
            if ($to) {
                $this->db->where('date <=', $to);
            }
        }

        return $this->db->get()->row();
    }

    public function get_performance_chart($filter = 'month', $from = null, $to = null, $campaign_id = null, $ad_account_id = null)
    {
        $this->db->select("
            date,
            SUM(spend) as spend,
            SUM(leads) as leads,
            SUM(reach) as reach,
            SUM(impressions) as impressions,
            AVG(cpl) as cpl
        ");
        $this->db->from($this->insights_table);

        if (!empty($ad_account_id)) {
            $this->db->where('ad_account_id', $ad_account_id);
        }

        if (!empty($campaign_id)) {
            $this->db->where('campaign_id', $campaign_id);
        }

        if ($filter == 'week') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($filter == 'month') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-30 days')));
        } elseif ($filter == 'year') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-1 year')));
        } elseif ($filter == 'custom' && $from && $to) {
            $this->db->where('date >=', $from);
            $this->db->where('date <=', $to);
        }

        $this->db->group_by('date');
        $this->db->order_by('date', 'ASC');

        return $this->db->get()->result();
    }

    public function get_all_campaigns($ad_account_id = null)
    {
        $this->db->select('campaign_id, campaign_name, MIN(date) as created_date');
        $this->db->from($this->insights_table);
        $this->db->where('campaign_id IS NOT NULL', null, false);

        if (!empty($ad_account_id)) {
            $this->db->where('ad_account_id', $ad_account_id);
        }

        $this->db->group_by('campaign_id, campaign_name');
        $this->db->order_by('created_date', 'DESC');

        $results = $this->db->get()->result();

        $campaigns = [];
        foreach ($results as $row) {
            $campaigns[] = (object) [
                'campaign_id' => $row->campaign_id,
                'name'        => $row->campaign_name,
            ];
        }

        return $campaigns;
    }

    public function get_campaign_results($ad_account_id = null)
    {
        $this->db->select("
            campaign_id,
            ad_account_id,
            MAX(campaign_name) as campaign_name,
            SUM(spend) as total_spent,
            SUM(leads) as total_leads,
            SUM(reach) as total_reach,
            SUM(impressions) as total_impressions,
            SUM(investor_leads) as investor_leads,
            SUM(interested_leads) as interested_leads,
            SUM(disqualified_leads) as disqualified_leads
        ");
        $this->db->from($this->insights_table);

        if (!empty($ad_account_id)) {
            $this->db->where('ad_account_id', $ad_account_id);
        }

        $this->db->group_by('campaign_id');
        $this->db->order_by('date', 'DESC');

        $results = $this->db->get()->result();

        foreach ($results as &$row) {
            $row->campaign_name = $row->campaign_name ?? 'Unknown';
            $row->cpl           = ($row->total_leads > 0)
                ? ($row->total_spent / $row->total_leads)
                : 0;
        }

        return $results;
    }

    public function get_campaign_details($filter = null, $from = null, $to = null, $campaign_id = null, $ad_account_id = null)
    {
        $this->db->select("
            campaign_id,
            ad_account_id,
            campaign_name,
            SUM(spend) as total_spent,
            SUM(leads) as total_leads,
            SUM(reach) as total_reach,
            SUM(impressions) as total_impressions
        ");
        $this->db->from($this->insights_table);

        if (!empty($ad_account_id)) {
            $this->db->where('ad_account_id', $ad_account_id);
        }

        if (!empty($campaign_id)) {
            $this->db->where('campaign_id', $campaign_id);
        }

        if ($filter == 'week') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-7 days')));
        } elseif ($filter == 'month') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-30 days')));
        } elseif ($filter == 'year') {
            $this->db->where('date >=', date('Y-m-d', strtotime('-1 year')));
        } elseif ($filter == 'custom') {
            if (!empty($from)) {
                $this->db->where('date >=', $from);
            }
            if (!empty($to)) {
                $this->db->where('date <=', $to);
            }
        }

        $this->db->group_by('campaign_id');
        $this->db->order_by('campaign_name', 'ASC');

        return $this->db->get()->result();
    }
}
