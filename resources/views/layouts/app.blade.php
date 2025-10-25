<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Library Management System') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #fdf6ec; /* Cream */
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            background-color: #0b132b; /* Deep Blue */
            color: white;
            padding-top: 20px;
        }

        .sidebar h4 {
            text-align: center;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: background 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #1c2541; /* Lighter Blue */
            border-radius: 8px;
        }

        /* Content area */
        .content {
            margin-left: 260px;
            padding: 25px;
        }

        /* Navbar */
        .navbar-custom {
            background-color: #1c2541;
            color: white;
        }

        /* Card style */
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card h4 {
            font-weight: 600;
            color: #1c2541;
        }

        .btn-primary {
            background-color: #1c2541;
            border-color: #1c2541;
        }

        .btn-primary:hover {
            background-color: #3a506b;
            border-color: #3a506b;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="sidebar">
        <h4>Library Management</h4>
        <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
        <a href="{{ route('user-roles.index') }}" class="{{ request()->is('user-roles*') ? 'active' : '' }}">👥 User Roles</a>
        <a href="{{ route('books.index') }}" class="{{ request()->is('books*') ? 'active' : '' }}">📚 Books</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 px-3">
            <div class="container-fluid">
                <span class="navbar-brand">Library Management System</span>
                <div class="ms-auto">
                    <span>System Admin ▾</span>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        {{ $slot }}
    </div>

</body>
</html>
