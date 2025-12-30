<!DOCTYPE HTML>
<html>
    <head>
        <title>Select Time - Huddle</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        
        <style>
            body { background-color: #1a1b26; color: #ffffff; }
            #logo a { color: #ff6600 !important; font-weight: 900 !important; letter-spacing: 1px; }
            header.major::after { background-color: #ff6600 !important; }

            .time-card {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 8px; padding: 20px; margin-bottom: 15px;
                display: flex; justify-content: space-between; align-items: center;
            }
            .time-text { font-size: 1.2em; font-weight: bold; color: white; }
            .booked-by { color: #ff4444; font-style: italic; }
            .available-txt { color: #4cd964; }

            .alert-error {
                background: #ff4444; color: white; padding: 10px; 
                border-radius: 5px; margin-bottom: 20px; text-align: center;
            }

            .btn-book {
                background-color: #ff6600; color: white; padding: 8px 25px; 
                border-radius: 5px; text-decoration: none; font-weight: bold; border: none; cursor: pointer;
            }
            .btn-book:hover { background-color: #e65c00; }
            
            .btn-disabled {
                background-color: #333; color: #777; padding: 8px 25px; 
                border-radius: 5px; cursor: not-allowed; border:none;
            }
        </style>
    </head>
    <body class="is-preload">

        <header id="header" style="background-color: #15161f;">
            <h1 id="logo"><a href="{{ route('dashboard') }}">Huddle</a></h1>
            <nav id="nav">
                <ul>
                    {{-- This is the top-right link you mentioned --}}
                    <li><a href="{{ route('booking.calendar', ['room' => $room]) }}">Back to Calendar</a></li>
                </ul>
            </nav>
        </header>

        <section id="main" class="wrapper">
            <div class="inner">
                
                <header class="major" style="text-align: center;">
                    <h2>Schedule for {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</h2>
                    <p>Room: <strong style="color: #ff6600">{{ $room }}</strong></p>
                </header>

                <div style="max-width: 800px; margin: 0 auto;">

                    @if(session('error'))
                        <div class="alert-error">{{ session('error') }}</div>
                    @endif

                    @php
                        // 1. Define Standard Time Slots
                        $allSlots = [
                            '09:00 AM - 10:00 AM',
                            '10:00 AM - 11:00 AM',
                            '11:00 AM - 12:00 PM',
                            '01:00 PM - 02:00 PM',
                            '02:00 PM - 03:00 PM',
                            '03:00 PM - 04:00 PM',
                            '04:00 PM - 05:00 PM'
                        ];
                        
                        // Flag to check if we showed ANY slots
                        $hasSlots = false;
                    @endphp

                    @foreach($allSlots as $slot)
                        @php
                            // --- FIXED LOGIC: STRICT MANILA TIMEZONE CHECK ---
                            $timezone = 'Asia/Manila';
                            $nowInManila = \Carbon\Carbon::now($timezone);
                            $startTime = explode(' - ', $slot)[0];
                            $slotTime = \Carbon\Carbon::parse($date . ' ' . $startTime, $timezone);
                            
                            if ($nowInManila->gt($slotTime)) {
                                continue;
                            }

                            $hasSlots = true;
                            $isTaken = in_array($slot, $takenSlots);
                        @endphp

                        <div class="time-card">
                            <div>
                                <span class="time-text">{{ $slot }}</span><br>
                                
                                @if($isTaken)
                                    <span class="booked-by">Unavailable</span>
                                @else
                                    <span class="available-txt">● Available</span>
                                @endif
                            </div>

                            @if($isTaken)
                                <button class="btn-disabled" disabled>Unavailable</button>
                            @else
                                <form action="{{ route('booking.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="room" value="{{ $room }}">
                                    <input type="hidden" name="date" value="{{ $date }}">
                                    <input type="hidden" name="time" value="{{ $slot }}">

                                    <button type="submit" class="btn-book">Book Slot</button>
                                </form>
                            @endif
                        </div>
                    @endforeach

                    {{-- If all slots were skipped, just show the text --}}
                    @if(!$hasSlots)
                        <div style="text-align: center; padding: 60px;">
                            <h3 style="color: #bbb;">No more slots available for today.</h3>
                            <p style="color: #888;">Please select a future date from the calendar.</p>
                        </div>
                    @endif

                </div>
            </div>
        </section>

    </body>
</html>