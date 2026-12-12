<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Booking History</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

<div class="portal">

    <aside class="sidebar">

        <div class="brand">Consultation Portal</div>
        <div class="brand-description">Student Workspace</div>

        <div class="menu-label">MAIN MENU</div>

        <a href="/dashboard" class="nav-link">
            Dashboard
        </a>

        <a href="/appointments" class="nav-link">
            Browse Availability
        </a>

        <a href="/appointments/history" class="nav-link active">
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

            <h2>My Booking History</h2>

            <span class="role-label">Student</span>

        </header>

        <section class="welcome-banner">

            <h1>My Consultation Appointments</h1>

            <p>
                View your booking history, update your
                consultation purpose and manage appointments.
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
                    <h3>Booking History</h3>

                    <p>
                        Manage your consultation appointments.
                    </p>
                </div>

                <a href="/appointments"
                   class="btn btn-primary">
                    + New Booking
                </a>

            </div>

            @if ($appointments->isEmpty())

                <div style="text-align: center; padding: 40px;">

                    <h3>No Appointments Yet</h3>

                    <p>
                        You have no consultation appointments.
                    </p>

                    <a href="/appointments"
                       class="btn btn-primary">
                        Browse Available Slots
                    </a>

                </div>

            @else

                <div class="table-responsive">

                    <table class="data-table">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Lecturer</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Purpose</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($appointments as $appointment)

                                @php
                                    $slot = $appointment->availabilitySlot;

                                    $canEdit = $slot
                                        && $appointment->status === 'booked'
                                        && \Carbon\Carbon::parse(
                                            $slot->consultation_date . ' ' .
                                            $slot->start_time
                                        )->isFuture();
                                @endphp

                                <tr>

                                    <td>{{ $appointment->id }}</td>

                                    <td>
                                        {{ $slot?->lecturer?->name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $slot?->consultation_date ?? 'N/A' }}
                                    </td>

                                    <td style="white-space: nowrap;">
                                        {{ substr($slot?->start_time ?? '', 0, 5) }}
                                        -
                                        {{ substr($slot?->end_time ?? '', 0, 5) }}
                                    </td>

                                    <td>
                                        {{ $slot?->location ?? 'N/A' }}
                                    </td>

                                    <td style="min-width: 150px;
                                               max-width: 300px;
                                               overflow-wrap: anywhere;">

                                        {{ $appointment->purpose }}

                                    </td>

                                    <td>

                                        <span class="status status-{{ $appointment->status }}">

                                            {{ ucfirst($appointment->status) }}

                                        </span>

                                    </td>

                                    <td>

                                        @if ($canEdit)

                                            <div class="action-buttons">

                                                <a href="/appointments/{{ $appointment->id }}/edit"
                                                   class="btn btn-secondary btn-sm">

                                                    Edit

                                                </a>

                                                <form
                                                    method="POST"
                                                    action="/appointments/{{ $appointment->id }}/cancel"
                                                    onsubmit="return confirm('Cancel this appointment?');"
                                                >

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm">

                                                        Cancel

                                                    </button>

                                                </form>

                                            </div>

                                        @elseif ($appointment->status === 'cancelled')

                                            <form
                                                method="POST"
                                                action="/appointments/{{ $appointment->id }}"
                                                onsubmit="return confirm('Delete this appointment from history?');"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">

                                                    Delete

                                                </button>

                                            </form>

                                        @else

                                            <span style="color: #64748b;
                                                         font-size: 13px;">

                                                No Action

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