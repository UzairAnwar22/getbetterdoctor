<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Enums\RolesEnum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CommonController extends Controller
{
    use ApiResponse;

    public function checkEmailExists(Request $request, $id = null)
    {
        $email = $request->input('email');
        $user = User::where('email', $email);
        if($id){
            $user = $user->where('id', '!=', $id);
        }
        $user = $user->exists();
        if($user){
            return response()->json(sprintf('The email "%s" already exists.', $email));
        }

        return response()->json(true);

    }
}
