<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function userDashboard(){
        return view('layouts.user.user_master');
    }

    public function adminDashboard(){
        return view('layouts.admin.admin_master');
    }



}
