<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\StudentModel;
use CodeIgniter\API\ResponseTrait;

class StudentApi extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $model = new StudentModel();
        $data = $model->findAll();
        return $this->respond($data, 200);
    }

    public function show($id = null)
    {
        $model = new StudentModel();
        $data = $model->find($id);
        
        if ($data) {
            return $this->respond($data, 200);
        }
        
        return $this->failNotFound('Student not found');
    }

    public function create()
    {
        $model = new StudentModel();
        $data = $this->request->getJSON(true);
        
        if ($model->insert($data)) {
            return $this->respondCreated($data, 'Student created');
        }
        
        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new StudentModel();
        $data = $this->request->getJSON(true);
        
        if ($model->find($id)) {
            if ($model->update($id, $data)) {
                return $this->respond($data, 200);
            }
            return $this->fail($model->errors());
        }
        
        return $this->failNotFound('Student not found');
    }

    public function delete($id = null)
    {
        $model = new StudentModel();
        
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['id' => $id], 'Student deleted');
        }
        
        return $this->failNotFound('Student not found');
    }
}