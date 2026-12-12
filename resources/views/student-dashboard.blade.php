<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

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

        <a href="/dashboard" class="nav-link active">
            Dashboard
        </a>

        <a href="/appointments" class="nav-link">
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

            <h2>Student Dashboard</h2>

            <span class="role-label">Student</span>

        </header>

        @if (session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

        @endif

        <section class="welcome-banner">

            <h1>Welcome, Student!</h1>

            <p>
                Find available lecturers and manage
                your consultation appointments.
            </p>

        </section>

        <h2>Quick Actions</h2>

        <div class="card-grid">

            <div class="card feature-card">

                <div class="card-icon">📅</div>

                <h3>Browse Availability</h3>

                <p>
                    Find available consultation slots
                    and book an appointment.
                </p>

                <a href="/appointments"
                   class="btn btn-primary">

                    Browse Slots

                </a>

            </div>

            <div class="card feature-card">

                <div class="card-icon">📋</div>

                <h3>My Bookings</h3>

                <p>
                    View your appointment history
                    and manage your bookings.
                </p>

                <a href="/appointments/history"
                   class="btn btn-primary">

                    View Bookings

                </a>

            </div>

        </div>

    </main>

</div>

</body>
</html>