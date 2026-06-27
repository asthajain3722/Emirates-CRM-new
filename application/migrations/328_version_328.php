<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Version_328 extends CI_Migration
{
    public function up()
    {
        // First, check if the column exists to avoid errors, though it should.
        if (!$this->db->field_exists('property_reference', db_prefix() . 'properties')) {
            return;
        }

        // Handle existing duplicates by appending ID
        $sql = "SELECT property_reference, COUNT(*) as count 
                FROM " . db_prefix() . "properties 
                GROUP BY property_reference 
                HAVING count > 1";

        $duplicates = $this->db->query($sql)->result();

        foreach ($duplicates as $duplicate) {
            $ref = $duplicate->property_reference;
            // Get all rows with this reference, ordered by ID so we keep the oldest one intact
            $rows = $this->db->where('property_reference', $ref)
                ->order_by('id', 'asc')
                ->get(db_prefix() . 'properties')
                ->result();

            // Skip the first one (oldest), update the rest
            $first = true;
            foreach ($rows as $row) {
                if ($first) {
                    $first = false;
                    continue;
                }

                // Update with new unique reference
                $new_ref = $ref . '-' . $row->id;
                $this->db->where('id', $row->id);
                $this->db->update(db_prefix() . 'properties', ['property_reference' => $new_ref]);
            }
        }

        // Now add the unique constraint
        // Using direct query for better control over the constraint name
        // Check if index already exists to be safe
        $indexes = $this->db->query("SHOW INDEX FROM " . db_prefix() . "properties WHERE Key_name = 'unique_property_reference'")->result();

        if (empty($indexes)) {
            $this->db->query('ALTER TABLE `' . db_prefix() . 'properties` ADD CONSTRAINT `unique_property_reference` UNIQUE (`property_reference`);');
        }
    }

    public function down()
    {
        if ($this->db->field_exists('property_reference', db_prefix() . 'properties')) {
            $this->db->query('ALTER TABLE `' . db_prefix() . 'properties` DROP INDEX `unique_property_reference`;');
        }
    }
}
