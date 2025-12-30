<!DOCTYPE HTML>
<html>
    <head>
        <title>Huddle</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="assets/css/main.css" />
        <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>

        <style>
            html, body {
                height: 100%;
                overflow: hidden;
                background-color: #1a1b26; 
            }

            #page-wrapper {
                height: 100%;
                display: flex;
                flex-direction: column;
                justify-content: space-between; 
            }

            #header {
                position: relative;
                background: transparent;
                box-shadow: none;
                display: flex;
                justify-content: space-between;
                align-items: center; 
                padding: 35px 40px 20px 40px; 
                height: auto;
                line-height: normal;
                top: 0;
            }

            #header h1#logo {
                font-size: 1.5em;
                color: #e4e4e4;
                font-weight: bold;
                margin: 0;
                position: static;
                left: auto;
                margin-top: -5px; 
            }
            #header h1#logo a {
                color: #ff6600;
                text-decoration: none;
                border: none;
            }

            #nav {
                position: static;
                right: auto;
                top: auto;
                margin-top: 10px;
            }
            
            #nav ul {
                display: flex;
                align-items: center; 
                gap: 20px;
                list-style: none;
                margin: 0;
            }
            #nav ul li {
                margin: 0;
                padding: 0;
            }

            .nav-login {
                color: #cccccc !important;
                text-decoration: none;
                border: none;
                font-size: 0.9em;
                transition: color 0.3s ease;
            }
            .nav-login:hover {
                color: #ffffff !important;
            }

            .nav-register {
                background-color: #ff6600;
                color: #ffffff !important;
                padding: 10px 25px;
                border-radius: 5px;
                text-decoration: none;
                font-weight: bold;
                font-size: 0.9em;
                transition: background-color 0.3s ease;
                display: inline-block;
                line-height: 1.5em; 
            }
            
            .nav-register:hover {
                background-color: #e65c00;
                color: #ffffff !important; 
            }

            #banner {
                flex-grow: 1;
                height: auto;
                background: none;
                padding: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0;
            }
            
            #banner:before { display: none; }

            #banner .content {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                width: 100%;
                max-width: 900px;
                padding: 0 20px;
                background: none;
                box-shadow: none;
            }

            .hero-title {
                font-size: 3em;
                color: #ffffff;
                margin-bottom: 10px;
                line-height: 1.2;
            }
            
            .highlight-orange {
                color: #ff6600;
            }
            
            .hero-subtitle {
                font-size: 1.1em;
                color: #a0a0a0;
                letter-spacing: 0.5px;
                font-weight: normal;
                margin: 0;
            }

            #footer {
                background: transparent;
                padding: 20px;
                text-align: center;
                color: #555;
                font-size: 0.8em;
                position: relative;
                bottom: 0;
            }
            #footer .copyright {
                margin: 0;
                padding: 0;
                color: #666;
            }
            #footer .copyright li {
                display: inline-block;
                margin: 0 10px;
                border-left: 1px solid #444;
                padding-left: 10px;
                line-height: 1;
            }
            #footer .copyright li:first-child {
                border-left: 0;
                padding-left: 0;
            }

            @media screen and (max-width: 736px) {
                #header { padding: 30px 20px; }
                .hero-title { font-size: 2em; }
            }
        </style>
    </head>
    <body class="is-preload landing">
        <div id="page-wrapper">

            <header id="header">
                <h1 id="logo"><a href="index.html">Huddle</a></h1>
                
                <nav id="nav">
                    <ul>
                        <li><a href="login" class="nav-login">Log In</a></li>
                        <li><a href="register" class="nav-register">Register</a></li>
                    </ul>
                </nav>
            </header>

            <section id="banner">
                <div class="content">
                    
                    <h2 class="hero-title">Find your space to <span class="highlight-orange">learn & create.</span></h2>
                    <p class="hero-subtitle">UP College of Mass Communication Library Room Reservation System.</p>

                </div>
            </section>

            <footer id="footer">
                <ul class="copyright">
                    <li>&copy; 2025 UP College of Mass Communication.</li>
                    <li>System: Huddle</li>
                    <li>Design: HTML5 UP</li>
                </ul>
            </footer>

        </div>

        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/jquery.scrolly.min.js"></script>
        <script src="assets/js/jquery.dropotron.min.js"></script>
        <script src="assets/js/jquery.scrollex.min.js"></script>
        <script src="assets/js/browser.min.js"></script>
        <script src="assets/js/breakpoints.min.js"></script>
        <script src="assets/js/util.js"></script>
        <script src="assets/js/main.js"></script>

    </body>
</html>