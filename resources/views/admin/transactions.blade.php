<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin Transactions - Huddle</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        <style>
            body { background-color: #1a1b26; color: #ffffff; }
            #logo a { color: #ff6600 !important; font-weight: 900 !important; }
    
            header.major::after { background-color: #ff6600 !important; height: 3px !important; } 

            .table-wrapper { margin-top: 30px; background: rgba(255,255,255,0.05); padding: 30px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1); }
            th { color: #ff6600; font-weight: bold; border-bottom: 2px solid #444; text-transform: uppercase; font-size: 0.85em; }
            .row-number { color: #ff6600; font-weight: bold; width: 50px; }

            .status-badge {
                font-size: 0.75em;
                font-weight: 900;
                padding: 4px 10px;
                border-radius: 4px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .status-active { color: #4cd964; border: 1px solid #4cd964; }
            .status-cancelled { color: #ff4444; border: 1px solid #ff4444; }
            .status-completed { color: #888; border: 1px solid #555; }

            .btn-logout { 
                background: transparent; border: 1px solid #555; color: #ffffff; padding: 0 1.5em; 
                height: 2.75em; line-height: 2.75em; border-radius: 4px; cursor: pointer; 
                font-size: 0.8em; font-weight: 700; letter-spacing: 0.1em;
                text-transform: uppercase; display: inline-block;
            }
            .btn-logout:hover { border-color: #ff6600; color: #ff6600; transition: 0.3s; }
        </style>
    </head>
    <body class="is-preload">
        <header id="header" style="background-color: #15161f;">
            <h1 id="logo"><a href="{{ route('admin.dashboard') }}">Huddle Admin</a></h1>
            <nav id="nav">
                <ul>
                    <li><a href="{{ route('admin.dashboard') }}">Statistics</a></li>
                    <li><a href="{{ route('admin.transactions') }}" style="color: #ff6600; font-weight: bold;">Transactions</a></li>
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
                    <h2>Booking Transactions</h2>
                    <p>A complete history of all user reservations.</p>
                </header>
                <div class="table-wrapper">
                    @if($bookings->count() > 0)
                        <table>
                            <thead>
                                <tr>
                                    <th class="row-number">#</th>
                                    <th>User Name</th>
                                    <th>Room</th>
                                    <th>Date</th>
                                    <th>Time Slot</th>
                                    <th style="text-align: center;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookings as $booking)
                                @php
                                    // Logic for status labels
                                    $isCancelled = ($booking->status === 'cancelled');
                                    $isPast = \Carbon\Carbon::parse($booking->booking_date)->isPast() && !\Carbon\Carbon::parse($booking->booking_date)->isToday();
                                @endphp
                                <tr style="{{ $isCancelled ? 'opacity: 0.5;' : '' }}">
                                    <td class="row-number">{{ $loop->iteration }}</td>
                                    <td><strong>{{ $booking->user->name ?? 'Unknown' }}</strong></td>
                                    <td>{{ $booking->room_name }}</td>
                                    <td>{{ $booking->booking_date }}</td>
                                    <td>{{ $booking->time_slot }}</td>
                                    <td style="text-align: center;">
                                        @if($isCancelled)
                                            <span class="status-badge status-cancelled">Cancelled</span>
                                        @elseif($isPast)
                                            <span class="status-badge status-completed">Completed</span>
                                        @else
                                            <span class="status-badge status-active">Active</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p style="text-align: center; color: #888;">No transactions found.</p>
                    @endif
                </div>
            </div>
        </section>
        <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/main.js') }}"></script>
    </body>
</html>