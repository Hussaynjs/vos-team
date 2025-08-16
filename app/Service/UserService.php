<?php

namespace App\Service;

use App\Interface\userRepoInterface;
use App\Models\User;
use App\Repository\UserRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService 
{
    /**
     * Create a new class instance.
     */
    private $userRepository;
    public function __construct(UserRepository $userRepository)
    {
       $this->userRepository = $userRepository;
    }

    public function createUser(array $data){
        $data['password'] = Hash::make($data['password']);

        return $this->userRepository->create($data);
    }

    public function updateUser(array $data){
      $user = $this->userRepository->updateUser($data);
      if(!$user){
           ValidationException::withMessages([
            "name" => ['message' => "no user found"]
          ]);
      }
      return $this->userRepository->updateUser($data);
    }
}
