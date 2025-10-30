<?php

namespace App\Models;

use CodeIgniter\Model;

class WorkExperience extends Model
{
    protected $table = 'work_experience';
    protected $allowedFields = ['job_title', 'company_name', 'start_date', 'end_date', 'location', 'description', 'tech_stack', 'logo'];
}
