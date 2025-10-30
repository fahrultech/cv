<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Education;

class EducationController extends BaseController
{
    public function index()
    {
        $model = new Education();
        $data['education'] = $model->findAll();

        return view('admin/education/index', $data);
    }

    public function new()
    {
        return view('admin/education/new');
    }

    public function create()
    {
        $model = new Education();
        $data = $this->request->getPost();
        $model->insert($data);

        return redirect()->to('admin/education');
    }

    public function edit($id)
    {
        $model = new Education();
        $data['edu'] = $model->find($id);

        return view('admin/education/edit', $data);
    }

    public function update($id)
    {
        $model = new Education();
        $data = $this->request->getPost();
        $model->update($id, $data);

        return redirect()->to('admin/education');
    }

    public function delete($id)
    {
        $model = new Education();
        $model->delete($id);

        return redirect()->to('admin/education');
    }
}
