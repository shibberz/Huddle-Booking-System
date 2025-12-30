<!DOCTYPE HTML>
<html>
    <head>
        <title>Dashboard - Huddle</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        
        <style>
            body { background-color: #1a1b26; color: #ffffff; }
            #logo a { color: #ff6600 !important; font-weight: 900 !important; letter-spacing: 1px; }
            header.major::after { background-color: #ff6600 !important; height: 3px !important; }
            
            .alert-success {
                background-color: #4cd964; color: #fff; padding: 15px; 
                border-radius: 5px; text-align: center; margin-bottom: 20px; font-weight: bold;
            }

            .btn-book {
                background-color: #ff6600 !important; color: white !important; border: none !important;
                padding: 10px 20px; border-radius: 5px; text-decoration: none; display: inline-block;
                font-weight: bold;
            }
            .btn-book:hover { background-color: #e65c00 !important; }

            .room-container {
                display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; padding: 40px 20px;
            }
            .room-card {
                background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 10px; width: 300px; padding: 20px; text-align: center;
            }
            
            .table-wrapper { margin-top: 30px; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 10px; }
            table { width: 100%; border-collapse: collapse; }
            th { text-align: left; color: #ff6600; padding: 10px; border-bottom: 1px solid #444; }
            td { padding: 10px; border-bottom: 1px solid #333; color: #ddd; }
            
            .btn-delete {
                background-color: #ff4444; color: white; border: none; padding: 5px 10px; 
                border-radius: 4px; cursor: pointer; font-size: 0.8em;
            }
            .btn-delete:hover { background-color: #cc0000; }
            
            .status-completed { color: #888; font-size: 0.85em; font-style: italic; font-weight: bold; }
            .status-cancelled { color: #ff4444; font-size: 0.85em; font-style: italic; font-weight: bold; }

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
            <h1 id="logo"><a href="{{ route('dashboard') }}">Huddle</a></h1>
            <nav id="nav">
                <ul>
                    @if(Auth::user()->user_type_id == 1)
                        <li>
                            <a href="{{ url('/admin/transactions') }}" style="color: #ff6600; font-weight: bold; margin-right: 15px;">
                                Transactions
                            </a>
                        </li>
                    @endif

                    <li style="color: white; margin-right: 15px;">Hello, {{ Auth::user()->name }}</li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-logout">Log Out</button>
                        </form>
                    </li>
                </ul>
            </nav>
        </header>

        <section id="main" class="wrapper">
            <div class="inner">
                <header class="major" style="text-align: center;">
                    <h2>Welcome to Huddle</h2>
                    <p>Select a room below to start your reservation.</p>
                </header>

                @if(session('status'))
                    <div class="alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="room-container">
                    <div class="room-card">
                        <h3>Viewing Room</h3>
                        <p>Equipped with AV gear for screenings.</p>
                        <a href="{{ route('booking.calendar', ['room' => 'Viewing Room']) }}" class="btn-book">Book Now</a>
                    </div>
                    
                    <div class="room-card">
                        <h3>Discussion Room</h3>
                        <p>Perfect for group study and meetings.</p>
                        <a href="{{ route('booking.calendar', ['room' => 'Discussion Room']) }}" class="btn-book">Book Now</a>
                    </div>
                </div>

                <h3 style="margin-top: 50px; padding-left: 40px; border-bottom: 1px solid #444; padding-bottom: 10px;">My Bookings</h3>
                
                <div class="table-wrapper">
                    @if(isset($bookings) && $bookings->count() > 0)
                        <table>
                            <thead>
                                <tr><th>Room</th><th>Date</th><th>Time</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                @foreach($bookings as $booking)
                                @php
                                    $now = \Carbon\Carbon::now(); 
                                    $bookingDate = \Carbon\Carbon::parse($booking->booking_date);
                                    
                                    // 1. Check if it's already cancelled in DB
                                    $isCancelled = ($booking->status === 'cancelled');

                                    // 2. Check if it's in the past
                                    if ($bookingDate->isPast() && !$bookingDate->isToday()) {
                                        $isPast = true;
                                    } elseif ($bookingDate->isToday()) {
                                        $timeParts = explode(' - ', $booking->time_slot);
                                        $endTimeStr = trim(end($timeParts)); 
                                        $bookingEnd = \Carbon\Carbon::parse($booking->booking_date . ' ' . $endTimeStr);
                                        $isPast = $now->greaterThan($bookingEnd);
                                    } else {
                                        $isPast = false;
                                    }
                                @endphp
                                <tr style="{{ $isCancelled ? 'opacity: 0.5;' : '' }}">
                                    <td>{{ $booking->room_name }}</td>
                                    <td>{{ $booking->booking_date }}</td>
                                    <td>{{ $booking->time_slot }}</td>
                                    <td>
                                        @if($isCancelled)
                                            <span class="status-cancelled">Cancelled</span>
                                        @elseif($isPast)
                                            <span class="status-completed">Completed</span>
                                        @else
                                            <form action="{{ route('booking.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete">Cancel</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p style="text-align: center; color: #888; margin-top: 10px;">You have no bookings yet.</p>
                    @endif
                </div>
            </div>
        </section>

        <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/js/main.js') }}"></script>
    </body>
</html>