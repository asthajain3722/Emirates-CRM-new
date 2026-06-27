<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Campaigns_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get announcements
     * @param  string $id    optional id
     * @param  array  $where perform where
     * @param  string $limit
     * @return mixed
     */
    public function get($id = '', $where = [], $limit = '')
    {
        $this->db->where($where);

        if (is_numeric($id)) {
            $this->db->where('campaign_id', $id);

            return $this->db->get(db_prefix() . 'campaigns')->row();
        }
        else
        {
            $campaigns = $this->db->get(db_prefix().'campaigns')->result();
        }
        
        return $campaigns;
    }
}
