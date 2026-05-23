<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserContorller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')->get();
        return view ('FrontEnd.users.allUsers',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::latest()->get();
        return view('FrontEnd.users.addUser',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|unique:users,email',
            'password'=>'required|same:confirm_password',
            'roles'=>'required'
    ]);
        $user = User::Create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);
        $user->assignRole($request->roles);
        flash()->success('User created successfully!');
        return redirect()->route('users.index');
        // return back();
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
        $user = User::find($id);
        $roles = Role::latest()->get();
        $userRole = $user->roles->pluck('name')->all();
        Return view('FrontEnd.users.editUser',compact('user','roles','userRole'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $request->validate([
            'name'=>'required',
            'email'=>'required|unique:users,email,'.$id,
            'password'=>'nullable|same:confirm_password',
            'roles'=>'required',
    ]);
        $user= User::find($id);
        $user->update([
            'name'=> $request->name,
            'email'=> $request->email,
            'role'=> $request->Role,
        ]);
        if($request->has('password')){
            $user->update([
            'password'=>Hash::make($request->password)
        ]);
        }
        $user->syncRoles($request->roles);
        // flash()->success('User Updated successfully!');
        return redirect()->route('users.index');
        // return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::find($id)->delete();
        sweetalert()->warning('Your Role  have been delete!');
        return back();
    }

    // for log-out we make this function here we use this code Controler->Auth->AuthenthicSeetion -> LogOutFunction Code.
    public function logout(Request $request){
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
