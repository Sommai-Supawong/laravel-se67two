@extends('layouts.app')

@section('content')
    <h2>แก้ไขข้อมูลวิดีโอ</h2>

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
            <form action="{{ route('admin.videos.update', $video) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title_th" class="form-label">ชื่อวิดีโอ (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title_th" name="title_th" 
                                   value="{{ old('title_th', $video->title_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title_en" class="form-label">ชื่อวิดีโอ (อังกฤษ)</label>
                            <input type="text" class="form-control" id="title_en" name="title_en" 
                                   value="{{ old('title_en', $video->title_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="url" class="form-label">ลิงก์วิดีโอ (YouTube) <span class="text-danger">*</span></label>
                            <input type="url" class="form-control" id="url" name="url" 
                                   value="{{ old('url', $video->url) }}" required placeholder="https://www.youtube.com/watch?v=...">
                            <div class="form-text">รองรับลิงก์ YouTube เท่านั้น</div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description_th" class="form-label">คำอธิบาย (ไทย)</label>
                            <textarea class="form-control" id="description_th" name="description_th" rows="3">{{ old('description_th', $video->description_th) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description_en" class="form-label">คำอธิบาย (อังกฤษ)</label>
                            <textarea class="form-control" id="description_en" name="description_en" rows="3">{{ old('description_en', $video->description_en) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="thumbnail" class="form-label">ภาพขนาดย่อ</label>
                            <input type="file" class="form-control" id="thumbnail" name="thumbnail" accept="image/*">
                            <div class="form-text">รองรับไฟล์ภาพ JPG, PNG, GIF ขนาดไม่เกิน 2MB</div>
                            
                            @if($video->thumbnail_path)
                                <div class="mt-2">
                                    <label class="form-label">ภาพขนาดย่อปัจจุบัน:</label>
                                    <br>
                                    <img src="{{ asset('storage/' . $video->thumbnail_path) }}" 
                                         alt="{{ $video->title_th }}" 
                                         class="img-thumbnail" 
                                         style="max-width: 200px; height: auto;">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="order" class="form-label">ลำดับ</label>
                            <input type="number" class="form-control" id="order" name="order" 
                                   value="{{ old('order', $video->order) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="is_featured" class="form-label">วิดีโอแนะนำหลัก</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" 
                                       value="1" {{ old('is_featured', $video->is_featured) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    ตั้งเป็นวิดีโอแนะนำหลัก
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="is_active" class="form-label">สถานะ</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" {{ old('is_active', $video->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    เปิดใช้งาน
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">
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