<?php

namespace app\services\contact_cards;

use app\services\AbstractKanban;

class ContactcardKanban extends AbstractKanban
{
    protected function table()
    {
        return 'leads';
    }

    public function defaultSortDirection()
    {
        return get_option('default_leads_kanban_sort_type');
    }

    public function defaultSortColumn()
    {
        return get_option('default_leads_kanban_sort');
    }

    public function limit()
    {
        return get_option('leads_kanban_limit');
    }

    protected function findAssigned($q)
    {
        $this->ci->db->where('assigned = ' . $q);
        return $this;
    }

    protected function findSource($q)
    {
        $this->ci->db->where('source = ' . $q);
        return $this;
    }

    protected function findCountry($q)
    {
        $this->ci->db->where('country = ' . $q);
        return $this;
    }

    protected function findFlan($q)
    {
        $this->ci->db->where('default_language LIKE "'.$q. '%"');
        return $this;
    }

    protected function findDates($d,$s,$e)
    {
        $start_date = date('Y-m-d H:i:s',strtotime($s. ' 00:00:00'));
        $end_date   = date('Y-m-d H:i:s',strtotime($e. ' 23:59:59'));
        $this->ci->db->where($d .' >="' . $start_date . '" AND '.$d .' <="' . $end_date.'"');
        return $this;
    }

