<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function register(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:50',
            'email'=> 'required|string|email',
            'password'=> 'required|string'
        ]);
        $password = bcrypt($data['password']);

        $user =User::create([
            "name"=> $data['name'],
            "email"=> $data['email'],
            "password"=> $password
        ]);
        $token = $user->createToken('auth_token');
 
        return ['token' => $token->plainTextToken];
    }
    public function login(Request $request){
        $data = $request->validate([
            'email'=> 'required|string|email',
            'password'=> 'required|string'
        ]);

        if(Auth::attempt(['email' => $data['email'], 'password' => $data['password']])){
            $user = Auth::user();
            $token = $user->createToken('auth_token');
            return [
                
                'token' => $token->plainTextToken,
                'id' => $user->id,
                ];
        }
        else{
            return response()->json(["error" => "Unauthorized"], 401);
        }
        


    }
}
