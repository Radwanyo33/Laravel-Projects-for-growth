<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegistrationModel;
class RegistrationController extends Controller
{
    public function onRegister(Request $request){
        $firstname = $request->input('firstname');
        $lastname = $request->input('lastname');
        $username = $request->input('username');
        $gender = $request->input('gender');
        $city = $request->input('city');
        $password = $request->input('password');

        $userCount = RegistrationModel::where('username',$username)->count();

        if($userCount!=0){
            return "User already exists.. Try a new username";
        }else{
            $result = RegistrationModel::insert([
                'firstname'=>$firstname,
                'lastname'=>$lastname,
                'username'=>$username,
                'gender'=>$gender,
                'city'=>$city,
                'password'=>$password
            ]);

            if ($result==true){return "Registration Successfull";}
            else{return "Registration failed.Try again later";}
        }
    }
}
