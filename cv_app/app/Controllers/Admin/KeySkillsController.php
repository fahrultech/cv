<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KeySkills;

class KeySkillsController extends BaseController
{
    public function index()
    {
        $model = new KeySkills();
        $data['skills'] = $model->findAll();

        return view('admin/key_skills/index', $data);
    }

    public function new()
    {
        return view('admin/key_skills/new');
    }

    public function create()
    {
        $model = new KeySkills();
        $data = $this->request->getPost();
        $model->insert($data);

        return redirect()->to('admin/key-skills');
    }

    public function edit($id)
    {
        $model = new KeySkills();
        $data['skill'] = $model->find($id);

        return view('admin/key_skills/edit', $data);
    }

    public function update($id)
    {
        $model = new KeySkills();
        $data = $this->request->getPost();
        $model->update($id, $data);

        return redirect()->to('admin/key-skills');
    }

    public function delete($id)
    {
        $model = new KeySkills();
        $model->delete($id);

        return redirect()->to('admin/key-skills');
    }
}
