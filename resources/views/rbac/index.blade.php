@extends('layouts.app')

@section('content')
<style>
/* ===== Toggle Switch ===== */
.toggle {
    width: 38px;
    height: 20px;
    background: #e5e7eb;
    border-radius: 9999px;
    position: relative;
    cursor: pointer;
    transition: background 0.2s;
}
.toggle::after {
    content: '';
    width: 16px;
    height: 16px;
    background: #ffffff;
    border-radius: 50%;
    position: absolute;
    top: 2px;
    left: 2px;
    transition: transform 0.2s;
}
input:checked + .toggle {
    background: #2563eb;
}
input:checked + .toggle::after {
    transform: translateX(18px);
}
input:disabled + .toggle {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

<div class="p-6">
    <h2 class="text-lg font-semibold mb-6">Role & Permission</h2>

    @foreach ($roles as $role)
    <div class="mb-10 border rounded-lg p-5 bg-white shadow-sm">
        <h3 class="font-semibold mb-4 text-gray-700">
            ROLE: {{ strtoupper($role->nama_role) }}
        </h3>

        @foreach ($modules as $module)

        @php
            $crud = ['create','read','update','delete'];

            $activeCrud = [];
            foreach ($crud as $aksi) {
                $activeCrud[$aksi] =
                    $rolePermissions->where('role_id', $role->id)
                        ->whereIn(
                            'permission_id',
                            $permissions->where('aksi',$aksi)
                                ->where('module_id',$module->id)
                                ->pluck('id')
                        )
                        ->where('is_active', true)
                        ->count() > 0;
            }

            $allActive = collect($activeCrud)->every(fn($v) => $v === true);
        @endphp

        <form method="POST"
              action="{{ route('rbac.update') }}"
              class="mb-4 rbac-form border rounded p-4 bg-gray-50">
            @csrf

            <input type="hidden" name="role_id" value="{{ $role->id }}">
            <input type="hidden" name="module_id" value="{{ $module->id }}">

            <div class="flex items-center gap-6 flex-wrap">
                <span class="w-40 font-medium text-gray-700">
                    {{ $module->label }}
                </span>

                <!-- ALL TOGGLE -->
                <label class="flex items-center gap-2">
                    <input type="checkbox"
                           name="all"
                           value="1"
                           class="toggle-all sr-only"
                           @checked($allActive)>
                    <span class="toggle"></span>
                    <span class="text-sm font-medium">ALL</span>
                </label>

                <!-- CRUD TOGGLES -->
                @foreach ($crud as $aksi)
                <label class="flex items-center gap-2 crud-toggle">
                    <input type="checkbox"
                           name="permissions[{{ $aksi }}]"
                           value="1"
                           class="sr-only"
                           @checked($activeCrud[$aksi])
                           @disabled($allActive)>
                    <span class="toggle"></span>
                    <span class="text-sm">{{ ucfirst($aksi) }}</span>
                </label>
                @endforeach

                <button class="ml-auto px-4 py-1.5 bg-blue-600 text-white rounded text-sm">
                    Simpan
                </button>
            </div>
        </form>

        @endforeach
    </div>
    @endforeach
</div>

<script>
document.querySelectorAll('.rbac-form').forEach(form => {
    const allToggle  = form.querySelector('.toggle-all');
    const crudInputs = form.querySelectorAll('.crud-toggle input');

    const syncCrud = () => {
        if (allToggle.checked) {
            crudInputs.forEach(i => {
                i.checked = true;
                i.disabled = true;
            });
        } else {
            crudInputs.forEach(i => {
                i.disabled = false;
            });
        }
    };

    allToggle.addEventListener('change', syncCrud);
    syncCrud();
});
</script>
@endsection
