<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Available Consultation Slots</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

<div class="portal">

    <aside class="sidebar">

        <div class="brand">
            Consultation Portal
        </div>

        <div class="brand-description">
            Student Workspace
        </div>

        <div class="menu-label">MAIN MENU</div>

        <a href="/dashboard" class="nav-link">
            Dashboard
        </a>

        <a href="/appointments" class="nav-link active">
            Browse Availability
        </a>

        <a href="/appointments/history" class="nav-link">
            My Bookings
        </a>

        <div class="sidebar-footer">

            <form method="POST" action="/logout">
                @csrf

                <button type="submit"
                        class="btn btn-logout">
                    Logout
                </button>

            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <h2>Browse Availability</h2>

            <span class="role-label">
                Student
            </span>

        </header>

        <section class="welcome-banner">

            <h1>Available Consultation Slots</h1>

            <p>
                Find a suitable consultation time
                and book an appointment with your lecturer.
            </p>

        </section>

        @if (session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if (session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

        @endif

        <div class="card">

            <div class="topbar">

                <div>

                    <h3>Consultation Availability</h3>

                    <p>
                        Select an available slot to make
                        your appointment.
                    </p>

                </div>

                <a href="/appointments/history"
                   class="btn btn-primary">

                    My Booking History

                </a>

            </div>

            @if (empty($slots))

                <div style="text-align: center;
                            padding: 40px;
                            color: #64748b;">

                    <h3>No Available Slots</h3>

                    <p>
                        No consultation slots available
                        at the moment.
                        Please check again later.
                    </p>

                </div>

            @else

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>

                            <tr>
                                <th>Slot ID</th>
                                <th>Lecturer Name</th>
                                <th>Consultation Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Availability</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($slots as $slot)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $slot['lecturer_name'] }}
                                    </td>

                                    <td>
                                        {{ $slot['date'] }}
                                    </td>

                                    <td>
                                        {{ $slot['time'] }}
                                    </td>

                                    <td>
                                        {{ $slot['venue'] }}
                                    </td>

                                    <td>

                                        @if (!empty($slot['is_available']))

                                            <span class="status status-available">
                                                Available
                                            </span>

                                        @else

                                            <span class="status status-cancelled">
                                                Unavailable
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if (!empty($slot['is_available']))

                                            <a href="/appointments/create?slot_id={{ $slot['slot_id'] }}"
                                               class="btn btn-primary btn-sm">

                                                Book Now

                                            </a>

                                        @else

                                            <span style="color: #64748b;">
                                                Unavailable
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

        <div style="margin-top: 24px;">

            <a href="/dashboard"
               class="btn btn-secondary">

                Back to Dashboard

            </a>

        </div>

    </main>

</div>

</body>
</html>