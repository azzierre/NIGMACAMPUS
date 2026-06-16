@extends('layouts.app')

@section('page-title')
    {{ __('Document Details') }}
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">
                {{ __('Dashboard') }}
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('document.index') }}">{{ __('Document') }}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="#">{{ __('Details') }}</a>
        </li>
    </ul>
@endsection

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    @include('document.main')
                    <div class="col-lg-9">
                        <div class="email-body">

                            <div class="row align-items-center g-2">
                                <div class="col">
                                    <h5>{{ __('Send Email') }}</h5>
                                </div>
                            </div>

                            <form action="{{ route('document.send.email', \Illuminate\Support\Facades\Crypt::encrypt($document->id)) }}" method="POST">
                                @csrf
                                <input type="hidden" name="document_id" value="{{ $document->id }}">

                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label for="email" class="form-label">{{ __('Email') }}</label>
                                        <input type="text" name="email" id="email" value="{{ old('email') }}" class="form-control" placeholder="{{ __('Enter email') }}">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label for="subject" class="form-label">{{ __('Subject') }}</label>
                                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="form-control" placeholder="{{ __('Enter subject') }}">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label for="message" class="form-label">{{ __('Message') }}</label>
                                        <textarea name="message" id="message" rows="10" class="form-control" placeholder="{{ __('Enter message') }}">{{ old('message') }}</textarea>
                                    </div>

                                    @can('send mail')
                                        <div class="form-group col-md-12 text-end">
                                            <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Send') }}</button>
                                        </div>
                                    @endcan
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
