<!DOCTYPE HTML>
<html>
    <head>
        <title>Select Date - Huddle</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        <style>
            body { 
                background-color: #1a1b26; 
                color: white; 
                font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
                text-align: center;
                padding-top: 40px;
                margin: 0;
                position: relative;
            }

            .top-right-nav {
                position: absolute;
                top: 30px;
                right: 40px;
                font-size: 0.9em;
                font-weight: bold;
                z-index: 1000;
            }

            .top-right-nav a {
                color: #888;
                text-decoration: none;
                border: none;
                transition: color 0.2s ease;
            }

            .top-right-nav a:hover {
                color: #ff6600;
            }

            .container {
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse; 
                margin-top: 20px;
                background: rgba(255, 255, 255, 0.05);
            }

            th {
                background-color: #ff6600; 
                color: white;
                padding: 15px;
                font-weight: bold;
                border: 1px solid #555;
            }

            td {
                border: 1px solid #555; 
                height: 100px; 
                width: 14.28%; 
                vertical-align: top;
                padding: 10px;
                position: relative;
            }

            td:hover {
                background-color: rgba(255, 255, 255, 0.1);
            }

            .date-num {
                font-size: 1.2em;
                font-weight: bold;
                display: block;
                margin-bottom: 5px;
            }

            .book-link {
                display: block;
                margin-top: 10px;
                color: #ff6600;
                text-decoration: none;
                font-size: 0.9em;
                border: 1px solid #ff6600;
                padding: 5px;
                border-radius: 4px;
            }
            .book-link:hover {
                background-color: #ff6600;
                color: white;
            }

            .not-available {
                color: #555;
                font-size: 0.8em;
                margin-top: 10px;
            }
        </style>
    </head>
    <body>

        {{-- 1. BACK LINK (Positioned Top Right of Page) --}}
        <div class="top-right-nav">
            <a href="{{ route('dashboard') }}">Back to Dashboard</a>
        </div>

        <div class="container">
            
            {{-- 2. CENTERED TITLE --}}
            <h2>Select a Date</h2>
            <p>Booking for: <span style="color: #ff6600;">{{ $roomName ?? 'Room' }}</span></p>

            <h3 style="margin-top: 30px; border-bottom: 1px solid #444; padding-bottom: 10px;">
                {{ $monthName ?? 'Current Month' }} {{ $year ?? '2025' }}
            </h3>

            <table>
                <thead>
                    <tr>
                        <th>Sun</th>
                        <th>Mon</th>
                        <th>Tue</th>
                        <th>Wed</th>
                        <th>Thu</th>
                        <th>Fri</th>
                        <th>Sat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        @foreach($days as $index => $day)
                            
                            @if($index > 0 && $index % 7 == 0)
                                </tr><tr>
                            @endif

                            <td>
                                @if($day['date'])
                                    <span class="date-num">{{ $day['number'] }}</span>
                                    
                                    @if($day['is_bookable'])
                                        <a href="{{ route('booking.time', ['date' => $day['date'], 'room' => $roomName]) }}" class="book-link">
                                            Select
                                        </a>
                                    @else
                                        <div class="not-available">--</div>
                                    @endif
                                @else
                                    {{-- Empty cell --}}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

    </body>
</html>