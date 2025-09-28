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
            --primary-hover: #dc2626; /* Red-600 */
            --secondary-color: #64748b;
            --secondary-hover: #475569;
            --background-color: #f1f5f9;
            --text-color: #0f172a;
            --card-background: #ffffff;
            --border-color: #e2e8f0;
            --success-bg: #dcfce7;
            --success-text: #166534;
            --warning-bg: #fef3c7;
            --warning-text: #92400e;
            --error-bg: #fee2e2;
            --error-text: #991b1b;
        }
        body { 
            margin: 0; 
            background: var(--background-color); 
            color: var(--text-color); 
            line-height: 1.6;
        }
        .container { 
            max-width: 1200px; 
            margin: 36px auto; 
            padding: 0 24px; 
        }
        header { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            margin-bottom: 24px; 
            padding: 24px;
            background: var(--card-background);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }
        header h1 { 
            font-size: 24px; 
            font-weight: 700; 
            margin: 0; 
        }
        nav { 
            display: flex; 
            align-items: center; 
            gap: 16px; 
            flex-wrap: wrap;
        }
        nav a { 
            color: var(--text-color); 
            text-decoration: none; 
            font-weight: 500; 
            transition: all 0.2s ease;
            padding: 8px 16px;
            border-radius: 8px;
        }
        nav a:hover { 
            color: var(--primary-color); 
            background: rgba(239, 68, 68, 0.1);
        }
        nav a.active {
            background: var(--primary-color);
            color: white;
        }
        .btn, .auth-btn { 
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 16px; 
            border-radius: 8px; 
            background: var(--primary-color); 
            color: #fff; 
            text-decoration: none; 
            border: none; 
            cursor: pointer; 
            font-weight: 500; 
            transition: all 0.2s ease-in-out;
            font-size: 14px;
        }
        .btn:hover, .auth-btn:hover { 
            transform: translateY(-1px); 
            background: var(--primary-hover);
            box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);
        }
        .btn.secondary, .auth-btn.secondary { 
            background: var(--secondary-color);
        }
        .btn.secondary:hover, .auth-btn.secondary:hover {
            background: var(--secondary-hover);
        }
        .btn.edit { 
            background: #3b82f6; /* Blue-500 */
        }
        .btn.edit:hover { 
            background: #2563eb; /* Blue-600 */
        }
        .btn.delete { 
            background: #ef4444; /* Red-500 */
        }
        .btn.delete:hover { 
            background: #dc2626; /* Red-600 */
        }
        .btn-sm { 
            padding: 6px 12px; 
            font-size: 13px; 
        }
        .btn-group { 
            display: flex; 
            gap: 8px; 
        }
        .auth-btn { 
            padding: 8px 12px; 
            font-size: 14px; 
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 16px; 
        }
        th, td { 
            padding: 12px 16px; 
            border-bottom: 1px solid var(--border-color); 
            text-align: left; 
        }
        th { 
            background: #f8fafc; 
            font-weight: 500; 
            color: #64748b; 
        }
        form.inline { 
            display: inline; 
        }
        .form-row { 
            margin-bottom: 20px; 
        }
        label { 
            display: block; 
            font-size: 14px; 
            margin-bottom: 8px; 
            color: var(--text-color); 
            font-weight: 500; 
        }
        input[type=text], input[type=email], input[type=number], input[type=password], input[type=url], input[type=datetime-local], textarea, input[type=file] { 
            width: 100%; 
            padding: 12px 16px; 
            border: 1px solid var(--border-color); 
            border-radius: 10px; 
            box-sizing: border-box; 
            background: #fdfdff; 
            transition: all 0.2s ease; 
            font-family: 'Inter', sans-serif;
            font-size: 15px;
        }
        input:focus, textarea:focus { 
            outline: none; 
            border-color: var(--primary-color); 
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); 
        }
        textarea { 
            min-height: 120px; 
            resize: vertical; 
        }
        .responsive-table { 
            width: 100%; 
            overflow-x: auto; 
        }
        .alert.success, .session-success { 
            padding: 16px; 
            background: var(--success-bg); 
            color: var(--success-text); 
            border-radius: 8px; 
            margin-bottom: 16px; 
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .admin-content {
            background: var(--card-background);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            padding: 24px;
            margin-bottom: 36px;
        }
        .admin-header {
            margin-bottom: 24px;
        }
        .admin-header h2 {
            margin: 0;
            font-size: 24px;
            color: #1e293b;
        }
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .card {
            background: var(--card-background);
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            padding: 24px;
            margin-bottom: 24px;
        }
        .card-header {
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .card-header h3 {
            margin: 0;
            font-size: 18px;
            color: #0f172a;
        }
        .card-body {
            
        }
        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin: 0 0 24px 0;
            color: #1e293b;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border-color);
        }

        @media (max-width: 720px) {
            .container { 
                margin: 18px; 
                padding: 0 16px; 
            }
            header { 
                flex-direction: column; 
                align-items: flex-start; 
                gap: 16px;
                padding: 16px;
            }
            nav { 
                width: 100%; 
                flex-wrap: wrap;
            }
            .btn, .auth-btn { 
                width: 100%; 
                text-align: center; 
                justify-content: center;
            }
            .responsive-table table { 
                font-size: 14px; 
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><a href="/" style="color:inherit;text-decoration:none">PR-SENPRU Admin</a></h1>
            <nav>
                @auth
                    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">หน้าหลัก</a>
                    <a href="{{ route('program.edit') }}" class="{{ request()->is('program') ? 'active' : '' }}">หลักสูตร</a>
                    <a href="{{ route('admin.news.index') }}" class="{{ request()->segment(2) == 'news' ? 'active' : '' }}">ข่าวสาร</a>
                    <a href="{{ route('admin.sliders.index') }}" class="{{ request()->segment(2) == 'sliders' ? 'active' : '' }}">สไลเดอร์</a>
                    <a href="{{ route('admin.careers.index') }}" class="{{ request()->segment(2) == 'careers' ? 'active' : '' }}">อาชีพหลังสำเร็จการศึกษา</a>
                    <a href="{{ route('admin.teachers.index') }}" class="{{ request()->segment(2) == 'teachers' ? 'active' : '' }}">อาจารย์ประจำหลักสูตร</a>
                    <a href="{{ route('admin.labs.index') }}" class="{{ request()->segment(2) == 'labs' ? 'active' : '' }}">ห้องปฏิบัติการ</a>
                    <a href="{{ route('admin.activities.index') }}" class="{{ request()->segment(2) == 'activities' ? 'active' : '' }}">กิจกรรมเด่นของนักศึกษา</a>
                    <a href="{{ route('admin.teacher_works.index') }}" class="{{ request()->segment(2) == 'teacher_works' ? 'active' : '' }}">ผลงานของอาจารย์</a>
                    <a href="{{ route('admin.student_works.index') }}" class="{{ request()->segment(2) == 'student_works' ? 'active' : '' }}">ผลงานนักศึกษา</a>
                    <a href="{{ route('admin.alumni.index') }}" class="{{ request()->segment(2) == 'alumni' ? 'active' : '' }}">ศิษย์เก่าของเรา</a>
                    <a href="{{ route('admin.videos.index') }}" class="{{ request()->segment(2) == 'videos' ? 'active' : '' }}">วิดีโอแนะนำหลักสูตร</a>
                    <a href="{{ route('admin.footer.edit') }}" class="{{ request()->segment(2) == 'footer' ? 'active' : '' }}">จัดการ Footer</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="auth-btn secondary" type="submit">ออกจากระบบ</button>
                    </form>
                @else
                    @if(Request::is('login'))
                        <a href="{{ url('/') }}" class="auth-btn">กลับหน้าหลัก</a>
                    @else
                        <a href="{{ route('login') }}" class="auth-btn">เข้าสู่ระบบ</a>
                    @endif
                @endauth
            </nav>
        </header>

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
