<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;

class AdminController extends Controller
{
    //
    public function login()
    {

        return view('admin-login');
    }
    public function authenticate(Request $request)
    {
        $request->validate([
            'admin_name' => 'required',
            'password' => 'required',
        ]);

        $adminName = $request->admin_name;
        $password = $request->password;

        $admin = Admin::where('name', $adminName)
            ->where('password', $password)
            ->first();

        if ($admin) {
            return redirect()->route('admin-dashboard')->with('admin_name', $adminName);
        } else {
            return redirect()->back()->with('error', 'Invalid admin name or password');
        }
    }


    public function dashboard()
    {

        return view('admin-dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_name');
        return redirect()->route('admin-login');
    }




}
