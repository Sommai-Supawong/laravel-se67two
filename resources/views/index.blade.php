<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $program->program_name_th ?? 'หลักสูตรวิศวกรรมซอฟต์แวร์' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #870000;
            --secondary-color: #ef4444;
            --accent-color: #ffd32a;
            --light-bg: #f8f9fa;
            --dark-text: #2c3e50;
            --light-text: #6c757d;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: var(--dark-text);
        }

        .top-header {
            background-color: var(--primary-color);
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #6a0000 100%);
            color: white;
            padding: 100px 0 60px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="30" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="30" cy="70" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="70" cy="80" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
            position: relative;
            z-index: 1;
        }

        .hero-subtitle {
            font-size: 1.8rem;
            font-weight: 300;
            margin-bottom: 1.5rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .hero-description {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.85;
            position: relative;
            z-index: 1;
            max-width: 800px;
        }

        .btn-guide {
            background-color: white;
            color: var(--primary-color);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 1;
        }

        .btn-guide:hover {
            background-color: #f8f9fa;
            color: #6a0000;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-outline-light {
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            position: relative;
            z-index: 1;
        }

        .btn-outline-light:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.8);
        }

        .section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 3rem;
            position: relative;
            text-align: center;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-color) 0%, var(--secondary-color) 100%);
            border-radius: 2px;
        }

        .section-bg {
            background-color: var(--light-bg);
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            height: 100%;
            margin-bottom: 25px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 25px;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--dark-text);
        }

        .card-text {
            color: var(--light-text);
            line-height: 1.6;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            height: 100%;
            border: 1px solid #e9ecef;
        }

        .info-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 15px;
        }

        .info-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-color) 0%, var(--secondary-color) 100%);
            border-radius: 2px;
        }

        .info-item {
            margin-bottom: 1.2rem;
            font-size: 1.05rem;
            line-height: 1.6;
            padding: 12px 0;
            border-bottom: 1px dashed #e9ecef;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: var(--dark-text);
            display: block;
            margin-bottom: 5px;
        }

        .info-value {
            color: var(--light-text);
        }

        .badge-primary {
            background-color: var(--primary-color);
            font-weight: 500;
        }

        .badge-secondary {
            background-color: var(--secondary-color);
            font-weight: 500;
        }

        .badge-accent {
            background-color: var(--accent-color);
            color: var(--dark-text);
            font-weight: 500;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(135, 0, 0, 0.5);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            background-size: 60% 60%;
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-radius: 50%;
            font-size: 1.8rem;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(135, 0, 0, 0.2);
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--dark-text);
        }

        .feature-text {
            color: var(--light-text);
            line-height: 1.7;
        }

        .counter-box {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .counter-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .counter-label {
            font-size: 1.1rem;
            color: var(--light-text);
            font-weight: 500;
        }

        footer {
            background-color: var(--dark-text);
            color: white;
            padding: 50px 0 20px;
        }

        .footer-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .footer-link {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }

        .footer-link:hover {
            color: white;
            padding-left: 5px;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background-color: var(--primary-color);
            transform: translateY(-3px);
        }

        .copyright {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 40px;
            color: #adb5bd;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1.4rem;
            }

            .section {
                padding: 50px 0;
            }

            .section-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <div class="top-header">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <span>ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์</span>
                </div>
                <div class="col-md-4 text-end">
                    @auth
                        <form method="POST" action="{{ route('logout') }}" style="display:inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-light" type="submit">Logout</button>
                        </form>
                    @else
                        <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="hero-title">{{ $program->program_name_th ?? 'ยังไม่ได้ตั้งค่าหลักสูตร' }}</h1>
                    <h2 class="hero-subtitle">{{ $program->program_name_en ?? '' }}</h2>
                    <p class="hero-description">
                        ยินดีต้อนรับสู่หลักสูตรวิศวกรรมซอฟต์แวร์ สาขาวิชาวิศวกรรมซอฟต์แวร์ ที่มุ่งเน้นการผลิตบัณฑิตที่มีคุณภาพ 
                        พร้อมความรู้และทักษะที่ทันสมัยเพื่อรองรับอุตสาหกรรมเทคโนโลยีสารสนเทศในประเทศไทยและนานาชาติ
                    </p>
                    <div style="display:flex;gap:15px;flex-wrap:wrap">
                        <button class="btn btn-guide"><i class="fas fa-book me-2"></i>คู่มือหลักสูตร</button>
                        @auth
                            <a href="{{ route('program.edit') }}" class="btn btn-outline-light"><i class="fas fa-edit me-2"></i>แก้ไขหลักสูตร</a>
                        @endauth
                    </div>
                    @if(isset($updatedAt))
                        <div style="margin-top:20px;color:rgba(255,255,255,0.9);font-size:0.9rem">
                            <i class="fas fa-clock me-2"></i>อัปเดตล่าสุด: {{ $updatedAt->format('j F Y H:i น.') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Slider Section -->
    <section class="section" style="padding: 20px 0; background-color: #f8f9fa;">
        <div class="container">
            <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                @if(isset($sliders) && $sliders->count() > 0)
                <div class="carousel-indicators">
                    @foreach($sliders as $key => $slider)
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $key+1 }}"></button>
                    @endforeach
                </div>
                <div class="carousel-inner rounded-3 overflow-hidden">
                    @foreach($sliders as $key => $slider)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                        <a href="{{ $slider->url }}" target="_blank">
                            <img src="{{ $slider->image_url }}" class="d-block w-100" alt="{{ $slider->title }}" style="height: 500px; width: 100%; object-fit: cover;">
                        </a>
                        <div class="carousel-caption" style="background: rgba(0, 0, 0, 0.5); padding: 20px; border-radius: 10px; bottom: 0; left: 50%; transform: translateX(-50%); width: 90%;">
                            <h3 class="text-white mb-2">{{ $slider->title }}</h3>
                            <p class="text-white mb-0">{{ $slider->url }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                @else
                <!-- Fallback content when no sliders exist -->
                <div class="text-center p-5" style="background: white; border-radius: 20px;">
                    <i class="fas fa-laptop-code" style="font-size:5rem;color:#870000;margin-bottom:20px"></i>
                    <h3 style="color:#870000;font-weight:600">ยินดีต้อนรับสู่หลักสูตรวิศวกรรมซอฟต์แวร์</h3>
                    <p style="color:#64748b;margin-top:15px">
                        ยังไม่มีข้อมูลสไลเดอร์ในขณะนี้
                    </p>
                    @auth
                    <a href="{{ route('admin.sliders.index') }}" class="btn btn-guide mt-3" style="background-color: #870000; color: white;">
                        <i class="fas fa-plus me-2"></i>เพิ่มสไลเดอร์
                    </a>
                    @endauth
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Program Overview Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">ภาพรวมหลักสูตร</h2>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="info-card">
                        <h3 class="info-title">ข้อมูลหลักสูตร</h3>

                        <div class="info-item">
                            <span class="info-label">ชื่อปริญญา (ไทย):</span>
                            <span class="info-value">{{ $program->degree_th ?? '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">ชื่อปริญญา (อังกฤษ):</span>
                            <span class="info-value">{{ $program->degree_en ?? '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">จำนวนหน่วยกิตที่ต้องเรียน:</span>
                            <span class="info-value">{{ $program->credits_required ?? '-' }} หน่วยกิต</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="info-card">
                        <h3 class="info-title">รายละเอียดการศึกษา</h3>

                        <div class="info-item">
                            <span class="info-label">ภาษาที่ใช้ในการสอน:</span>
                            <span class="info-value">{{ $program->language_th ?? '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">ค่าลงทะเบียนต่อปี:</span>
                            <span class="info-value">{{ $program->tuition_fee ? number_format($program->tuition_fee) . ' บาท' : '-' }}</span>
                        </div>

                        <div class="info-item">
                            <span class="info-label">หลักสูตรปี:</span>
                            <span class="info-value">{{ $program->curriculum_year ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Careers Section -->
    @if(isset($careers) && $careers->count() > 0)
    <section class="section section-bg">
        <div class="container">
            <h2 class="section-title">อาชีพหลังสำเร็จการศึกษา</h2>
            
            <div class="row g-4">
                @foreach($careers as $career)
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="feature-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <h3 class="card-title text-center">{{ $career->title_th }}</h3>
                            @if($career->description_th)
                            <p class="card-text">{{ Str::limit(strip_tags($career->description_th), 120) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Teachers Section -->
    @if(isset($teachers) && $teachers->count() > 0)
    <section class="section">
        <div class="container">
            <h2 class="section-title">อาจารย์ประจำหลักสูตร</h2>
            
            <div class="row g-4">
                @foreach($teachers as $teacher)
                <div class="col-md-6 col-lg-3">
                    <div class="card text-center">
                        @if($teacher->image_path)
                        <img src="{{ $teacher->image_url }}" class="card-img-top" alt="{{ $teacher->name_th }}">
                        @else
                        <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-user-graduate" style="font-size:4rem;color:#6c757d"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <h3 class="card-title">{{ $teacher->name_th }}</h3>
                            <p class="text-muted">{{ $teacher->position_th }}</p>
                            @if($teacher->bio_th)
                            <p class="card-text">{{ Str::limit(strip_tags($teacher->bio_th), 80) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Labs Section -->
    @if(isset($labs) && $labs->count() > 0)
    <section class="section section-bg">
        <div class="container">
            <h2 class="section-title">ห้องปฏิบัติการ</h2>
            
            <div class="row g-4">
                @foreach($labs as $lab)
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        @if($lab->image_path)
                        <img src="{{ $lab->image_url }}" class="card-img-top" alt="{{ $lab->name_th }}">
                        @else
                        <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-flask" style="font-size:4rem;color:#6c757d"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <h3 class="card-title">{{ $lab->name_th }}</h3>
                            <p class="text-muted mb-2">{{ $lab->building_th }}</p>
                            @if($lab->description_th)
                            <p class="card-text">{{ Str::limit(strip_tags($lab->description_th), 100) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- News Section -->
    @if(isset($news) && $news->count() > 0)
    <section class="section section-bg">
        <div class="container">
            <h2 class="section-title">ข่าวประชาสัมพันธ์</h2>
            <div class="row g-4">
                @foreach($news as $item)
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        @if($item->image_path)
                        <a href="{{ $item->link ?? '#' }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ $item->image_url }}" class="card-img-top" alt="{{ $item->title }}">
                        </a>
                        @endif
                        <div class="card-body">
                            <h3 class="card-title">{{ $item->title }}</h3>
                            <p class="text-muted mb-2"><i class="far fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('j F Y') }}</p>
                            <p class="card-text">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                            @if($item->link)
                            <a href="{{ $item->link }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                                อ่านเพิ่มเติม <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Activities Section -->
    @if(isset($activities) && $activities->count() > 0)
    <section class="section">
        <div class="container">
            <h2 class="section-title">กิจกรรมเด่นของนักศึกษา</h2>
            
            <div class="row g-4">
                @foreach($activities as $activity)
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        @if($activity->cover_image_path)
                        <img src="{{ asset('storage/' . $activity->cover_image_path) }}" class="card-img-top" alt="{{ $activity->title_th }}">
                        @elseif($activity->image_path)
                        <img src="{{ asset('storage/' . $activity->image_path) }}" class="card-img-top" alt="{{ $activity->title_th }}">
                        @else
                        <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-calendar-alt" style="font-size:4rem;color:#6c757d"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <h3 class="card-title">{{ $activity->title_th }}</h3>
                            <p class="text-muted mb-2"><i class="far fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($activity->activity_date)->translatedFormat('j F Y') }}</p>
                            @if($activity->description_th)
                            <p class="card-text">{{ Str::limit(strip_tags($activity->description_th), 100) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Teacher Works Section -->
    @if(isset($teacherWorks) && $teacherWorks->count() > 0)
    <section class="section section-bg">
        <div class="container">
            <h2 class="section-title">ผลงานของอาจารย์</h2>
            
            <div class="row g-4">
                @foreach($teacherWorks as $work)
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        @if($work->image_path)
                        <img src="{{ asset('storage/' . $work->image_path) }}" class="card-img-top" alt="{{ $work->title_th }}">
                        @else
                        <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-award" style="font-size:4rem;color:#6c757d"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <h3 class="card-title">{{ $work->title_th }}</h3>
                            <p class="text-muted mb-2">{{ $work->teacher->name_th }}</p>
                            @if($work->description_th)
                            <p class="card-text">{{ Str::limit(strip_tags($work->description_th), 100) }}</p>
                            @endif
                            @if($work->work_date)
                            <p class="text-muted mb-0"><i class="far fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($work->work_date)->translatedFormat('j F Y') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Student Works Section -->
    @if(isset($studentWorks) && $studentWorks->count() > 0)
    <section class="section">
        <div class="container">
            <h2 class="section-title">ผลงานนักศึกษา</h2>
            
            <div class="row g-4">
                @foreach($studentWorks as $work)
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        @if($work->image_path)
                        <img src="{{ asset('storage/' . $work->image_path) }}" class="card-img-top" alt="{{ $work->title_th }}">
                        @else
                        <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-graduation-cap" style="font-size:4rem;color:#6c757d"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <h3 class="card-title">{{ $work->title_th }}</h3>
                            <p class="text-muted mb-2">{{ $work->student_names }}</p>
                            @if($work->presented_at)
                            <p class="text-muted mb-1"><small>{{ $work->presented_at }}</small></p>
                            @endif
                            @if($work->description_th)
                            <p class="card-text">{{ Str::limit(strip_tags($work->description_th), 80) }}</p>
                            @endif
                            <p class="text-muted mb-0"><i class="far fa-calendar me-1"></i> ปี {{ $work->year }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Alumni Section -->
    @if(isset($alumni) && $alumni->count() > 0)
    <section class="section section-bg">
        <div class="container">
            <h2 class="section-title">ศิษย์เก่าของเรา</h2>
            
            <div class="row g-4">
                @foreach($alumni as $alumnus)
                <div class="col-md-6 col-lg-3">
                    <div class="card text-center">
                        @if($alumnus->image_path)
                        <img src="{{ asset('storage/' . $alumnus->image_path) }}" class="card-img-top" alt="{{ $alumnus->name_th }}">
                        @else
                        <div style="height:200px;background:#f8f9fa;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-user-graduate" style="font-size:4rem;color:#6c757d"></i>
                        </div>
                        @endif
                        <div class="card-body">
                            <h3 class="card-title">{{ $alumnus->name_th }}</h3>
                            <p class="text-muted">{{ $alumnus->position_th }}</p>
                            <p class="text-muted mb-2">{{ $alumnus->company_th }}</p>
                            @if($alumnus->role_th)
                            <p class="card-text">{{ Str::limit(strip_tags($alumnus->role_th), 80) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Videos Section -->
    @if(isset($videos) && $videos->count() > 0)
    <section class="section">
        <div class="container">
            <h2 class="section-title">วิดีโอแนะนำหลักสูตร</h2>
            
            <div class="row">
                @php
                    $featuredVideo = $videos->firstWhere('is_featured', true) ?? $videos->first();
                @endphp
                
                @if($featuredVideo)
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">{{ $featuredVideo->title_th }}</h3>
                            <div class="video-container mb-3">
                                <!-- Extract YouTube video ID from URL -->
                                @php
                                    $videoId = '';
                                    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $featuredVideo->url, $matches)) {
                                        $videoId = $matches[1];
                                    }
                                @endphp
                                @if($videoId)
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" 
                                            title="{{ $featuredVideo->title_th }}" 
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                            allowfullscreen></iframe>
                                @else
                                    <div style="height:100%;display:flex;align-items:center;justify-content:center;background:#f8f9fa">
                                        <i class="fas fa-video-slash" style="font-size:3rem;color:#6c757d"></i>
                                    </div>
                                @endif
                            </div>
                            @if($featuredVideo->description_th)
                            <p class="card-text">{{ $featuredVideo->description_th }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
                
                @if($videos->count() > 1)
                <div class="col-12 mt-4">
                    <div class="row g-3">
                        @foreach($videos->skip($featuredVideo ? 1 : 0) as $video)
                        <div class="col-md-6 col-lg-4">
                            <div class="card">
                                @if($video->thumbnail_path)
                                <img src="{{ asset('storage/' . $video->thumbnail_path) }}" class="card-img-top" alt="{{ $video->title_th }}">
                                @else
                                <div style="height:150px;background:#f8f9fa;display:flex;align-items:center;justify-content:center">
                                    <i class="fas fa-video" style="font-size:2rem;color:#6c757d"></i>
                                </div>
                                @endif
                                <div class="card-body">
                                    <h4 class="card-title">{{ $video->title_th }}</h4>
                                    <a href="{{ $video->url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-external-link-alt me-1"></i> ดูวิดีโอ
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>