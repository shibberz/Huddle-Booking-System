<!DOCTYPE HTML>
<html>
    <head>
        <title>Register - Huddle</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        <style>
            body { 
                background-color: #1a1b26; 
                display: flex; 
                align-items: center; 
                justify-content: center; 
                min-height: 100vh; 
                font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
                margin: 0;
            }
            
            .login-card {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 10px; 
                padding: 40px; 
                width: 100%; 
                max-width: 500px; 
                text-align: center; 
                margin: 20px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            }

            .input-group {
                margin-bottom: 15px;
                width: 100%;
                text-align: left;
            }

            input, select { 
                background: rgba(0,0,0,0.3) !important; 
                color: white !important; 
                border-color: #444 !important; 
                width: 100%; 
                padding: 12px; 
                border-radius: 5px; 
                border: 1px solid #444; 
                box-sizing: border-box;
                appearance: none; 
            }

            option {
                background-color: #2b2b2b;
                color: white;
            }
            
            ::placeholder { color: #888; opacity: 1; }
            
            .btn-login {
                background-color: #ff6600; 
                color: white; 
                border: none; 
                font-weight: bold;
                width: 100%; 
                padding: 12px; 
                border-radius: 5px; 
                cursor: pointer; 
                display: block; 
                margin-top: 25px;
                font-size: 1rem;
                transition: background 0.3s ease;
            }
            .btn-login:hover { background-color: #e65c00; }
            
            .row { display: flex; gap: 15px; }
            .row .input-group { flex: 1; } 
            
            .error-msg { 
                color: #ff4444; 
                font-size: 0.8em; 
                margin-top: 5px; 
                display: block; 
            }
        </style>
    </head>
    <body>

        <div class="login-card">
            <h2 style="color: white; margin-bottom: 30px;">Create Account</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="row">
                    <div class="input-group">
                        <input type="text" name="first_name" placeholder="First Name" required value="{{ old('first_name') }}" />
                        @error('first_name') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="input-group">
                        <input type="text" name="last_name" placeholder="Last Name" required value="{{ old('last_name') }}" />
                        @error('last_name') <span class="error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="input-group">
                    <input type="text" name="id_number" placeholder="ID Number" value="{{ old('id_number') }}" />
                    @error('id_number') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <select name="user_type_id" required>
                        <option value="" disabled selected>Select Status</option>
                        <option value="1" {{ old('user_type_id') == '1' ? 'selected' : '' }}>Admin</option>
                        <option value="2" {{ old('user_type_id') == '2' ? 'selected' : '' }}>Student</option>
                        <option value="3" {{ old('user_type_id') == '3' ? 'selected' : '' }}>Faculty</option>
                    </select>
                    @error('user_type_id') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <input type="email" name="up_mail" placeholder="UP Email Address" required value="{{ old('up_mail') }}" />
                    @error('up_mail') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Password (Min 6 chars)" required />
                    @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="input-group">
                    <input type="password" name="password_confirmation" placeholder="Confirm Password" required />
                </div>
                
                <button type="submit" class="btn-login">Register</button>
            </form>

            <p style="margin-top: 20px; font-size: 0.9em; color: #bbb;">
                Already have an account? <a href="{{ route('login') }}" style="color: #ff6600; text-decoration: none;">Log In</a>
            </p>
        </div>

    </body>
</html>