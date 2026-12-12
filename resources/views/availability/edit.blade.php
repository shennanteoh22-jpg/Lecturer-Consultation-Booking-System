<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Consultation Slot</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

<div class="portal">

    <aside class="sidebar">

        <div class="brand">Consultation Portal</div>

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

                <button type="submit" class="btn btn-logout">
                    Logout
                </button>

            </form>

        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <h2>Edit Consultation Slot</h2>

            <span class="role-label">Lecturer</span>

        </header>

        <section class="welcome-banner">

            <h1>Update Consultation Slot</h1>

            <p>
                Modify the date, time and location
                of your existing consultation slot.
            </p>

        </section>

        <div class="card form-card">

            <div class="topbar">

                <div>

                    <h2>Consultation Details</h2>

                   <p>Slot ID: {{ $slot->id }}</p>

                </div>

                <span class="status status-{{ $slot->status }}">

                    {{ ucfirst($slot->status) }}

                </span>

            </div>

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

            <form method="POST"
                 action="/availability/{{ $slot->id }}"

                @csrf
                @method('PUT')

                <div class="form-group">

                    <label for="consultation_date">
                        Consultation Date
                    </label>

                    <input type="date"
                           id="consultation_date"
                           name="consultation_date"
                           class="form-control"
                           value="{{ old('consultation_date', $slot->consultation_date) }}"
                           required>

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label for="start_time">
                            Start Time
                        </label>

                        <input type="time"
                               id="start_time"
                               name="start_time"
                               class="form-control"
                               value="{{ old('start_time', substr($slot->start_time, 0, 5)) }}"
                               required>

                    </div>

                    <div class="form-group">

                        <label for="end_time">
                            End Time
                        </label>

                        <input type="time"
                               id="end_time"
                               name="end_time"
                               class="form-control"
                               value="{{ old('end_time', substr($slot->end_time, 0, 5)) }}"
                               required>

                    </div>

                </div>

                <div class="form-group">

                    <label for="location">
                        Consultation Location
                    </label>

                    <input type="text"
                           id="location"
                           name="location"
                           class="form-control"
                           placeholder="e.g. Lecturer Office, Room A101"
                           value="{{ old('location', $slot->location) }}"
                           required>

                </div>

                <div class="form-actions">

                    <a href="/availability"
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