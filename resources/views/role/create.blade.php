@extends('layouts.app')
@section('page-title')
    {{ __('Role') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('role.index') }}">{{ __('Role') }}</a></li>
    <li class="breadcrumb-item" aria-current="Create"> {{ __('Create') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="m-0">{{ __('Create Role') }}</h5>
                </div>

                <div class="card-body">
                    <form id="role-form" method="POST" action="{{ url('role') }}">
                        @csrf

                        {{-- Role Title --}}
                        <div class="form-group mb-4">
                            <label for="title" class="form-label">{{ __('Role Title') }}</label>
                            <input type="text" name="title" id="title" class="form-control"
                                   placeholder="{{ __('Enter role title') }}" required>
                        </div>

                        {{-- Submit --}}
                        <div class="text-end">
                            <button type="submit" class="btn btn-secondary btn-rounded">
                                {{ __('Create') }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection