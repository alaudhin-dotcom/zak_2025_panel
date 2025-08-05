<?php

namespace App\Http\Controllers\apps;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Illuminate\Validation\Rule;

class AccessPermission extends Controller
{
  public function index()
  {
    return view('content.apps.app-access-permission');
  }
  public function getRoutes()
  {
    $allRoutes = collect(Route::getRoutes())->map(function ($route) {
      return $route->getName();
    })->filter()->values(); // Remove null values - map i used to use the each return row

    $usedRoutes = collect(Permission::pluck('name')->toArray()); // Get already assigned routes

    $excludedRoutes = collect(config('permission_route.excluded_routes')); // Mention here Public route

    $availableRoutes = $allRoutes
      ->diff($excludedRoutes)
      ->diff($usedRoutes)
      ->values(); // Reindex - diff is remove all duplicates by comparing main array

    return response()->json($availableRoutes);
  }
  public function CreatePermission(Request $request)
  {
    $request->validate([
      'select_route' => 'required|unique:permissions,name',
      'permissionname' => 'required|unique:permissions,label',
      'description' => 'required'
    ]);

    $permission = Permission::create([
      'name' => $request->select_route,
      'label' => $request->permissionname,
      'description' => $request->description
    ]);
    return response()->json([
      'status' => 'success',
      'message' => 'Permission created successfully!',
      'event' => $permission
    ]);
  }

  public function GetPermissionList()
  {
    $permission = Permission::get();

    return response()->json([
      'data' => $permission
    ]);
  }

  public function GetPermissionData(Request $request)
  {
    $permission = Permission::where('id', $request->id)->first();
    return response()->json($permission);
  }

  public function UpdatePermission(Request $request)
  {
    $permission = Permission::find($request->permission_id);
    $request->validate([
      'select_route' => ['required', Rule::unique('permissions', 'name')->ignore($permission->id)],
      'permissionname' => ['required', Rule::unique('permissions', 'label')->ignore($permission->id)],
      'description' => 'required'
    ]);

    $permission = Permission::where('id', $request->permission_id)->update([
      'name' => $request->select_route,
      'label' => $request->permissionname,
      'description' => $request->description
    ]);
    return response()->json([
      'status' => 'success',
      'message' => 'Permission updated successfully!',
      'event' => $permission
    ]);
  }
}
