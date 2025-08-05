<?php

namespace App\Http\Controllers\apps;

use Session;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use Spatie\Permission\Models\Permission;

class AccessRoles extends Controller
{
  public function index()
  {
    $roles = Role::withCount('users')->with('users')->get();
    // echo '<pre>';
    // print_r($roles);
    return view('content.apps.app-access-roles', compact('roles'));
  }
  public function AssignPermissiontoRole(Request $request)
  {
    // echo 'hi';exit;
    $role_id = $request->role_id;
    // $roles =Role::where('id', $id)->first();
    $role = Role::findOrFail($role_id);
    $permissions = Permission::leftJoin('role_has_permissions', function ($join) use ($role_id) {
      $join->on('permissions.id', '=', 'role_has_permissions.permission_id')
        ->where('role_has_permissions.role_id', '=', $role_id);
    })->select('permissions.id', 'permissions.name', 'permissions.label', 'permissions.description', DB::raw('IF(role_has_permissions.permission_id IS NOT NULL, true, false) as assigned'))->orderBy('permissions.name', 'ASC')
      ->get();
    // print_r($role);
    return view('content.apps.app-role-permission', compact('role', 'permissions', 'role_id'));
  }
  public function UpdateRolePermissions(Request $request)
  {
    // echo '<pre>';
    // print_r($request->permissions);exit;
    $role = Role::findById($request->role_id);
    $permissionNames = Permission::whereIn('id', $request->permissions)->pluck('name')->toArray();
    $role->syncPermissions($permissionNames);
    return redirect()->back()->with('success', 'Permissions updated successfully!');
  }
}
