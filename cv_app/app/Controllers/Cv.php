<?php

namespace App\Controllers;

use App\Models\PersonalDetails;
use App\Models\WorkExperience;
use App\Models\KeySkills;
use App\Models\Education;

class Cv extends BaseController
{
    public function index()
    {
        $personalDetailsModel = new PersonalDetails();
        $workExperienceModel = new WorkExperience();
        $keySkillsModel = new KeySkills();
        $educationModel = new Education();

        $data = [
            'personal_details' => $personalDetailsModel->first(),
            'work_experience' => $workExperienceModel->findAll(),
            'key_skills' => $keySkillsModel->findAll(),
            'education' => $educationModel->findAll(),
        ];

        return view('cv_view', $data);
    }
}
