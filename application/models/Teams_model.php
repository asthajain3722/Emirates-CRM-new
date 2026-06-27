<?php

use app\services\AbstractKanban;

defined('BASEPATH') or exit('No direct script access allowed');

class Teams_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Add new team
     * @param mixed $data team data
     */
    public function add_team()
    {
        $data = array(
            'team_name' => $this->input->post('name'),
            'team_manager' => $this->input->post('team_manager'),
            'team_members' => implode(",",$this->input->post('team_members')),
            'color' => $this->input->post('color')
        );
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->insert(db_prefix().'teams', $data);
        $insert_id = $this->db->insert_id();
        if ($insert_id) {

            // need to update the team id on staff table.
            $this->db->reset_query(); $this->db->cache_off();
            $this->db->where('staffid',$this->input->post('team_manager'));
            $this->db->update(db_prefix().'staff',array('team_id' => $insert_id));

            log_activity('New Team Added [TeamID: ' . $insert_id . ', Name: ' . $this->input->post('name') . ']');
        }

        return $insert_id;
    }

    /**
     * Update team
     * @param  mixed $data team data
     * @param  mixed $id     team id
     * @return boolean
     */
    public function update_team($id)
    {
        $data = array(
            'team_name' => $this->input->post('name'),
            'team_manager' => $this->input->post('team_manager'),
            'team_members' => implode(",",$this->input->post('team_members')),
            'color' => $this->input->post('color')
        );

        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('team_id', $id);
        $this->db->update(db_prefix().'teams', $data);

        if ($this->db->affected_rows() > 0) {
            // need to update the staff manager if it's new.
            if(intval($this->input->post('team_manager')) != intval($this->input->post('old_manager')))
            {
                // need to update the team id on staff table.
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('staffid',$this->input->post('old_manager'));
                $this->db->update(db_prefix().'staff',array('team_id' => 0));

                // need to update the team id on staff table.
                $this->db->reset_query(); $this->db->cache_off();
                $this->db->where('staffid',$this->input->post('team_manager'));
                $this->db->update(db_prefix().'staff',array('team_id' => $id));
            }

            log_activity('Team Updated [TeamID: ' . $id . ', Name: ' . $this->input->post('name') . ']');

            return true;
        }

        return false;
    }

    /**
     * Delete lead source from database
     * @param  mixed $id source id
     * @return mixed
     */
    public function delete_team($id)
    {
        // need to remove staff team id first
        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('team_id', $id);
        $team_data = $this->db->get(db_prefix().'teams');

        if($team_data->num_rows() > 0)
        {
            $team_details = $team_data->row();

            $this->db->reset_query(); $this->db->cache_off();
            $this->db->where('staffid',$team_details->team_manager);
            $this->db->update(db_prefix().'staff',array('team_id' => 0));
        }

        $this->db->reset_query(); $this->db->cache_off();
        $this->db->where('team_id', $id);
        $this->db->delete(db_prefix() . 'teams');
        if ($this->db->affected_rows() > 0) {
            log_activity('Team Deleted [TeamID: ' . $id . ']');
            return true;
        }

        return false;
    }
}