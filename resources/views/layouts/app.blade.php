<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>My Thinking Spot</title>
        <!-- Bootstrap CSS -->
        <link href="https://fonts.googleapis.com/css2?family=Merienda&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Boogaloo&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            html, body {
                height: 100%;
            }
            body {
                display: flex;
                flex-direction: column;
                min-height: 100vh;

                background-image: 
                    linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                    url('{{ asset('images/blog_background.png')}}');
                background-size: cover;     
                background-position: center; 
                background-repeat: no-repeat; 
                background-attachment: fixed; 
            }
            main {
                flex: 1;
                position: relative;
            }

            .card-glass {
                background: rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                color: white; /* adjust for dark backgrounds */
            }
        </style>
    </head>
    <body>
        <!-- Navbar -->
        <header>
            <nav class="navbar card-glass">
                <div class="container-fluid">
                    <a class="navbar-brand text-white" style="font-family: 'Boogaloo'; font-size: 2.0rem;" href="{{ route('posts.index') }}">
                        <span class="me-2" style="font-size: 1.5rem;">🤔</span>
                        My Thinking Spot</a>
                </div>
            </nav>
        </header>

        <!-- Content -->
        <main class="container py-4 flex-grow-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="footer mt-auto py-3 bg-dark">
            <div class="container d-lg-flex justify-content-between">
                <span class="text-light">Laravel Blog &copy; 2023</span>
            </div>
        </footer>
    </body>
</html>