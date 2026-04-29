<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admins;
use App\Models\Roles;
use Illuminate\Http\Request;

class AdminsController extends Controller
{
    public function index()
    {
        $admins = Admins::all();
        return view('adminDash.admins.adminList',compact('admins'));
    }
    public function status(Request $request)
    {

        $admin = Admins::find($request->id);

        if (!$admin) {
            return response()->json(['success' => false]);
        }

        // Only allow 0 and 1
        $admin->status = $request->status == 1 ? 1 : 0;
        $admin->save();

        return response()->json([
            'success' => true,
            'status' => $admin->status
        ]);
    }
    public function create()
    {
        return view('adminDash.admins.adminList');
    }
    public function role()
    {

        $roles = Roles::all();
        return view('adminDash.admins.roles',compact('roles'));
    }
    public function permission($id)
    {

        $admin = Admins::findOrFail($id);
        return view('AdminDash.admins.permissions',compact('admin'));
    }


}
