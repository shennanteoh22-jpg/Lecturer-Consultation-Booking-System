<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | Consultation Portal</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

<div class="login-page">

    <section class="login-brand">

        <p>UNIVERSITY CONSULTATION PORTAL</p>

        <h1>
            Connect.<br>
            Consult.<br>
            Succeed.
        </h1>

        <p>
            Manage your academic consultations
            in one convenient platform.
        </p>

    </section>

    <section class="login-panel">

        <div class="login-card">

            <h1>Welcome Back</h1>

            <p>Sign in to access your consultation portal.</p>

            @error('email')
                <div class="alert alert-danger">
                    {{ $message }}
                </div>
            @enderror

            @error('password')
                <div class="alert alert-danger">
                    {{ $message }}
                </div>
            @enderror

            <form method="POST" action="/login">

                @csrf

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control"
                           placeholder="Enter your email"
                           required>

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter your password"
                           required>

                </div>

                <button type="submit"
                        class="btn btn-primary btn-block">

                    Sign In

                </button>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
            </form>
<p style="text-align: center; margin-top: 24px;">
    Don't have an account?

    <a href="{{ route('register') }}">
        Register Now
    </a>
</p>
            <p style="text-align: center;
                      font-size: 12px;
                      margin-top: 24px;">

                Lecturer Consultation Booking System

            </p>

        </div>

    </section>

</div>

</body>
</html>