<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleContoller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::with('permissions')->latest()->get();
        // return $roles;


        return view ('FrontEnd.role.roleIndex',compact('roles'));
        // return view ('FrontEnd.role.roleIndex');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::get();
        return view ('FrontEnd.role.createRole',compact('permissions'));
        // return $Permissins;
    }
    public function createPermissions(){
        return view ('FrontEnd.role.createPermissions');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name'=> 'required|unique:roles,name',
            'Permission'=>'required',
        ]);
        $permissionId = array_map('intval',$request->input('Permission'));

        // রোলে তিরী করব রেকুস্ট থেকে আসা নাম ব্যাবহার করা লাগবে
        $role = Role::create(['name'=>$request->input('name')]);

        // পিএইচপি সিঙ্ক ের মাধ্মে রোল ও পারমিশন ের সিঙ্ক ক্রতে হবে।
        $role->syncPermissions($permissionId);
        // ফ্লাস মাসেজের মাধ্মে মাসেজ দেখাব।  পিএইচপি ফ্লাসাএ ইনেস্টল কারা হয়েছে/
        flash()->success('Role created successfully!');

        return redirect()->route('role.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // এডিট করার জন্য সকল পারমিশন গুল কে কাল ক্রা হল
       $permissions = Permission::all();
    //    রোল আইডি কে খুজব পারমিশন সহ (পারমিশন) ডাটা বেজ  এ যে ভাবে আছে ঐ ভাবে ই হবে /
       $role = Role::with('permissions')->find($id);
        // এ খানে যে আ ই আইডি তে যে সকল পারমিশ থাকবে তা খুজে বের করব /
       $RolePermission = $role->permissions->pluck('id')->all();
    //    কম্প্যাক্ট করার মাধ্মে তা ল্বেড পাজে দেখাব ।
       return view('FrontEnd.role.editRoles',compact('role','permissions','RolePermission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // লারাভেল ভালিডেশন
       $request->validate([
        // রিকেস্টেরের নাম
            'name'=> 'required|unique:roles,name,'.$id,
            'Permission'=>'required',
        ]);

        $role = Role::find($id);

        $role->name = $request->input('name');
        $role->save();

        // পামিশান গুলি কে ইন্টিজারে কনভারট করবে যদি স্ট্রিং আসে । ->পারমিশান টি রিকেস্টের পারমিশান
         $permissionId = array_map('intval',$request->input('Permission'));

        // রোল এ রিকেস্টের পারমিশান সিঙ্ক করবে।
         $role->syncPermissions($permissionId);

        flash()->success('Role Updated successfully!');

        return redirect()->route('role.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Role::find($id)->delete();
        sweetalert()->warning('Your Role  have been delete.');
        return back();
    }
}
