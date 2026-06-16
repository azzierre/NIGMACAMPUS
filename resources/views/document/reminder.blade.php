@extends('layouts.app')
@section('page-title')
    {{ __('Document Details') }}
@endsection

@section('breadcrumb')
    <ul class="breadcrumb mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a>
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
                            @if (Gate::check('create reminder'))
                                <div class="row align-items-center g-2">
                                    <div class="col">
                                        <h5>{{ __('Reminder') }}</h5>
                                    </div>
                                    <div class="col-auto">
                                        <a class="btn btn-secondary btn-sm ml-20 customModal" href="#"
                                            data-size="lg"
                                            data-url="{{ route('document.add.reminder', $document->id) }}"
                                            data-title="{{ __('Create Reminder') }}">
                                            <i class="ti ti-plus mr-5"></i>{{ __('Create Reminder') }}
                                        </a>
                                    </div>
                                </div>

                                <div class="collapse" id="collapse1">
                                    <form action="{{ url('reminder') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="document_id" value="{{ $document->id }}">

                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="date" class="form-label">{{ __('Date') }}</label>
                                                <input type="date" id="date" name="date" class="form-control">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="time" class="form-label">{{ __('Time') }}</label>
                                                <input type="time" id="time" name="time" class="form-control">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="assign_user" class="form-label">{{ __('Assign Users') }}</label>
                                                <select name="assign_user[]" id="assign_user" class="form-control hidesearch" multiple>
                                                    @foreach($users as $id => $name)
                                                        <option value="{{ $id }}">{{ $name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="subject" class="form-label">{{ __('Subject') }}</label>
                                                <input type="text" id="subject" name="subject" class="form-control" placeholder="{{ __('Enter reminder subject') }}">
                                            </div>

                                            <div class="form-group col-md-12">
                                                <label for="message" class="form-label">{{ __('Message') }}</label>
                                                <textarea id="message" name="message" class="form-control" rows="2" placeholder="{{ __('Enter reminder message') }}"></textarea>
                                            </div>

                                            <div class="form-group col-md-12 text-end">
                                                <button type="submit" class="btn btn-secondary btn-rounded">{{ __('Create') }}</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif

                            <div class="card">
                                <div class="card-body pt-0">
                                    <div class="dt-responsive table-responsive">
                                        <table class="table table-hover advance-datatable">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('Date') }}</th>
                                                    <th>{{ __('Time') }}</th>
                                                    <th>{{ __('Subject') }}</th>
                                                    <th>{{ __('Created By') }}</th>
                                                    @if (Gate::check('show reminder'))
                                                        <th>{{ __('Action') }}</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($reminders as $reminder)
                                                    <tr role="row">
                                                        <td>{{ dateFormat($reminder->date) }}</td>
                                                        <td>{{ timeFormat($reminder->time) }}</td>
                                                        <td>{{ $reminder->subject }}</td>
                                                        <td>{{ $reminder->createdBy->name ?? '-' }}</td>
                                                        @if (Gate::check('show reminder'))
                                                            <td>
                                                                <a class="avtar avtar-xs btn-link-warning text-warning customModal"
                                                                    data-size="lg"
                                                                    data-bs-toggle="tooltip"
                                                                    title="{{ __('Show') }}"
                                                                    href="#"
                                                                    data-url="{{ route('reminder.show', $reminder->id) }}"
                                                                    data-title="{{ __('Details') }}">
                                                                    <i data-feather="eye"></i>
                                                                </a>
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div> {{-- email-body --}}
                    </div> {{-- col-lg-9 --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
