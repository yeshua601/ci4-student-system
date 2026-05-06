<?php

namespace App\Controllers;

use App\Models\StudentModel;

class Student extends BaseController
{
    public function index()
    {
        $model = new StudentModel();
        $data['students'] = $model->findAll();
        return view('student/index', $data);
    }

    public function create()
    {
        return view('student/create');
    }

    public function store()
    {
        $model = new StudentModel();
        $model->save($this->request->getPost());
        return redirect()->to('/student');
    }

    public function edit($id)
    {
        $model = new StudentModel();
        $data['student'] = $model->find($id);
        return view('student/edit', $data);
    }

    public function update($id)
    {
        $model = new StudentModel();
        $model->update($id, $this->request->getPost());
        return redirect()->to('/student');
    }

    public function delete($id)
    {
        $model = new StudentModel();
        $model->delete($id);
        return redirect()->to('/student');
    }
}