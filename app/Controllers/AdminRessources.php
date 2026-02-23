<?php

namespace App\Controllers;

use App\Models\RessourcesModel;

class AdminRessources extends BaseController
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
        $data['ressources'] = $model->findAll();

        echo view('partials/header', $this->get_params_for_header());
        echo view('admin/ressources/index', $data);
        echo view('partials/footer');
    }

    public function new()
    {
        if ($r = $this->requireAdmin()) return $r;

        echo view('partials/header', $this->get_params_for_header());
        echo view('admin/ressources/form');
        echo view('partials/footer');
    }

    public function create()
    {
        if ($r = $this->requireAdmin()) return $r;

        $model = new RessourcesModel();

        $data = $this->request->getPost();

        $file = $this->request->getFile('image_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $newName);     // => public/uploads
            $data['image_src'] = '/uploads/' . $newName;   // stocké en DB
        }

        $model = new \App\Models\RessourcesModel();
        $model->insert($data);

        return redirect()->to('/admin/ressources'); 
    }

    public function edit($id)
    {
        if ($r = $this->requireAdmin()) return $r;

        $model = new RessourcesModel();
        $data['ressource'] = $model->find($id);

        echo view('partials/header', $this->get_params_for_header());
        echo view('admin/ressources/form', $data);
        echo view('partials/footer');
    }

    public function update($id)
    {
        if ($r = $this->requireAdmin()) return $r;

        $model = new RessourcesModel();
        $data = $this->request->getPost();

        $file = $this->request->getFile('image_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads', $newName);
            $data['image_src'] = '/uploads/' . $newName;
        }

        $model->update($id, $data);
        return redirect()->to('/admin/ressources');
    }

    public function delete($id)
    {
        if ($r = $this->requireAdmin()) return $r;

        $model = new RessourcesModel();
        $model->delete($id);

        return redirect()->to('/admin/ressources');
    }
}