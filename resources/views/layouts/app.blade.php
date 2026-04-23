<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    {{-- Makes the site responsive on phones and tablets --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'MediPlan')</title>

    {{-- Loads Laravel/Vite CSS and JS assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f4f8fb;
            color: #1f2937;
            font-family: Arial, sans-serif;
            padding-bottom: 100px;
            /* space for floating bottom nav */
        }

        .page-wrapper {
            min-height: 100vh;
            padding: 20px 15px 30px;
        }

        .app-header {
            margin-bottom: 20px;
        }

        .app-title {
            font-size: 1.7rem;
            font-weight: 700;
            color: #0f4c81;
        }

        .app-subtitle {
            color: #6b7280;
            font-size: 0.95rem;
        }

        .content-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 8px 24px rgba(15, 76, 129, 0.08);
            border: 1px solid #e5eef5;
        }

        .floating-nav {
            position: fixed;
            bottom: 18px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 24px);
            max-width: 500px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            border: 1px solid #dce8f2;
            z-index: 999;
            padding: 10px 8px;
        }

        .floating-nav .nav-link {
            color: #6b7280;
            font-size: 0.78rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 8px 4px;
            border-radius: 14px;
            transition: 0.2s ease;
        }

        .floating-nav .nav-link:hover,
        .floating-nav .nav-link.active {
            background-color: #e8f3fb;
            color: #0f4c81;
        }

        .floating-nav .nav-link i {
            font-size: 1.1rem;
        }

        .floating-nav .add-btn {
            background: linear-gradient(135deg, #0f4c81, #1aa6a6);
            color: white !important;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            justify-content: center;
            box-shadow: 0 8px 18px rgba(15, 76, 129, 0.25);
            margin-top: -25px;
            font-size: 1.2rem;
        }

        .floating-nav .add-btn span {
            font-size: 0.72rem;
            margin-top: 2px;
        }

        @media (min-width: 768px) {
            .page-wrapper {
                max-width: 900px;
                margin: 0 auto;
                padding-top: 35px;
            }
        }
    </style>
</head>

<body>

    <div class="page-wrapper">
        <div class="app-header">
            <div class="app-title">MediPlan</div>
            <div class="app-subtitle">Planner for medical-field students</div>
        </div>

        @yield('content')
    </div>

    {{-- Floating bottom navigation --}}
    <nav class="floating-nav">
        <div class="d-flex justify-content-around align-items-end">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Home</span>
            </a>

            <a href="{{ route('tasks') }}" class="nav-link {{ request()->routeIs('tasks') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i>
                <span>Tasks</span>
            </a>

            <a href="{{ route('add-task') }}" class="nav-link add-btn d-flex">
                <i class="bi bi-plus-lg"></i>
            </a>

            <a href="{{ route('calendar') }}" class="nav-link {{ request()->routeIs('calendar') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i>
                <span>Calendar</span>
            </a>

            <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>
        </div>
    </nav>

    {{-- Bootstrap JS bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
