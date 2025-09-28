@extends('layouts.app')

@section('content')
    <h2>แก้ไขผลงานนักศึกษา</h2>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>เกิดข้อผิดพลาด!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.student_works.update', $studentWork) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title_th" class="form-label">ชื่อผลงาน (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title_th" name="title_th" 
                                   value="{{ old('title_th', $studentWork->title_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title_en" class="form-label">ชื่อผลงาน (อังกฤษ)</label>
                            <input type="text" class="form-control" id="title_en" name="title_en" 
                                   value="{{ old('title_en', $studentWork->title_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description_th" class="form-label">คำอธิบาย (ไทย)</label>
                            <textarea class="form-control" id="description_th" name="description_th" rows="3">{{ old('description_th', $studentWork->description_th) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description_en" class="form-label">คำอธิบาย (อังกฤษ)</label>
                            <textarea class="form-control" id="description_en" name="description_en" rows="3">{{ old('description_en', $studentWork->description_en) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="student_names" class="form-label">ชื่อนักศึกษา <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="student_names" name="student_names" 
                                   value="{{ old('student_names', $studentWork->student_names) }}" required placeholder="คั่นด้วยเครื่องหมายจุลภาค (,) ถ้ามีหลายคน">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="presented_at" class="form-label">นำเสนอที่</label>
                            <input type="text" class="form-control" id="presented_at" name="presented_at" 
                                   value="{{ old('presented_at', $studentWork->presented_at) }}" placeholder="งานประชุมวิชาการ ฯลฯ">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="year" class="form-label">ปี <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="year" name="year" 
                                   value="{{ old('year', $studentWork->year) }}" min="1900" max="{{ date('Y') + 5 }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="link" class="form-label">ลิงก์</label>
                            <input type="url" class="form-control" id="link" name="link" 
                                   value="{{ old('link', $studentWork->link) }}" placeholder="https://example.com">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="image" class="form-label">รูปภาพ</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">รองรับไฟล์ภาพ JPG, PNG, GIF ขนาดไม่เกิน 2MB</div>
                            
                            @if($studentWork->image_path)
                                <div class="mt-2">
                                    <label class="form-label">รูปภาพปัจจุบัน:</label>
                                    <br>
                                    <img src="{{ asset('storage/' . $studentWork->image_path) }}" 
                                         alt="{{ $studentWork->title_th }}" 
                                         class="img-thumbnail" 
                                         style="max-width: 200px; height: auto;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="order" class="form-label">ลำดับ</label>
                            <input type="number" class="form-control" id="order" name="order" 
                                   value="{{ old('order', $studentWork->order) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="is_active" class="form-label">สถานะ</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" {{ old('is_active', $studentWork->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    เปิดใช้งาน
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.student_works.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> กลับ
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> บันทึก
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection