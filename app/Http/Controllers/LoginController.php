<?php

namespace App\Http\Controllers;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use App\Models\RegistrationModel;
class LoginController extends Controller
{

    public function onLogin(Request $request){
        $username = $request->input('username');
        $password = $request->input('password');

        $userCount = RegistrationModel::where(['username'=>$username,'password'=>$password])->count();

        if($userCount==1){
            $key=env('TOKEN_KEY');
            $payload = [
                'site' => 'http://demo.com',
                'user' => $username,
                'iat' => time(),
                'exp' => time()+3600
            ];
            $jwt = JWT::encode($payload, $key, 'HS256');

            return response()->json(['TOKEN'=>$jwt,'Status'=>'Login Success']);
        }else{
            return "Wrong username or password";
        }
    }
}
