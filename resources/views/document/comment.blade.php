@extends('layouts.app')

@section('page-title', __('Document Details'))

@section('breadcrumb')
<ul class="breadcrumb mb-0">
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('document.index') }}">{{ __('Document') }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ __('Details') }}
    </li>
</ul>
@endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="row">

                    {{-- Sidebar --}}
                    @include('document.main')

                    <div class="col-lg-9">
                        <div class="email-body">

                            {{-- Form Comment --}}
                            @if (Gate::check('create comment'))
                                <div class="row align-items-center g-2 mb-3">
                                    <div class="col">
                                        <h5>{{ __('Comment') }}</h5>
                                    </div>
                                </div>

                                <form action="{{ route('document.comment', \Illuminate\Support\Facades\Crypt::encrypt($document->id)) }}" method="POST">
                                    @csrf
                                    <div class="form-group mb-3">
                                        <textarea name="comment" class="form-control" rows="3" placeholder="{{ __('Write a comment') }}"></textarea>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-secondary">{{ __('Add') }}</button>
                                    </div>
                                </form>
                            @endif

                            {{-- List Comments --}}
                            <div class="row mt-4">
                                <ul class="list-group list-group-flush">
                                    @foreach ($comments as $comment)
                                        <li class="list-group-item px-0">
                                            <div class="row align-items-center">

                                                {{-- User Info --}}
                                                <div class="col-md-3 mb-3 mb-md-0">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <img class="img-radius img-fluid wid-40"
                                                                src="{{ !empty($comment->user?->profile) 
                                                                    ? asset(Storage::url('upload/profile/' . $comment->user->profile)) 
                                                                    : asset(Storage::url('upload/profile/avatar.png')) }}"
                                                                alt="User image">
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <h5 class="mb-1">
                                                                {{ $comment->user?->name ?? '-' }}
                                                                <i class="material-icons-two-tone text-success f-16">verified_user</i>
                                                            </h5>
                                                            <h6 class="text-muted mb-0">
                                                                {{ $comment->created_at ? dateFormat($comment->created_at) : '-' }}
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Comment Text --}}
                                                <div class="col">
                                                    <p class="mb-0 text-muted mt-2">
                                                        {{ $comment->comment ?? '-' }}
                                                    </p>
                                                </div>

                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>

                </div> {{-- End Row --}}
            </div>
        </div>
    </div>
</div>
@endsection
