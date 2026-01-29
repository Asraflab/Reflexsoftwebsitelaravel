<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::view('/index', 'index');
Route::view('/about', 'about');
Route::view('/ai-agents', 'ai-agents');
Route::view('/blog', 'blog');
Route::view('/blog_software-development', 'blog_software-development');
Route::view('/blog_ui-ux', 'blog_ui-ux');
Route::view('/blog_website-development', 'blog_website-development');
Route::view('/contact', 'contact');
Route::view('/digital-health-solution', 'digital-health-solution');
Route::view('/digital-marketing-seo', 'digital-marketing-seo');
Route::view('/ecommerce-development', 'ecommerce-development');
Route::view('/graphic-design', 'graphic-design');
Route::view('/mobile-application-development', 'mobile-application-development');
Route::view('/projects', 'projects');
Route::view('/project_details', 'project_details');
Route::view('/services', 'services');
Route::view('/service_details', 'service_details');
Route::view('/software-development', 'software-development');
Route::view('/training-courses', 'training-courses');
Route::view('/web-development', 'web-development');


