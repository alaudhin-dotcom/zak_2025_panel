<?php

namespace App\Http\Controllers\apps;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class UserList extends Controller
{
  public function index()
  {
    $users = User::select('users.id', 'users.name', 'users.email', 'users.password', 'users.created_at', 'roles.name as role_name')
            ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->where('users.id', '!=', '1')->orderBy('users.created_at', 'DESC')->get();
    // echo '<pre>';
    // print_r($users);
    return view('content.apps.app-user-list', compact('users'));
  }
  public function UserRoleManager(Request $request)
  {
    $roles = DB::table('roles')->where('id', '!=', '1')->get();
    $users = User::where('id', $request->user_id)->first();
    return view('content.apps.app-user-role-mng', compact('users', 'roles'));
  }
  public function AssignRoleToUser(Request $request)
  {
    $user_id = $request->user_id;
    $role_id = $request->role_select;
    $user = User::find($user_id);
    $role = DB::table('roles')->where('id', $role_id)->first();
    if (DB::table('model_has_roles')->where('model_id', $user_id)->count() > 0) {
      $user->syncRoles([$role->name]);
    } else {
      $user->assignRole($role->name);
    }
    Session::flash('message', "Assigned Role Successfully");
    return redirect()->route('user.index');
  }
}
