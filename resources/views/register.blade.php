<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register | Consultation Portal</title>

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
            Create your account and start managing
            your academic consultations.
        </p>

    </section>

    <section class="login-panel">

        <div class="login-card">

            <h1>Create Account</h1>

            <p>Register for the consultation portal.</p>

            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul>
                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach
                    </ul>

                </div>

            @endif

            <form method="POST" action="/register">

                @csrf

                <div class="form-group">

                    <label for="name">Full Name</label>

                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control"
                           placeholder="Enter your full name"
                           value="{{ old('name') }}"
                           maxlength="255"
                           required>

                </div>

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control"
                           placeholder="Enter your email"
                           value="{{ old('email') }}"
                           maxlength="255"
                           required>

                </div>

                <div class="form-group">

                    <label for="role">Account Role</label>

                    <select id="role"
                            name="role"
                            class="form-control"
                            required>

                        <option value="">Select your role</option>

                        <option value="student"
                            {{ old('role') === 'student' ? 'selected' : '' }}>
                            Student
                        </option>

                        <option value="lecturer"
                            {{ old('role') === 'lecturer' ? 'selected' : '' }}>
                            Lecturer
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Enter your password"
                           autocomplete="new-password"
                           minlength="8"
                           maxlength="72"
                           required>

                    <p style="font-size: 12px; margin-top: 6px;">
                        Use at least 8 characters.
                    </p>

                </div>

                <div class="form-group">

                    <label for="password_confirmation">
                        Confirm Password
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Confirm your password"
                           autocomplete="new-password"
                           required>

                </div>

                <button type="submit"
                        class="btn btn-primary btn-block">

                    Create Account

                </button>

            </form>

            <p style="text-align: center; margin-top: 24px;">

                Already have an account?

                <a href="{{ route('login') }}">
                    Sign In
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