@extends('layouts.app')

@section('page-title')
    {{ __('Manage Role Permissions') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('role.index') }}">{{ __('Role') }}</a></li>
    <li class="breadcrumb-item" aria-current="page">{{ __('Manage Permissions') }}</li>
@endsection

@section('content')
    @php
        $systemModules = \App\Models\User::$systemModules;
    @endphp

    <div class="row">
        <div class="col-sm-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">
                        {{ __('Manage Permissions for Role: ') }}
                        <span class="text-primary">{{ $role->name }}</span>
                    </h5>
                </div>

                <div class="card-body">
                    <form action="#" method="POST">
                        @csrf

                        {{-- GLOBAL SELECT ALL --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">{{ __('Permissions') }}</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="select-all-global">
                                <label class="form-check-label fw-bold" for="select-all-global">
                                    {{ __('Select All Permissions') }}
                                </label>
                            </div>
                        </div>

                        {{-- MODULE GROUPS --}}
                        <div class="mb-4">
                            @foreach($systemModules as $module)
                                @php $modKey = Str::slug($module, '-'); @endphp

                                <div class="module-group mb-4 p-3">
                                    {{-- Module Heading --}}
                                    <div class="mb-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input select-all-module" type="checkbox"
                                                   id="select-all-{{ $modKey }}" data-module="{{ $modKey }}">
                                            <label class="form-check-label fw-bold" for="select-all-{{ $modKey }}">
                                                {{ __('Select All for ') . ucfirst($module) }}
                                            </label>
                                        </div>
                                        <h6 class="mb-0">{{ ucfirst($module) }}</h6>
                                    </div>

                                    {{-- Permission List --}}
                                    <div class="row">
                                        @foreach($permissionList as $permission)
                                            @if (str_contains(strtolower($permission->name), strtolower($module)))
                                                <div class="col-6 col-md-3 col-lg-2 mb-2">
                                                    <div class="form-check">
                                                        <input type="checkbox"
                                                               name="user_permission[]"
                                                               value="{{ $permission->id }}"
                                                               class="form-check-input permission-checkbox"
                                                               data-module="{{ $modKey }}"
                                                               id="{{ $modKey }}_permission_{{ $permission->id }}">
                                                        <label class="form-check-label"
                                                               for="{{ $modKey }}_permission_{{ $permission->id }}">
                                                            {{ ucfirst($permission->name) }}
                                                        </label>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary btn-rounded">
                                {{ __('Save Permissions') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- STYLE --}}
    <style>
        .module-group {
            border: 1px solid #eef2f6;
            border-radius: 6px;
            background: #fafafa;
        }
        .module-group h6 { font-weight: 600; }
        .form-check-label { cursor: pointer; }

        /* === CUSTOM CHECKBOX STYLE === */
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
        .form-check-input:hover {
            border-color: #0d6efd;
        }
        .form-check-input:focus {
            box-shadow: none;
        }
    </style>

    {{-- SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function $all(sel, root = document) { return Array.from(root.querySelectorAll(sel)); }
            const globalCb = document.getElementById('select-all-global');

            // GLOBAL select all
            if (globalCb) {
                globalCb.addEventListener('change', function () {
                    const allKids = $all('.permission-checkbox');
                    const allMasters = $all('.select-all-module');
                    allKids.forEach(k => k.checked = this.checked);
                    allMasters.forEach(m => m.checked = this.checked);
                });
            }

            // MODULE select all
            $all('.select-all-module').forEach(master => {
                master.addEventListener('change', function () {
                    const mod = this.dataset.module;
                    const kids = $all('.permission-checkbox[data-module="' + mod + '"]');
                    kids.forEach(k => k.checked = this.checked);
                    syncGlobal();
                });
            });

            // INDIVIDUAL checkbox
            $all('.permission-checkbox').forEach(child => {
                child.addEventListener('change', function () {
                    const mod = this.dataset.module;
                    syncModule(mod);
                    syncGlobal();
                });
            });

            // SYNC module select all
            function syncModule(mod) {
                const kids = $all('.permission-checkbox[data-module="' + mod + '"]');
                const master = document.querySelector('.select-all-module[data-module="' + mod + '"]');
                if (!master) return;
                master.checked = kids.length > 0 && kids.every(k => k.checked);
            }

            // SYNC global select all
            function syncGlobal() {
                const allKids = $all('.permission-checkbox');
                if (!globalCb) return;
                globalCb.checked = allKids.length > 0 && allKids.every(k => k.checked);
            }
        });
    </script>
@endsection
