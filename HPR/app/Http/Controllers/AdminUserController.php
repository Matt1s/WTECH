<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function getUsers(){
        return view('admin-users', ['users' => User::all()]);
    }

    public function changeRole(Request $request){
        $user = User::where('id', $request->id)->first();
        $user->role = $request->role;
        $user->save();
        return redirect()->back();
    }

    public function deleteUser(Request $request){
        $user = User::where('id', $request->id)->first();
        $user->delete();
        return redirect()->back();
    }
}
