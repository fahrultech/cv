<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PersonalDetails;

class PersonalDetailsController extends BaseController
{
    public function edit()
    {
        $model = new PersonalDetails();
        $data['details'] = $model->first();

        return view('admin/personal_details/edit', $data);
    }

    public function update()
    {
        $model = new PersonalDetails();
        $data = $this->request->getPost();

        $details = $model->first();
        if ($details) {
            $model->update($details['id'], $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('admin/personal-details');
    }
}
