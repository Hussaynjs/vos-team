<?php

namespace App\Http\Controllers;

use App\Service\UserService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    private $userService;
 public function __construct(UserService $userService){
 $this->userService = $userService;
 }

 public function create(){
    return Inertia::render();
 }

 public function store(Request $request){
    $validated = $request->validate([
        "name" => "required|string",
        'email' => 'required|email|unique:users,email'
    ]);

    $this->userService->createUser($validated);

    return Inertia::render('Home')->with('success', 'user created successfully');
 }
}
