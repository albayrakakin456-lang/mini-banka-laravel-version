<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id')->get();

        return view('admin.index', [
            'users' => $users,
        ]);
    }
}
