<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Appointment</title>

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
            <h2>Edit Appointment</h2>
            <span class="role-label">Student</span>
        </header>

        <section class="welcome-banner">

            <h1>Update Your Appointment</h1>

            <p>
                Modify the purpose of your
                consultation appointment.
            </p>

        </section>

        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>Please correct the following errors:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        <div class="card form-card">

            <div class="topbar">

                <div>
                    <h2>Appointment Details</h2>
                    <p>Appointment ID: {{ $appointment->id }}</p>
                </div>

                <span class="status status-{{ $appointment->status }}">
                    {{ ucfirst($appointment->status) }}
                </span>

            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <tbody>

                        <tr>
                            <th>Lecturer</th>
                            <td>
                                {{ $appointment->availabilitySlot->lecturer->name }}
                            </td>
                        </tr>

                        <tr>
                            <th>Consultation Date</th>
                            <td>
                                {{ $appointment->availabilitySlot->consultation_date }}
                            </td>
                        </tr>

                        <tr>
                            <th>Location</th>
                            <td>
                                {{ $appointment->availabilitySlot->location }}
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <br>

            <form method="POST"
                  action="/appointments/{{ $appointment->id }}">

                @csrf
                @method('PUT')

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
                        required
                    >{{ old('purpose', $appointment->purpose) }}</textarea>

                    <p style="font-size: 12px; margin-top: 8px;">
                        Maximum 1000 characters.
                    </p>

                </div>

                <div class="form-actions">

                    <a href="/appointments/history"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn btn-primary">
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>