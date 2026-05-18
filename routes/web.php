<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Route::get('/about', function(){
//  return 'This about page GET';
// });

// Route::post('/about', function(){
//  return 'This about page';
// });
// Route::put('/about', function(){
//  return 'This about page';
// });
// Route::patch('/about', function(){
//  return 'This about page';
// });
// Route::delete('/about', function(){
//  return 'This about page';
// });

// Route::put('/update', function(){
//     return 'posts updated';
// });
// Route::patch('/update', function(){
//     return 'posts updated';
// });

// Route::match(['put' ,'patch'], '/update' , function (){
//     return 'post updated';
// });

// Route::any('/policy' ,function (){
//     return 'Ammm';
// });

Route::get('/home', function () {
    return 'Wlcome Home';
});

Route::get('/about', function () {
    return 'This about page GET';
});


Route::get('/team', function () {
    return 'Hello Team';
});
Route::get('/contact', function () {
    return 'Home Page Contact';
});
