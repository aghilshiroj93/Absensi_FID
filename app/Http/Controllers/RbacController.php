<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RbacController extends Controller
{
    public function index()
    {
        return view('rbac.index', [
            'roles' => DB::table('roles')->get(),
            'modules' => DB::table('modules')->get(),
            'permissions' => DB::table('permissions')->get(),
            'rolePermissions' => DB::table('role_permission')->get(),
        ]);
    }

    public function update(Request $request)
    {
        DB::transaction(function () use ($request) {

            $permissions = DB::table('permissions')
                ->where('module_id', $request->module_id)
                ->get();

            foreach ($permissions as $permission) {
                $active = false;

                if ($request->all === '1') {
                    $active = true;
                } else {
                    $active = isset($request->permissions[$permission->aksi]);
                }

                DB::table('role_permission')->updateOrInsert(
                    [
                        'role_id' => $request->role_id,
                        'permission_id' => $permission->id,
                    ],
                    [
                        'is_active' => $active,
                        'updated_at' => now(),
                    ]
                );
            }
        });

        return back()->with('success', 'Permission berhasil diperbarui');
    }
}
