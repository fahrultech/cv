<?php

namespace App\Models;

use CodeIgniter\Model;

class PersonalDetails extends Model
{
    protected $table = 'personal_details';
    protected $allowedFields = ['name', 'title', 'location', 'email', 'mobile', 'summary'];
}
