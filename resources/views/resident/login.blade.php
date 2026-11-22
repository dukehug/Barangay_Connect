@extends('layouts.auth')
@section('title', 'Log In')
@section('intro', 'Log in with your barangay resident account!')

@section('content')
    <form method="POST" action="{{ route('resident.login.store') }}">
        @csrf
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your Email"
            autocomplete="email" required />

        <label for="password">Password:</label>
        <input type="password" id="password" name="password"  placeholder="Enter your password"
            autocomplete="current-password" required />

        <label class="remember-me" for="remember">
            <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember')) />
            <span>Remember me</span>
        </label>

        <button type="submit">Log In</button>
    </form>

    <a class="register" href="{{ route('resident.register') }}">Don't have a resident account?</a>

    <button type="button" class="forgot" data-open-dialog="forgot-password-dialog"
        aria-haspopup="dialog" aria-controls="forgot-password-dialog">Forget Password</button>

    <dialog id="forgot-password-dialog" class="document-dialog forgot-password-dialog"
        aria-labelledby="forgot-password-title" aria-describedby="forgot-password-description">
        <div class="document-dialog-head">
            <h2 id="forgot-password-title">Forgot your password?</h2>
        </div>
        <div id="forgot-password-description">
            <p>To get help accessing your resident account, please email
                <a href="mailto:admin@baranagay.ph">admin@example.local</a>.</p>
            <p>Include your account's email address and personal information, such as your full name and address,
                so the administrator can identify your account.</p>
            <p>The administrator will communicate with you by email to help you regain access.</p>
        </div>
        <button type="button" data-close-dialog autofocus>Close</button>
    </dialog>
@endsection

@push('scripts')
    <script src="{{ asset('resident/js/login.js') }}" defer></script>
@endpush
