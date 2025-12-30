<!DOCTYPE HTML>
<html>
    <head>
        <title>Login - Huddle</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
        <style>
            body { background-color: #1a1b26; display: flex; align-items: center; justify-content: center; height: 100vh; }
            .login-card {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 10px; padding: 40px; width: 100%; max-width: 400px; text-align: center;
            }
            input { margin-bottom: 15px; background: rgba(0,0,0,0.3) !important; color: white !important; border-color: #444 !important; }
            .btn-login {
                background-color: #ff6600; color: white; border: none; font-weight: bold;
                width: 100%; padding: 10px; border-radius: 5px; cursor: pointer; display: block;
            }
            .btn-login:hover { background-color: #e65c00; }
            .error-msg { color: #ff4444; font-size: 0.8em; margin-bottom: 10px; display: block; }
            .forgot-link { color: #cccccc; font-size: 0.8em; text-decoration: none; transition: color 0.2s; }
            .forgot-link:hover { color: #ff6600; }
        </style>
    </head>
    <body>

        <div class="login-card">
            <h2 style="color: white; margin-bottom: 20px;">Huddle Login</h2>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <input type="email" name="up_mail" placeholder="UP Email Address" required 
                       value="{{ old('up_mail') }}" />
                @error('up_mail') <span class="error-msg">{{ $message }}</span> @enderror

                <input type="password" name="password" placeholder="Password" required />
                @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                
                <div style="text-align: right; margin-bottom: 15px;">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Forgot your password?
                        </a>
                    @endif
                </div>
                <button type="submit" class="btn-login">Log In</button>
            </form>

            <p style="margin-top: 20px; font-size: 0.9em;">
                Don't have an account? <a href="{{ route('register') }}" style="color: #ff6600;">Register</a>
            </p>
        </div>

    </body>
</html>