<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Subscription</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header text-white fw-bold" style="background: linear-gradient(135deg, #4f46e5, #06b6d4);">
            Create Subscription
        </div>
        <div class="card-body">
            <form method="POST" action="{{ url('subscriptions') }}">
                @csrf
                <div class="row g-3">
                    <!-- Title -->
                    <div class="col-md-12">
                        <label for="title" class="form-label fw-semibold">{{ __('Title') }}</label>
                        <input type="text" name="title" class="form-control shadow-sm rounded-3"
                               placeholder="{{ __('Enter subscription title') }}" required>
                    </div>

                    <!-- Interval -->
                    <div class="col-md-6">
                        <label for="interval" class="form-label fw-semibold">{{ __('Interval') }}</label>
                        <select name="interval" class="form-select shadow-sm rounded-3" required>
                            @foreach($intervals as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Package Amount -->
                    <div class="col-md-6">
                        <label for="package_amount" class="form-label fw-semibold">{{ __('Package Amount') }}</label>
                        <input type="number" name="package_amount" class="form-control shadow-sm rounded-3"
                               placeholder="{{ __('Enter package amount') }}" step="0.01">
                    </div>

                    <!-- User Limit -->
                    <div class="col-md-6">
                        <label for="user_limit" class="form-label fw-semibold">{{ __('User Limit') }}</label>
                        <input type="number" name="user_limit" class="form-control shadow-sm rounded-3"
                               placeholder="{{ __('Enter user limit') }}" required>
                    </div>

                    <!-- Document Limit -->
                    <div class="col-md-6">
                        <label for="document_limit" class="form-label fw-semibold">{{ __('Document Limit') }}</label>
                        <input type="number" name="document_limit" class="form-control shadow-sm rounded-3"
                               placeholder="{{ __('Enter document limit') }}" required>
                    </div>

                    <!-- Show Document History -->
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="enabled_document_history" id="enabled_document_history">
                            <label for="enabled_document_history" class="form-check-label fw-semibold">
                                {{ __('Show Document History') }}
                            </label>
                        </div>
                    </div>

                    <!-- Show User Logged History -->
                    <div class="col-md-6">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" name="enabled_logged_history" id="enabled_logged_history">
                            <label for="enabled_logged_history" class="form-check-label fw-semibold">
                                {{ __('Show User Logged History') }}
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-gradient px-4 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> {{ __('Create') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Extra CSS -->
<style>
    .btn-gradient {
        background: linear-gradient(135deg, #4f46e5, #06b6d4);
        color: #fff;
        border: none;
        transition: 0.3s ease;
    }
    .btn-gradient:hover {
        background: linear-gradient(135deg, #4338ca, #0891b2);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
</style>

</body>
</html>
