<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        return view('admin.users.list');
    }
    public function createUser(){
        return view('admin.users.create');
    }
    public function updateUser(){
        return view('admin.users.update');
    }
}
