<?php

namespace App\Controllers;

use App\Models\PropertyModel;

class Property extends BaseController {

    public function index() {

        $model = new PropertyModel();

        $data['properties'] = $model->findAll();

        return view('properties', $data);
    }

}