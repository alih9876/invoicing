{{-- <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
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

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html> --}}





<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'FBR Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" />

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
      
        <a class="nav-link {{ request()->is('provinces*') ? 'active' : '' }}" href="{{ route('provinces.index') }}">
            <i class="bi bi-geo-alt"></i>Digital Invoicing - Provinces
        </a>
        <a class="nav-link {{ request()->is('hs_codes*') ? 'active' : '' }}" href="{{ route('hs_codes.index') }}">
            <i class="bi bi-list-columns-reverse"></i> Digital Invoicing - Hs Codes
        </a>
        <a class="nav-link {{ request()->is('sales_type*') ? 'active' : '' }}" href="{{ route('sales_type.index') }}">
            <i class="bi bi-list-columns-reverse"></i> Digital Invoicing - Sales Types
        </a>
        {{-- <a class="nav-link {{ request()->is('sro_schedule*') ? 'active' : '' }}" href="{{ route('sro_schedule.index') }}">
            <i class="bi bi-list-columns-reverse"></i> Digital Invoicing - SRO Schedules
        </a> --}}
        <a class="nav-link {{ request()->is('rates*') ? 'active' : '' }}" href="{{ route('rates.index') }}">
            <i class="bi bi-list-columns-reverse"></i> Digital Invoicing - ID Of The Rates
        </a>

        <a class="nav-link {{ request()->is('uom*') ? 'active' : '' }}" href="{{ route('uom.index') }}">
            <i class="bi bi-list-columns-reverse"></i> Digital Invoicing - UOM
        </a>

        <a href="javascript:void(0)">User Management</a>
        {{-- <a href="javascript:void(0)">Settings</a> --}}
        <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">Settings</a>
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

