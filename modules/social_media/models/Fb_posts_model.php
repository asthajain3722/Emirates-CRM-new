<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Fb_posts_model extends App_Model
{
    protected $table;

    public function __construct()
    {
        parent::__construct();
        $this->table = db_prefix() . 'fb_posts';
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function get($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function get_all($page_id = null)
    {
        if (!empty($page_id)) {
            $this->db->where('page_id', $page_id);
        }

        $this->db->order_by('dateadded', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
