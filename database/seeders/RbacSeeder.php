<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /* =========================
             * 1. ROLE
             * ========================= */
            $roles = [
                'admin',
                'hr',
                'karyawan',
            ];

            foreach ($roles as $role) {
                DB::table('roles')->updateOrInsert(
                    ['nama_role' => $role],
                    [
                        'id' => (string) Str::uuid(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            /* =========================
             * 2. MODULE
             * ========================= */
            $modules = [
                ['nama' => 'karyawan', 'label' => 'Data Karyawan'],
                ['nama' => 'divisi',   'label' => 'Divisi'],
                ['nama' => 'jabatan',  'label' => 'Jabatan'],
                ['nama' => 'izin',     'label' => 'Izin & Cuti'],
                ['nama' => 'absensi',  'label' => 'Absensi'],
            ];

            foreach ($modules as $module) {
                DB::table('modules')->updateOrInsert(
                    ['nama_module' => $module['nama']],
                    [
                        'id' => (string) Str::uuid(),
                        'label' => $module['label'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            /* =========================
             * 3. PERMISSION (CRUD)
             * ========================= */
            $actions = ['create', 'read', 'update', 'delete'];

            $modulesDb = DB::table('modules')->get();

            foreach ($modulesDb as $module) {
                foreach ($actions as $action) {
                    DB::table('permissions')->updateOrInsert(
                        ['kode_permission' => $module->nama_module . '.' . $action],
                        [
                            'id' => (string) Str::uuid(),
                            'module_id' => $module->id,
                            'aksi' => $action,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }

            /* =========================
             * 4. ROLE_PERMISSION (DEFAULT)
             * ========================= */
            $adminRole = DB::table('roles')->where('nama_role', 'admin')->first();
            $permissions = DB::table('permissions')->get();

            foreach ($permissions as $permission) {
                DB::table('role_permission')->updateOrInsert(
                    [
                        'role_id' => $adminRole->id,
                        'permission_id' => $permission->id,
                    ],
                    [
                        'id' => (string) Str::uuid(),
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        });
    }
}
