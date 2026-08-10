<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\DevController;
use App\Http\Controllers\FurnitureController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

//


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

// Route::get('/home', function () {
//     return 'Wlcome Home';
// });

// Route::get('/about', function () {
//     return 'This about page GET';
// });


// Route::get('/team', function () {
//     return 'Hello Team';
// });
// Route::get('/contact', function () {
//     return 'Home Page Contact';
// });

// Route::get('/', function () {
//     return 'Homepage';
// });

// Route::get('/post/1' , function(){
// return "Post 1 details";
// });


// Route::get('/post/{id }', function () {
//     return "Post 1 details";
// });

// Route::get('/post/{id}/{category}', function ($id, $category) {
//     return "Post $id details , Category $category";
// });

// Route::get('/user/{username}', function ($user) {
//     return 'Username' . $user;
// });

// Route::get('/courses/{course}', function ($course) {
//     return "Course Name $course";
// });

// Route::get('/courses/{course}/{type?}', function ($course, $type = '') {
//     return "Course Name $course , Type $type";
// });



// Route::get('/' ,[MainController::class ,'index'])->name('index');
// Route::get('/about' ,[MainController::class ,'index'])->name('about');

// Route::get('/user/all', function () {
//     return "All User";
// });

// Route::get('/user/{user}', function ($user) {
//     return "User Profile Page $user";
// });
// Route::get('/', function () {
//     // return "<a href='about'> About Us</a>";
//     $url = route('aboutpage');
//     return "<a href='$url'> About Us</a>";
// });
// Route::get('/about-me', function () {
//     return "About Us";
// })->name('aboutpage');

// Route::get('/', function () {
//     $products = [
//         'New TShirt Collection',
//         'Story Book',
//         'Laptops',
//         'TV',
//         'Accessories',
//         'Movies'
//     ];
//     $product = Product::all();
//     foreach ($products as $product) {
//         echo "<a href='" . route('product', $product) .
//         "'>$product</a><br>";
//     }
// });

// Route::get('/post/{id}', function ($id) {
//     return "Post $id";
// })->where('id', '[a-z]+');

// Route::prefix('student')->name('students,')->group(function () {
//     Route::get('/', function () {
//         return 'All Student';
//     })->name('all');

//     Route::get('/exams', function () {
//         return ' Student exams';
//     })->name('exams');

//     Route::get('/leaves', function () {
//         return 'Student leaves ';
//     })->name('leaves');
// });

// Route::get('/' , [MainController::class, 'index' ])->name('homepage');


// Route::get('/', [MainController::class, 'index'])->name('index');
// Route::get('/about', [MainController::class, 'about'])->name('about');
// Route::get('/team', [MainController::class, 'team'])->name('team');
// Route::get('/services', [MainController::class, 'services'])->name('services');
// Route::get('/contact', [MainController::class, 'contact'])->name('contact');
// Route::post('/contact', [MainController::class, 'contact_form'])->name('contact_form');



// Route::get('/api/developer', [DevController::class, 'info']);

// Route::get('/', [SiteController::class, 'index'])->name('index');

//singleAro -> object -> method
//DubleAro => array => (key - value)
// Dublecolum :: class::method , class
// . - concatenation

// Route::get('/user/{name}/{year}', [SiteController::class, 'age'])->name('user.age');

// Route::prefix('admin')->name('admin.')->group(function () {

//     Route::get('catrgories', [CategoryController::class, 'index'])->name('categories.index');
// });

// Personal Website Routes
// Route::get('/', [PersonalController::class, 'index'])->name('personal.index');
// Route::get('/resume', [PersonalController::class, 'resume'])->name('personal.resume');
// Route::get('/projects', [PersonalController::class, 'projects'])->name('personal.projects');
// Route::get('/contact-us', [PersonalController::class, 'contact'])->name('personal.contact');

// Route::get('/furn' , [FurnitureController::class,'furn']);

// Route::get('/' ,[HomeController::class,'index'])->name('index');
// Route::get('/about' ,[HomeController::class,'about'])->name('about');
// Route::get('/product' ,[HomeController::class,'product'])->name('product');
// Route::get('/contact' ,[HomeController::class,'contact'])->name('contact');
// Route::get('/testimonial' ,[HomeController::class,'testimonial'])->name('testimonial');
