<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/form');
});

Route::get('/form', function () {
    return view('components.Form.memberForm');
});

Route::get('/members', function () {
    return view('components.AllMembers.membersTable');
})->name('all.members');

Route::get('/login', function () {
    return view('components.Admin.adminLogin');
})->name('login');
