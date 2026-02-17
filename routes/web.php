<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/intro', function(){
   $guests= [
    ["name"=>"Truphy", "skill"=>"Software development", "id"=>"1"],
    ["name"=>"Ashney", "skill"=>"Software development", "id"=>"2"],
    ];
    return view('intro.intro', ["greetings"=>"hello", "guests"=>$guests]);
});

Route::get('/intro/{id}', function($id){
    
    return view('intro.show', ["id"=>$id]);
});