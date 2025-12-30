<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin Dashboard - Huddle</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        <style>
            body { background-color: #1a1b26; color: #ffffff; }
            #logo a { color: #ff6600 !important; font-weight: 900 !important; }
            header.major::after { background-color: #ff6600 !important; height: 3px !important; } 
            .stats-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 30px; }
            .stat-card { background: rgba(255, 255, 255, 0.05); padding: 40px; border-radius: 10px; text-align: center; border-top: 4px solid #ff6600; }
            .stat-card h3 { font-size: 3.5em; color: #ff6600; margin: 0; font-weight: 900; }
            .btn-logout { 
                background: transparent; 
                border: 1px solid #555; 
                color: #ffffff; 
                padding: 0 1.5em; 
                height: 2.75em; 
                line-height: 2.75em; 
                border-radius: 4px; 
                cursor: pointer; 
                font-size: 0.8em; 
                font-weight: 700; 
                letter-spacing: 0.1em;
                text-transform: uppercase;
                display: inline-block;
            }
            .btn-logout:hover { border-color: #ff6600; color: #ff6600; transition: 0.3s; }
        </style>
    </head>
    <body class="is-preload">
        <header id="header" style="background-color: #15161f;">
            <h1 id="logo"><a href="{{ route('admin.dashboard') }}">Huddle Admin</a></h1>
            <nav id="nav">
                <ul>
                    <li><a href="{{ route('admin.dashboard') }}" style="color: #ff6600; font-weight: bold;">Statistics</a></li>
                    <li><a href="{{ route('admin.transactions') }}">Transactions</a></li>
                    <li><a href="{{ route('admin.notifications') }}">Notifications</a></li>
                    <li><a href="{{ route('dashboard') }}" style="border-left: 3px solid #555; padding-left: 20px; margin-left: 15px; color: #bbb;">User View</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-left: 15px;">
                            @csrf
                            <button type="submit" class="btn-logout">Log Out</button>
                        </form>
                    </li>
                </ul>
            </nav>
        </header>

        <section id="main" class="wrapper">
            <div class="inner">
                <header class="major">
                    <h2>System Overview</h2>
                    <p>Real-time booking metrics and usage statistics.</p>
                </header>
                <div class="stats-container">
                    <div class="stat-card"><h3>{{ $totalBookings }}</h3><p>Total Reservations</p></div>
                    <div class="stat-card"><h3>{{ $todayBookings }}</h3><p>Bookings Today</p></div>
                </div>
            </div>
        </section>
        <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/main.js') }}"></script>
    </body>
</html>