<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Define constant to skip App library initialization
define('RUNNING_MIGRATION', true);

class Migrate extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // Only allow CLI execution for security
        if (!is_cli()) {
            show_error('This controller can only be accessed via command line.', 403);
        }
    }

    public function index()
    {
        echo "Starting database migrations...\n\n";
        
        // Load the Migration library
        $this->load->library('migration');

        // Run all migrations to the latest version
        if ($this->migration->latest() === FALSE) {
            // Show error if migration fails
            echo "Migration failed!\n";
            echo "Error: " . $this->migration->error_string() . "\n";
            exit(1);
        } else {
            // Success message
            echo "\nAll migrations applied successfully!\n";
            
            // Get current version from database
            $current_version = $this->db->get(db_prefix() . 'migrations')->row()->version;
            echo "Database is now at version: " . $current_version . "\n";
        }
    }
    
    public function version($version = null)
    {
        // Load the Migration library
        $this->load->library('migration');
        
        if ($version === null) {
            // Get current version from database
            $current_version = $this->db->get(db_prefix() . 'migrations')->row()->version;
            echo "Current database version: " . $current_version . "\n";
            return;
        }
        
        echo "Migrating to version: $version\n";
        
        if ($this->migration->version($version) === FALSE) {
            echo "Migration failed!\n";
            echo "Error: " . $this->migration->error_string() . "\n";
            exit(1);
        } else {
            echo "Successfully migrated to version: $version\n";
        }
    }
    
    public function rollback($version = null)
    {
        // Load the Migration library
        $this->load->library('migration');
        
        if ($version === null) {
            echo "Please specify the version to rollback to.\n";
            echo "Usage: php index.php migrate rollback <version>\n";
            echo "Example: php index.php migrate rollback 300\n\n";
            
            // Show current version
            $current_version = $this->db->get(db_prefix() . 'migrations')->row()->version;
            echo "Current database version: " . $current_version . "\n";
            return;
        }
        
        echo "Rolling back to version: $version\n";
        
        if ($this->migration->version($version) === FALSE) {
            echo "Rollback failed!\n";
            echo "Error: " . $this->migration->error_string() . "\n";
            exit(1);
        } else {
            echo "Successfully rolled back to version: $version\n";
        }
    }
}
