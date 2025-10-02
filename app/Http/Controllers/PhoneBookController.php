<?php

namespace App\Http\Controllers;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use App\Models\PhoneBookDetailsModel;

class PhoneBookController extends Controller
{
    public function onSelect(Request $request){

        $token = $request->input('access_token');
        $key=env('TOKEN_KEY');
        $decoded = JWT::decode($token, new Key($key, 'HS256'));
        $decoded_array = (array)$decoded;
        $user = $decoded_array['user'];

        $result = PhoneBookDetailsModel::where('username',$user)->get();
        return $result;
    }

    public function onInsert(Request $request){
        $token = $request->input('access_token');
        $key=env('TOKEN_KEY');
        $decoded = JWT::decode($token, new Key($key, 'HS256'));
        $decoded_array = (array)$decoded;
        
        $user = $decoded_array['user'];
        $name = $request->input('name');
        $one = $request->input('one');
        $two = $request->input('two');
        $email = $request->input('email');

        $result = PhoneBookDetailsModel::insert([
            'name'=> $name,
            'username' => $user,
            'phone_number_one' => $one,
            'phone_number_two' => $two,
            'email' => $email
        ]);
        if($result == true){return "Data has been entered succefully";}
        else{return "Data cannot be entered";}
    }

    public function onUpdate(Request $request){
        $token = $request->input('access_token');
        $key=env('TOKEN_KEY');
        $decoded = JWT::decode($token, new Key($key, 'HS256'));
        $decoded_array = (array)$decoded;

        $user = $decoded_array['user'];
        $name = $request->input('name');
        $one = $request->input('one');
        $two = $request->input('two');
        $email = $request->input('email');

        $result = PhoneBookDetailsModel::where(['phone_number_one'=>$one,'username'=>$user])
        ->update([
            'name'=> $name,
            'phone_number_one'=> $one,
            'phone_number_two'=> $two,
            'email'=> $email
        ]);
        if($result==true){return "Data of your Mobile number: {$one} has been updated successfully";}
        else{"Data of your Mobile number: {$one} cannot be updated";}
        
    }

    public function onDelete(Request $request){
        $token = $request->input('access_token');
        $key=env('TOKEN_KEY');
        $decoded = JWT::decode($token, new Key($key, 'HS256'));
        $decoded_array = (array)$decoded;
        $user = $decoded_array['user'];
        $email = $request->input('email');

        $result = PhoneBookDetailsModel::where(['username'=>$user,'email'=>$email])->delete();

        if($result==true){return "The record of the email:{$email} has been deleted";}
        else{return "The record of the email:{$email} cannot be deleted or found on the Database";}
    }
}
