<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\StudentModel;

class StudentController extends ResourceController
{
    public function index()
    {
        $model = new StudentModel();
        return $this->respond($model->findAll());

    }
}
