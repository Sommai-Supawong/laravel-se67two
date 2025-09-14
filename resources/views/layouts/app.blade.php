<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $title ?? 'PR-SENPRU' }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            font-family: 'Inter', sans-serif;
            --primary-color: #ef4444; /* Red-500 */
            --secondary-color: #64748b;
            --background-color: #f8fafc;
            --text-color: #0f172a;
            --card-background: #ffffff;
            --border-color: #e2e8f0;
            --success-bg: #dcfce7;
            --success-text: #166534;
        }
        body { margin: 0; background: var(--background-color); color: var(--text-color); }
        .container { max-width: 960px; margin: 36px auto; padding: 24px; background: var(--card-background); border-radius: 16px; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1); }
        header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        header h1 { font-size: 20px; font-weight: 700; margin: 0; }
        nav { display: flex; align-items: center; gap: 16px; }
        nav a { color: var(--text-color); text-decoration: none; font-weight: 500; transition: color 0.2s ease; }
        nav a:hover { color: var(--primary-color); }
        .btn, .auth-btn { display: inline-block; padding: 10px 16px; border-radius: 8px; background: var(--primary-color); color: #fff; text-decoration: none; border: none; cursor: pointer; font-weight: 500; transition: all 0.2s ease-in-out; }
        .btn:hover, .auth-btn:hover { transform: translateY(-1px); filter: brightness(1.1); }
        .btn.secondary, .auth-btn.secondary { background: var(--secondary-color); }
        .auth-btn { padding: 8px 12px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 12px 16px; border-bottom: 1px solid var(--border-color); text-align: left; }
        th { background: #f8fafc; font-weight: 500; color: #64748b; }
        form.inline { display: inline; }
        .form-row { margin-bottom: 16px; }
        label { display: block; font-size: 14px; margin-bottom: 8px; color: var(--text-color); font-weight: 500; }
        input[type=text], input[type=email], input[type=number], input[type=password], input[type=url], input[type=datetime-local], textarea, input[type=file] { width: 100%; padding: 12px; border: 1px solid var(--border-color); border-radius: 10px; box-sizing: border-box; background: #fdfdff; transition: all 0.2s ease; }
        input:focus, textarea:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); }
        textarea { min-height: 120px; resize: vertical; }
        .responsive-table { width: 100%; overflow-x: auto; }
        .alert.success, .session-success { padding: 12px; background: var(--success-bg); color: var(--success-text); border-radius: 8px; margin-bottom: 16px; }

        @media (max-width: 720px) {
            .container { margin: 18px; padding: 16px; border-radius: 12px; }
            header { flex-direction: column; align-items: flex-start; gap: 12px; }
            nav { width: 100%; justify-content: space-between; }
            .btn, .auth-btn { width: 100%; text-align: center; }
            .responsive-table table { font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><a href="/" style="color:inherit;text-decoration:none">PR-SENPRU</a></h1>
            <nav>
                @auth
                    <a href="{{ url('/') }}">Home</a>
                    <a href="{{ route('program.edit') }}">Program</a>
                    <a href="{{ route('admin.news.index') }}">News</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="auth-btn secondary" type="submit">Logout</button>
                    </form>
                @else
                    @if(Request::is('login'))
                        <a href="{{ url('/') }}" class="auth-btn">Back</a>
                    @else
                        <a href="{{ route('login') }}" class="auth-btn">Login</a>
                    @endif
                @endauth
            </nav>
        </header>

        <main>
            @if(session('success'))
                <div class="session-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
