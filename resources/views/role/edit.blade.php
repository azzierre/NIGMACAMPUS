@extends('layouts.app')
@section('page-title')
    {{ __('Role') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('role.index') }}">{{ __('Role') }}</a></li>
    <li class="breadcrumb-item" aria-current="Edit"> {{ __('Edit') }}</li>
@endsection

@section('content')
    @php
        $systemModules = \App\Models\User::$systemModules;
    @endphp

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center g-2">
                        <div class="col">
                            <h5>{{ __('Create Role And Permissions') }}</h5>
                        </div>
                        
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('role.update', $role->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="title" class="form-label">{{ __('Role Title') }}</label>
                            <input type="text" name="title" id="title" class="form-control"
                                   placeholder="{{ __('Enter role title') }}" value="{{ $role->name }}">
                        </div>

                        <div class="col-auto">
                            <!-- GLOBAL SELECT ALL -->
                            <input type="checkbox" id="select-all-global" class="form-check-input me-1">
                            <label for="select-all-global" class="form-check-label fw-bold">
                                Select All (Global)
                            </label>
                        </div>

                        <div class="card-body">
                            <div class="row">
                                <div class="col-xl-12 col-md-12">
                                    @foreach($systemModules as $module)
                                        <div class="mb-4 border p-3 rounded">
                                            <!-- Heading modul -->
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="mb-0">{{ ucfirst($module) }}</h6>
                                                <div>
                                                    <input type="checkbox"
                                                           class="form-check-input select-all-module"
                                                           data-module="{{ $module }}"
                                                           id="select_all_{{ $module }}">
                                                    <label for="select_all_{{ $module }}" class="form-check-label">
                                                        Select All
                                                    </label>
                                                </div>
                                            </div>

                                            <!-- List permission -->
                                            <div class="row">
                                                @foreach($permissionList as $permission)
                                                    @if (str_contains(strtolower($permission->name), strtolower($module)))
                                                        <div class="form-check col-md-3 mb-2">
                                                            <input type="checkbox" name="user_permission[]"
                                                                   value="{{ $permission->id }}"
                                                                   class="form-check-input permission-checkbox"
                                                                   data-module="{{ $module }}"
                                                                   id="{{ $module }}_permission{{ $permission->id }}"
                                                                   {{ in_array($permission->id, $assignPermission) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="{{ $module }}_permission{{ $permission->id }}">
                                                                {{ ucfirst($permission->name) }}
                                                            </label>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-20 text-end">
                            <button type="submit" class="btn btn-secondary btn-rounded">
                                {{ __('Update') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

{{-- STYLE --}}
<style>
    .form-check-input {
        width: 18px;
        height: 18px;
        cursor: pointer;
        border-radius: 4px;
        border: 2px solid #bbb;
        transition: all 0.2s ease-in-out;
    }
    .form-check-input:checked {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    .form-check-input:hover { border-color: #0d6efd; }
    .form-check-input:focus { box-shadow: none; }
</style>

{{-- SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    function $all(sel, root = document) { return Array.from(root.querySelectorAll(sel)); }
    const globalCb = document.getElementById('select-all-global');

    // === GLOBAL select all ===
    globalCb.addEventListener('change', function () {
        const allKids = $all('.permission-checkbox');
        const allMasters = $all('.select-all-module');
        allKids.forEach(k => k.checked = this.checked);
        allMasters.forEach(m => m.checked = this.checked);
    });

    // === MODULE select all ===
    $all('.select-all-module').forEach(master => {
        master.addEventListener('change', function () {
            const mod = this.dataset.module;
            const kids = $all('.permission-checkbox[data-module="' + mod + '"]');
            kids.forEach(k => k.checked = this.checked);
            syncGlobal();
        });
    });

    // === Individual permission ===
    $all('.permission-checkbox').forEach(child => {
        child.addEventListener('change', function () {
            const mod = this.dataset.module;
            syncModule(mod);
            syncGlobal();
        });
    });

    // Sync module master checkbox
    function syncModule(mod) {
        const kids = $all('.permission-checkbox[data-module="' + mod + '"]');
        const master = document.querySelector('.select-all-module[data-module="' + mod + '"]');
        if (!master) return;
        master.checked = kids.length > 0 && kids.every(k => k.checked);
    }

    // Sync global checkbox
    function syncGlobal() {
        const allKids = $all('.permission-checkbox');
        globalCb.checked = allKids.length > 0 && allKids.every(k => k.checked);
    }

    // initial sync on page load
    $all('.select-all-module').forEach(m => syncModule(m.dataset.module));
    syncGlobal();
});
</script>
@endsection
