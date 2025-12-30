<!DOCTYPE HTML>
<html>
    <head>
        <title>Notifications - Huddle Admin</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        <style>
            body { background-color: #1a1b26; color: #ffffff; }
            #logo a { color: #ff6600 !important; font-weight: 900 !important; }
            
            header.major::after { background-color: #ff6600 !important; height: 3px !important; } 
    
            .notif-card { 
                background: rgba(255, 255, 255, 0.05); 
                padding: 20px; 
                margin-bottom: 15px; 
                border-radius: 0 10px 10px 0; 
                display: flex; 
                justify-content: space-between; 
                align-items: center; 
                border-left: 5px solid #4cd964; 
                transition: 0.3s;
            }

            .notif-user { color: #ff6600; font-weight: bold; }
            .notif-room { color: #4cd964; font-weight: bold; }
            .status-cancelled-text { color: #ff4444; font-weight: bold; text-transform: uppercase; font-size: 0.8em; }
            .status-active-text { color: #4cd964; font-weight: bold; text-transform: uppercase; font-size: 0.8em; }
            .status-completed-text { color: #888; font-weight: bold; text-transform: uppercase; font-size: 0.8em; }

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
                    <li><a href="{{ route('admin.dashboard') }}">Statistics</a></li>
                    <li><a href="{{ route('admin.transactions') }}">Transactions</a></li>
                    <li><a href="{{ route('admin.notifications') }}" style="color: #ff6600; font-weight: bold;">Notifications</a></li>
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
                    <h2>Recent Activity</h2>
                    <p>Track new room reservations and student cancellations.</p>
                </header>

                <div class="notif-container">
                    @forelse($notifications as $notif)
                        @php 
                            // 1. Identify Status
                            $isCancelled = ($notif->status === 'cancelled');
                            
                            // 2. Identify if the date is in the past
                            // We parse the booking date and check if it's before today
                            $bookingDate = \Carbon\Carbon::parse($notif->booking_date);
                            $isPast = $bookingDate->isPast() && !$bookingDate->isToday();
                            
                            // 3. Determine Color
                            $borderColor = '#4cd964'; // Default Green
                            if ($isCancelled) {
                                $borderColor = '#ff4444'; // Red
                            } elseif ($isPast) {
                                $borderColor = '#888'; // Gray
                            }
                        @endphp
                        
                        <div class="notif-card" style="border-left-color: {{ $borderColor }}; {{ $isPast && !$isCancelled ? 'opacity: 0.7;' : '' }}">
                            <div>
                                <span class="notif-user">{{ $notif->user->name ?? 'A student' }}</span> 
                                booked the <span class="notif-room">{{ $notif->room_name }}</span>
                                
                                <div style="color: #bbb; font-size: 0.9em; margin-top: 5px;">
                                    Date: {{ $notif->booking_date }} ({{ $notif->time_slot }})
                                </div>
                                
                                <div style="margin-top: 8px;">
                                    @if($isCancelled)
                                        <span class="status-cancelled-text">● Cancelled by User</span>
                                    @elseif($isPast)
                                        <span class="status-completed-text">● Completed / Past Reservation</span>
                                    @else
                                        <span class="status-active-text">● Active Reservation</span>
                                    @endif
                                </div>
                            </div>

                            <div style="text-align: right;">
                                <div style="color: #888; font-style: italic; font-size: 0.85em;">
                                    {{ $notif->updated_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 50px; background: rgba(255,255,255,0.02); border-radius: 10px;">
                            <p style="color: #555; margin: 0;">No recent activity to show.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/main.js') }}"></script>
    </body>
</html>