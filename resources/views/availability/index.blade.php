<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Consultation Slots</title>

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

        <a href="/dashboard" class="nav-link">
            Dashboard
        </a>

        <a href="/availability/create" class="nav-link">
            Create Slot
        </a>

        <a href="/availability" class="nav-link active">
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

            <h2>My Consultation Slots</h2>

            <span class="role-label">
                Lecturer
            </span>

        </header>

        <section class="welcome-banner">

            <h1>Consultation Schedule</h1>

            <p>
                View and manage your consultation slots
                and student booking status.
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

        @if ($apiError)

            <div class="alert alert-danger">
                {{ $apiError }}
            </div>

        @else

            <div class="alert alert-success">
                &#10003; Appointment API connected successfully.
            </div>

        @endif

        <div class="card">

            <div class="topbar">

                <div>
                    <h3>Consultation Slots</h3>

                    <p>
                        Manage your available consultation times.
                    </p>
                </div>

                <a href="/availability/create"
                   class="btn btn-primary">

                    + Create Slot

                </a>

            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Slot ID</th>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Location</th>
                            <th>Slot Status</th>
                            <th>API Booking Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($slots as $slot)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $slot->consultation_date }}</td>

                                <td>{{ $slot->start_time }}</td>

                                <td>{{ $slot->end_time }}</td>

                                <td>{{ $slot->location }}</td>

                                <td>

                                    <span class="status status-{{ $slot->status }}">

                                        {{ ucfirst($slot->status) }}

                                    </span>

                                </td>

                                <td>

                                    @if ($apiError)

                                        <span class="status status-cancelled">
                                            API Unavailable
                                        </span>

                                    @else

                                        {{ ucfirst(
                                            $bookingStatuses[$slot->id]
                                            ?? 'No active booking'
                                        ) }}

                                    @endif

                                </td>

                                <td>

                                    @if ($slot->status === 'available')

                                        <div class="action-buttons">

                                            <a href="/availability/{{ $slot->id }}/edit"
                                               class="btn btn-secondary btn-sm">

                                                Edit

                                            </a>

                                            <form method="POST"
                                                  action="/availability/{{ $slot->id }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this slot?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">

                                                    Delete

                                                </button>

                                            </form>

                                        </div>

                                    @else

                                        <span style="color: #64748b;
                                                     font-size: 13px;">

                                            Not Editable / Deletable

                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    style="text-align: center;
                                           padding: 40px;
                                           color: #64748b;">

                                    No consultation slots found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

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