    protected function applySearchQuery($q)
    {
        if (!startsWith($q, '#')) {
            $q = $this->ci->db->escape_like_str($this->q);
            $this->ci->db->where('(' . db_prefix() . 'leads.name LIKE "%' . $q . '%" ESCAPE \'!\' OR ' . db_prefix() . 'leads_sources.name LIKE "%' . $q . '%" ESCAPE \'!\' OR ' . db_prefix() . 'leads.email LIKE "%' . $q . '%" ESCAPE \'!\' OR ' . db_prefix() . 'leads.phonenumber LIKE "%' . $q . '%" ESCAPE \'!\' OR ' . db_prefix() . 'leads.company LIKE "%' . $q . '%" ESCAPE \'!\' OR CONCAT(' . db_prefix() . 'staff.firstname, \' \', ' . db_prefix() . 'staff.lastname) LIKE "%' . $q . '%" ESCAPE \'!\')');
        } else {
            $this->ci->db->where(db_prefix() . 'leads.id IN
                (SELECT rel_id FROM ' . db_prefix() . 'taggables WHERE tag_id IN
                (SELECT id FROM ' . db_prefix() . 'tags WHERE name="' . $this->ci->db->escape_str(strafter($search, '#')) . '")
                AND ' . db_prefix() . 'taggables.rel_type=\'lead\' GROUP BY rel_id HAVING COUNT(tag_id) = 1)
                ');
        }

        return $this;
    }

    // protected function initiateQuery()
    // {
    //     // echo $this->assigned.'1';die;
    //     $this->ci->db->select(db_prefix() . 'leads.title, ' . db_prefix() . 'leads.website, ' . db_prefix() . 'leads.lead_value, ' . db_prefix() . 'leads.address, ' . db_prefix() . 'leads.city, ' . db_prefix() . 'leads.state, ' . db_prefix() . 'leads.country, ' . db_prefix() . 'leads.zip, ' . db_prefix() . 'leads.name as lead_name,' . db_prefix() . 'leads_sources.name as source_name,' . db_prefix() . 'leads.id as id,' . db_prefix() . 'leads.assigned,' . db_prefix() . 'leads.email,' . db_prefix() . 'leads.phonenumber,' . db_prefix() . 'leads.company,' . db_prefix() . 'leads.dateadded,' . db_prefix() . 'leads.status,' . db_prefix() . 'leads.lastcontact,(SELECT COUNT(*) FROM ' . db_prefix() . 'clients WHERE leadid=' . db_prefix() . 'leads.id) as is_lead_client, (SELECT COUNT(id) FROM ' . db_prefix() . 'files WHERE rel_id=' . db_prefix() . 'leads.id AND rel_type="lead") as total_files, (SELECT COUNT(id) FROM ' . db_prefix() . 'notes WHERE rel_id=' . db_prefix() . 'leads.id AND rel_type="lead") as total_notes,(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'leads.id and rel_type="lead" ORDER by tag_order ASC) as tags');
    //     $this->ci->db->from('leads');
    //     $this->ci->db->join(db_prefix() . 'leads_sources', db_prefix() . 'leads_sources.id=' . db_prefix() . 'leads.source');
    //     $this->ci->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'leads.assigned', 'left');
    //     $this->ci->db->where('status', $this->status);
    //     $this->ci->db->where('is_approved',1);

    //     if (!has_permission('leads', '', 'view')) {
    //         // $this->ci->db->where('(assigned = ' . get_staff_user_id() . ' OR addedfrom=' . get_staff_user_id() . ' OR is_public=1)');
    //         $this->ci->db->where('assigned = ' . get_staff_user_id());
    //     }
    //     else
    //     {
    //         $this->ci->db->where('assigned >', 0);
    //     }

    //     return $this;
    // }

    protected function initiateQuery()
{
    $this->ci->db->select(db_prefix() . 'leads.title, ' 
        . db_prefix() . 'leads.website, '
        . db_prefix() . 'leads.lead_value, '
        . db_prefix() . 'leads.address, '
        . db_prefix() . 'leads.city, '
        . db_prefix() . 'leads.state, '
        . db_prefix() . 'leads.country, '
        . db_prefix() . 'leads.zip, '
        . db_prefix() . 'leads.name as lead_name, '
        . db_prefix() . 'leads_sources.name as source_name, '
        . db_prefix() . 'leads.id as id, '
        . db_prefix() . 'leads.assigned, '
        . db_prefix() . 'leads.email, '
        . db_prefix() . 'leads.phonenumber, '
        . db_prefix() . 'leads.company, '
        . db_prefix() . 'leads.dateadded, '
        . db_prefix() . 'leads.status, '
        . db_prefix() . 'leads.lastcontact, '
        . '(SELECT COUNT(*) FROM ' . db_prefix() . 'clients WHERE leadid=' . db_prefix() . 'leads.id) as is_lead_client, '
        . '(SELECT COUNT(id) FROM ' . db_prefix() . 'files WHERE rel_id=' . db_prefix() . 'leads.id AND rel_type="lead") as total_files, '
        . '(SELECT COUNT(id) FROM ' . db_prefix() . 'notes WHERE rel_id=' . db_prefix() . 'leads.id AND rel_type="lead") as total_notes, '
        . '(SELECT GROUP_CONCAT(name SEPARATOR ",") FROM ' . db_prefix() . 'taggables JOIN ' . db_prefix() . 'tags ON ' . db_prefix() . 'taggables.tag_id = ' . db_prefix() . 'tags.id WHERE rel_id = ' . db_prefix() . 'leads.id and rel_type="lead" ORDER BY tag_order ASC) as tags, '
        // <<< ADD THIS LINE FOR RECORDING LINK
        . '(SELECT recording_link FROM ' . db_prefix() . 'call_log WHERE ' . db_prefix() . 'call_log.leadid = ' . db_prefix() . 'leads.id ORDER BY id DESC LIMIT 1) as recording_link'
    );

    $this->ci->db->from('leads');
    $this->ci->db->join(db_prefix() . 'leads_sources', db_prefix() . 'leads_sources.id=' . db_prefix() . 'leads.source');
    $this->ci->db->join(db_prefix() . 'staff', db_prefix() . 'staff.staffid=' . db_prefix() . 'leads.assigned', 'left');
    $this->ci->db->where('status', $this->status);
    $this->ci->db->where('is_approved',1);

    if (!has_permission('leads', '', 'view')) {
        $this->ci->db->where('assigned = ' . get_staff_user_id());
    } else {
        $this->ci->db->where('assigned >', 0);
    }

    return $this;
}

}
