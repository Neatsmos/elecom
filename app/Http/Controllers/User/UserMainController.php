<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserMainController extends Controller
{
        public function index()
    {
        return view('user.profile');
    }
    public function history()
    {
        return view('user.history');
    }  
        public function payment()
    {
        return view('user.payment');
    }  
            public function affiliate()
    {
        return view('user.affiliate');
    }      
}
