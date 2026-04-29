<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function order()
    {
        return view('adminDash.reports.order');
    }
    public function create()
    {
        return view('adminDash.category.main.create');
    }
    public function store()
    {

    }
    public function edit()
    {
        return view('adminDash.category.main.edit');
    }
    public function update()
    {

    }
    public function destroy()
    {

    }
}
