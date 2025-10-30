<?php

namespace App\Models;

use CodeIgniter\Model;

class Education extends Model
{
    protected $table = 'education';
    protected $allowedFields = ['institution', 'degree', 'date_range'];
}
