<?php

namespace App\Controllers;

class Api extends BaseController
{
    public function students()
    {
        return $this->response->setJSON(['message' => 'From Api Controller']);
    }
}