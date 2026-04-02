<?php 

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\StudentModel;

class Student extends BaseController
{
    public function index()
    {
        $model = new StudentModel();
        $keyword = $this->request->getGet('search');

        if ($keyword) {
            $students = $model
                ->like('name', $keyword)
                ->orLike('email', $keyword)
                ->paginate(5);
        } else {
            $students = $model->paginate(5);
        }

        return view('student/list', [
            'students' => $students,
            'pager' => $model->pager
        ]);
    }
    public function create()
    {
        return view('student/form');
    }

    public function store()
    {
        $model = new StudentModel();
        $data = $this->request->getPost();
        $model->insert($data);

        return redirect()->to(site_url('students'));
    }

    public function edit($id)
    {
        $model = new StudentModel();
        $model->update($id, $this->request->getPost());

        return redirect()->to(site_url('students'));
    }
    public function delete($id)
    {
        $model = new StudentModel();
        $model->delete($id);

        return redirect()->to(site_url('students'));
    }
}
