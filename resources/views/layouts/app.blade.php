<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PIT TO DO WORK</title> <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #eef2f7; /* Slightly cleaner grey/blue background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background-color: #0d6efd; /* Changed from purple to PIT Blue */
            border-bottom: 3px solid #0a58ca;
        }
        .navbar-brand {
            color: white !important;
            font-weight: 800; /* Made it bolder */
            letter-spacing: 1px;
            text-transform: uppercase; /* Professional look */
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
        }
        .todo-item {
            border-left: 5px solid #0d6efd; /* Adds a nice color accent to items */
            transition: all 0.2s;
        }
        .todo-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px); /* Adds a subtle interactive feel */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('tasks.index') }}">
                <i class="fa-solid fa-screwdriver-wrench me-2"></i> PIT TO DO WORK </a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>