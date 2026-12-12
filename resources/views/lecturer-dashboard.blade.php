<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Lecturer Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

<div class="portal">

    <aside class="sidebar">

        <div class="brand">
            Consultation Portal
        </div>

        <div class="brand-description">
            Lecturer Workspace
        </div>

        <div class="menu-label">MAIN MENU</div>

        <a href="/dashboard" class="nav-link active">
            Dashboard
        </a>

        <a href="/availability/create" class="nav-link">
            Create Slot
        </a>

        <a href="/availability" class="nav-link">
            My Consultation Slots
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

            <h2>Lecturer Dashboard</h2>

            <span class="role-label">Lecturer</span>

        </header>

        @if (session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        <section class="welcome-banner">

            <h1>Welcome, Lecturer!</h1>

            <p>
                Manage your consultation schedule
                and student bookings.
            </p>

        </section>

        <h2>Quick Actions</h2>

        <div class="card-grid">

            <div class="card feature-card">

                <div class="card-icon">📅</div>

                <h3>Create Consultation Slot</h3>

                <p>
                    Set your available date, time
                    and consultation location.
                </p>

                <a href="/availability/create"
                   class="btn btn-primary">

                    Create Slot

                </a>

            </div>

            <div class="card feature-card">

                <div class="card-icon">📋</div>

                <h3>My Consultation Slots</h3>

                <p>
                    View and manage your consultation
                    schedule and booking status.
                </p>

                <a href="/availability"
                   class="btn btn-primary">

                    View Slots

                </a>

            </div>

        </div>

    </main>

</div>

</body>
</html>