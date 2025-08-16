<?php

namespace App\Repository;

use App\Models\User;

class UserRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }

    public function create(array $data){
        return User::create($data);
    }
    public function updateUser(array $data){
        return User::where('id', $data['id'])->update($data);
    }

    public function getUser(array $data){
        return User::where('email', $data['email'])->first();
    }
}
