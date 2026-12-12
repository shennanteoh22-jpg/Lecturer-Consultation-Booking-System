<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Book Consultation Appointment</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

<div class="portal">

    <aside class="sidebar">

        <div class="brand">Consultation Portal</div>
        <div class="brand-description">Student Workspace</div>

        <div class="menu-label">MAIN MENU</div>

        <a href="/dashboard" class="nav-link">Dashboard</a>

        <a href="/appointments" class="nav-link active">
            Browse Availability
        </a>

        <a href="/appointments/history" class="nav-link">
            My Bookings
        </a>

        <div class="sidebar-footer">

            <form method="POST" action="/logout">
                @csrf

                <button type="submit" class="btn btn-logout">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <h2>Book Appointment</h2>
            <span class="role-label">Student</span>
        </header>

        <section class="welcome-banner">

            <h1>Book Consultation Appointment</h1>

            <p>
                Review the consultation details and
                confirm your appointment.
            </p>

        </section>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $formattedDate = \Carbon\Carbon::parse(
                $slot->consultation_date
            )->format('Y-m-d');

            $startTime = substr((string) $slot->start_time, 0, 5);
            $endTime = substr((string) $slot->end_time, 0, 5);

            $formattedTime = ($startTime !== '' && $endTime !== '')
                ? "{$startTime} - {$endTime}"
                : ($startTime ?: $endTime);
        @endphp

        <div class="card form-card">

            <div class="topbar">

                <h2>Consultation Details</h2>

                <span class="status status-available">
                    Available
                </span>

            </div>

            <div class="table-responsive">

                <table class="data-table">
                    <tbody>

                        <tr>
                            <th>Slot ID</th>
                            <td>{{ $slot->id }}</td>
                        </tr>

                        <tr>
                            <th>Lecturer ID</th>
                            <td>{{ $slot->lecturer_id }}</td>
                        </tr>

                        <tr>
                            <th>Consultation Date</th>
                            <td>{{ $formattedDate }}</td>
                        </tr>

                        <tr>
                            <th>Time</th>
                            <td>{{ $formattedTime }}</td>
                        </tr>

                        <tr>
                            <th>Location</th>
                            <td>{{ $slot->location }}</td>
                        </tr>

                    </tbody>
                </table>

            </div>

            <br>

            <form method="POST" action="/appointments">

                @csrf
<input type="hidden"
       name="slot_id"
       value="{{ $slot->id }}">

                <div class="form-group">

                    <label for="purpose">
                        Purpose of Consultation
                    </label>

                    <textarea
                        id="purpose"
                        name="purpose"
                        class="form-control"
                        rows="5"
                        maxlength="1000"
                        placeholder="Discuss assignment requirements..."
                        required
                    >{{ old('purpose') }}</textarea>

                    <p style="font-size: 12px; margin-top: 8px;">
                        Maximum 1000 characters.
                    </p>

                </div>

                <div class="form-actions">

                    <a href="/appointments"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Confirm Booking
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>