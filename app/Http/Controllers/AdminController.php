<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Admin::all();
        return view('dashboard.admin.view' , compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.admin.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminRequest $request)
    {
        Admin::create($request->toArray());
        return to_route('admin.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Admin $admin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Admin $admin)
    {
        // $admin = Admin::find($id);
        return view('dashboard.admin.edit',compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'name'=>"required|string|min:3",
            'email'=>"required|string|email|unique:admins,email,$admin->id",
            'gender'=>"required|in:male,female",
        ]);

        Admin::where('id',$admin->id)->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'gender'=>$request->gender,
        ]);

        return to_route('admin.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        Admin::where('id',$admin->id)->delete();

        return to_route('admin.index');
    }
}
