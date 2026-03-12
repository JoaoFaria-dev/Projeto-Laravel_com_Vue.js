<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function delete(User $user)
    {
        return $user->email === 'joao@email.com';
    }

    public function update(User $user, ?User $model = null){

        if(!$model){
            return false;
        }
        
        return $user->id === $model->id;
    }
}
