<?php

namespace App\Http\Controllers;

use App\Service\UserService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoleController extends Controller
{
    
   
    public function create(){
       return  Inertia::render('Role/create');
    }
}
