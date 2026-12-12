# Lecturer Consultation Booking System

## 1. Project Overview

The Lecturer Consultation Booking System is a web-based application developed using Laravel and MySQL. The system provides a platform for students to browse lecturer consultation availability, book consultation sessions, manage their appointments, and view their booking history.

Lecturers can manage their consultation availability, update slot information, and monitor student appointment records.

The main purpose of this system is to improve the consultation booking process by providing a centralized platform for students and lecturers.

## 2. Group Members and Module Responsibilities

| Group Member | Assigned Module | Design Pattern |
|---|---|---|
| Teoh Shen Nan | Lecturer Availability Management | Observer Pattern |
| Tan Jia Xin | Appointment Booking Management | Adapter Pattern |

## 3. Main System Features

### 3.1 Lecturer Availability Management

- Create consultation availability slots.
- View and manage existing consultation slots.
- Update consultation dates, times, and locations.
- Delete eligible consultation slots.
- Monitor appointment booking status.
- Receive updates through the system's availability management process.

### 3.2 Appointment Booking Management

- Browse available consultation slots.
- Book consultation appointments.
- Edit appointment details.
- Cancel appointments.
- View appointment history.
- Manage cancelled appointment records.

## 4. Technologies Used

| Component | Technology |
|---|---|
| Backend | PHP, Laravel |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript, Blade |
| Web Services | RESTful API (JSON) |
| Authentication | Laravel Authentication |
| API Authentication | Laravel Sanctum |
| Design Patterns | Observer Pattern, Adapter Pattern |

## 5. System Architecture

The system follows the Model-View-Controller (MVC) architecture.

The main components include:

- **Frontend:** Blade templates, HTML, CSS, and JavaScript provide the user interface for students and lecturers.
- **Backend:** Laravel controllers handle application logic, authentication, appointment management, and availability management.
- **Database:** MySQL stores user information, consultation availability, and appointment records.
- **Web Services:** RESTful APIs allow the application modules to exchange data through JSON responses.
- **API Integration:** The Adapter Pattern is used to transform availability API data into a format suitable for the appointment booking module.

## 6. Web Service Communication

The system uses RESTful web services to support communication between the application modules.

The main web application runs on port 8000, while the API server runs separately on port 8001 during local development.

| Component | Local Development Address |
|---|---|
| Main Web Application | http://127.0.0.1:8000 |
| API Server | http://127.0.0.1:8001 |

The system includes:

- Availability API for retrieving consultation slot information.
- Appointment Status API for retrieving appointment booking status.
- JSON request and response formats.
- Request identification and response status information.
- Timestamp information in API responses.

## 7. Database

The system uses MySQL to manage the following main data:

- Users
- Availability Slots
- Appointments
- Personal Access Tokens

The database structure is maintained through Laravel database migrations.

## 8. Running the System

The following commands are used to start the application during local development.

**Main Web Application**

```bash
php artisan serve --port=8000
```

**API Server**

Open a second terminal and run:

```bash
php artisan serve --port=8001
```

The application can then be accessed through:

http://127.0.0.1:8000

The MySQL database connection must be configured in the local `.env` file before running the application.

## 9. Repository Notes

- This repository contains the Laravel project source code.
- The project uses MVC architecture and Laravel ORM.
- Database migrations are provided for database structure setup.
- Environment-specific configuration is maintained in `.env`.
- `.env.example` provides the environment configuration template.
- Private credentials, passwords, and API tokens should not be committed to the repository.