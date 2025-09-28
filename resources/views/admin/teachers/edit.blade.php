@extends('layouts.app')

@section('content')
    <h2>แก้ไขข้อมูลอาจารย์</h2>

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
            <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name_th" class="form-label">ชื่อ-นามสกุล (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name_th" name="name_th" 
                                   value="{{ old('name_th', $teacher->name_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name_en" class="form-label">ชื่อ-นามสกุล (อังกฤษ)</label>
                            <input type="text" class="form-control" id="name_en" name="name_en" 
                                   value="{{ old('name_en', $teacher->name_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="position_th" class="form-label">ตำแหน่ง (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="position_th" name="position_th" 
                                   value="{{ old('position_th', $teacher->position_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="position_en" class="form-label">ตำแหน่ง (อังกฤษ)</label>
                            <input type="text" class="form-control" id="position_en" name="position_en" 
                                   value="{{ old('position_en', $teacher->position_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="bio_th" class="form-label">ข้อมูลส่วนตัว (ไทย)</label>
                            <textarea class="form-control" id="bio_th" name="bio_th" rows="3">{{ old('bio_th', $teacher->bio_th) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="bio_en" class="form-label">ข้อมูลส่วนตัว (อังกฤษ)</label>
                            <textarea class="form-control" id="bio_en" name="bio_en" rows="3">{{ old('bio_en', $teacher->bio_en) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="image" class="form-label">อัปโหลดรูปภาพใหม่</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">รองรับไฟล์ภาพ JPG, PNG, GIF ขนาดไม่เกิน 2MB</div>
                            
                            @if($teacher->image_path)
                                <div class="mt-2">
                                    <label class="form-label">รูปภาพปัจจุบัน:</label>
                                    <br>
                                    @if($teacher->image_type === 'local')
                                        <img src="{{ asset('storage/' . $teacher->image_path) }}" 
                                             alt="{{ $teacher->name_th }}" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px; height: auto;">
                                        <p class="small text-muted mt-1">รูปภาพจากไฟล์ในระบบ</p>
                                    @else
                                        <img src="{{ $teacher->image_path }}" 
                                             alt="{{ $teacher->name_th }}" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px; height: auto;">
                                        <p class="small text-muted mt-1">รูปภาพจาก URL: {{ $teacher->image_path }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="image_url" class="form-label">หรือ URL รูปภาพใหม่ (ถ้าต้องการเปลี่ยน)</label>
                            <input type="url" class="form-control" id="image_url" name="image_url" 
                                   value="{{ old('image_url', $teacher->image_type === 'url' ? $teacher->image_path : '') }}" 
                                   placeholder="https://example.com/image.jpg">
                            <div class="form-text">กรุณากรอก URL หากต้องการใช้รูปภาพจากภายนอก (ถ้ากรอกจะแทนที่รูปเดิม)</div>
                        </div>
                    </div>
                </div>

                @if($teacher->image_path)
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1">
                                <label class="form-check-label" for="remove_image">
                                    ลบรูปภาพปัจจุบัน
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="order" class="form-label">ลำดับ</label>
                            <input type="number" class="form-control" id="order" name="order" 
                                   value="{{ old('order', $teacher->order) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="is_active" class="form-label">สถานะ</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" {{ old('is_active', $teacher->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    เปิดใช้งาน
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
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