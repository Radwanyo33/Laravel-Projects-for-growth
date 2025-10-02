<?php

$router->get('/',function(){
    return "<h1>This is home page</h1>";
});
$router->post('/register','RegistrationController@onRegister');
$router->post('/login','LoginController@onLogin');
$router->post('/insert',['middleware'=>'auth','uses'=>'PhoneBookController@onInsert']);
$router->get('/select',['middleware'=>'auth','uses'=>'PhoneBookController@onSelect']);
$router->put('/update',['middleware'=>'auth','uses'=>'PhoneBookController@onUpdate']);
$router->delete('/delete',['middleware'=>'auth','uses'=>'PhoneBookController@onDelete']);
//$router->post('/login',['middleware'=>'auth','uses'=>'LoginController@onLogin']);
//$router->post('/tokentest',['middleware'=>'auth','uses'=>'LoginController@TokenTest']);
