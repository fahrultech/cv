<?php

namespace App\Models;

use CodeIgniter\Model;

class KeySkills extends Model
{
    protected $table = 'key_skills';
    protected $allowedFields = ['category', 'skills'];
}
