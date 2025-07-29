{{-- <!DOCTYPE html>
<html>
<head>
    <title>Digital Invoicing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('invoices.index') }}">FBR Invoice App</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                  @guest
                    <li class="nav-item">
                      <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                  @else
                    <li class="nav-item">
                      <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-link btn btn-link" style="display:inline; padding:0;">
                          Logout ({{ Auth::user()->name }})
                        </button>
                      </form>
                    </li>
                  @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>
</body>
</html> --}}





<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'FBR Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            height: 100vh;
            margin: 0;
        }

        .sidebar {
            width: 220px;
            background: #1e1e2f;
            color: #fff;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 20px;
        }

        .sidebar a {
            display: block;
            padding: 10px 20px;
            color: #ccc;
            text-decoration: none;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #343a40;
            color: #fff;
        }

        .content {
            flex-grow: 1;
            background: #f8f9fa;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .logout-form {
            margin: 0;
        }

        .logout-form button {
            border: none;
            background: transparent;
            color: #dc3545;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>FBR E-Invoice</h2>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('invoices.index') }}" class="{{ request()->routeIs('invoices.*') ? 'active' : '' }}">Invoices</a>
        <a href="javascript:void(0)">User Management</a>
        <a href="javascript:void(0)">Settings</a>
    </div>

    <div class="content">
        <div class="header">
            {{-- <h3>@yield('title', 'Dashboard')</h3> --}}
            <h3 class="mt-4">@yield('page-title', 'Dashboard')</h3>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

        @yield('content')
    </div>
</body>
</html>

