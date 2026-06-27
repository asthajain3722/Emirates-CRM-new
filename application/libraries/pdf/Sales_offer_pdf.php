<?php

defined('BASEPATH') or exit('No direct script access allowed');

include_once(__DIR__ . '/App_pdf.php');

class Sales_offer_pdf extends App_pdf
{
    protected $contract;

    public function __construct($project)
    {
        // $this->load_language($contract->client);
        // $contract                = hooks()->apply_filters('contract_html_pdf_data', $contract);
        $GLOBALS['project_pdf'] = $project;

        parent::__construct();

        $this->project = $project;
        // Use project_name for local properties (backwards compatible with API 'name')
        $title = isset($this->project['project_name']) ? $this->project['project_name'] : (isset($this->project['name']) ? $this->project['name'] : 'Property');
        $this->SetTitle($title);
    }

    public function prepare()
    {
        $this->set_view_vars('project', $this->project);

        return $this->build();
    }

    protected function type()
    {
        return 'project';
    }

    protected function file_path()
    {
        $customPath = APPPATH . 'views/themes/' . active_clients_theme() . '/views/my_projectpdf.php';
        $actualPath = APPPATH . 'views/themes/' . active_clients_theme() . '/views/projectpdf.php';

        if (file_exists($customPath)) {
            $actualPath = $customPath;
        }

        return $actualPath;
    }
}
