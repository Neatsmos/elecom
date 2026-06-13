<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminMainController extends Controller
{
    public function setting()
    {
        return view('admin.setting');
    }
    public function index()
    {
        return view('admin.admin');
    }
        public function manage_users()
    {
        return view('admin.manage.users');
    }
        public function manage_store()
    {
        return view('admin.manage.store');
    }
        public function cart_history()
    {
        return view('admin.cart.history');
    }
            public function order_history()
    {
        return view('admin.order_history');
    }
}
