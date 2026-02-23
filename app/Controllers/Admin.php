<?php

namespace App\Controllers;

use App\Models\RessourcesModel;

class Admin extends BaseController
{
    private function requireAdmin()
    {
        if (!$this->session->get('logged_user')) {
            return redirect()->to('/account/login');
        }
        return null;
    }

    public function index()
    {
        if ($r = $this->requireAdmin()) return $r;

        $model = new RessourcesModel();
        $data['ressources'] = $model->findAll(); // toutes

        echo view('partials/header', $this->get_params_for_header());
        echo view('admin/index', $data);
        echo view('partials/footer', $this->get_params_for_footer());
    }
}