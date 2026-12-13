    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0">

        <title>Create Consultation Slot</title>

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

            <a href="/availability/create" class="nav-link active">
                Create Slot
            </a>

            <a href="/availability" class="nav-link">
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

                <h2>Create Consultation Slot</h2>

                <span class="role-label">Lecturer</span>

            </header>

            <section class="welcome-banner">

                <h1>Set Your Availability</h1>

                <p>
                    Create a new consultation slot for students
                    to book an appointment.
                </p>

            </section>

            <div class="card form-card">

                <h2>Consultation Details</h2>

                <p>Please complete all the required fields.</p>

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

                <form method="POST" action="/availability">

                    @csrf

                    <div class="form-group">

                        <label for="consultation_date">
                            Consultation Date
                        </label>

                        <input type="date"
                            id="consultation_date"
                            name="consultation_date"
                            class="form-control"
                            value="{{ old('consultation_date') }}"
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
                                value="{{ old('start_time') }}"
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
                                value="{{ old('end_time') }}"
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
                            value="{{ old('location') }}"
                            required>

                    </div>

                    <div class="form-actions">

                        <a href="/dashboard"
                        class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-primary">
                            Create Consultation Slot
                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

    </body>
    </html>