<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\WorkExperience;

class WorkExperienceController extends BaseController
{
    public function index()
    {
        $model = new WorkExperience();
        $data['experience'] = $model->findAll();

        return view('admin/work_experience/index', $data);
    }

    public function new()
    {
        return view('admin/work_experience/new');
    }

    public function create()
    {
        $model = new WorkExperience();
        $data = $this->request->getPost();

        $img = $this->request->getFile('logo');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $validated = $this->validate([
                'logo' => [
                    'uploaded[logo]',
                    'mime_in[logo,image/jpg,image/jpeg,image/png]',
                    'max_size[logo,4096]',
                ],
            ]);

            if ($validated) {
                $newName = $img->getRandomName();
                $img->move(FCPATH . 'uploads', $newName);
                $data['logo'] = 'uploads/' . $newName;
            }
        }

        $model->insert($data);

        return redirect()->to('admin/work-experience');
    }

    public function edit($id)
    {
        $model = new WorkExperience();
        $data['job'] = $model->find($id);

        return view('admin/work_experience/edit', $data);
    }

    public function update($id)
    {
        $model = new WorkExperience();
        $data = $this->request->getPost();

        $img = $this->request->getFile('logo');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $validated = $this->validate([
                'logo' => [
                    'uploaded[logo]',
                    'mime_in[logo,image/jpg,image/jpeg,image/png]',
                    'max_size[logo,4096]',
                ],
            ]);

            if ($validated) {
                $newName = $img->getRandomName();
                $img->move(FCPATH . 'uploads', $newName);
                $data['logo'] = 'uploads/' . $newName;
            }
        }

        $model->update($id, $data);

        return redirect()->to('admin/work-experience');
    }

    public function delete($id)
    {
        $model = new WorkExperience();
        $model->delete($id);

        return redirect()->to('admin/work-experience');
    }
}
