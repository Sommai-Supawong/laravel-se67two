@extends('layouts.app')

@section('content')
    <h2>แก้ไขข้อมูลกิจกรรม</h2>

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
            <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title_th" class="form-label">ชื่อกิจกรรม (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="title_th" name="title_th" 
                                   value="{{ old('title_th', $activity->title_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title_en" class="form-label">ชื่อกิจกรรม (อังกฤษ)</label>
                            <input type="text" class="form-control" id="title_en" name="title_en" 
                                   value="{{ old('title_en', $activity->title_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description_th" class="form-label">คำอธิบาย (ไทย)</label>
                            <textarea class="form-control" id="description_th" name="description_th" rows="3">{{ old('description_th', $activity->description_th) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description_en" class="form-label">คำอธิบาย (อังกฤษ)</label>
                            <textarea class="form-control" id="description_en" name="description_en" rows="3">{{ old('description_en', $activity->description_en) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="activity_date" class="form-label">วันที่จัดกิจกรรม <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="activity_date" name="activity_date" 
                                   value="{{ old('activity_date', $activity->activity_date->format('Y-m-d')) }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="image" class="form-label">รูปภาพ</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">รองรับไฟล์ภาพ JPG, PNG, GIF ขนาดไม่เกิน 2MB</div>
                            
                            @if($activity->image_path)
                                <div class="mt-2">
                                    <label class="form-label">รูปภาพปัจจุบัน:</label>
                                    <br>
                                    <img src="{{ asset('storage/' . $activity->image_path) }}" 
                                         alt="{{ $activity->title_th }}" 
                                         class="img-thumbnail" 
                                         style="max-width: 200px; height: auto;">
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="cover_image" class="form-label">ภาพปก</label>
                            <input type="file" class="form-control" id="cover_image" name="cover_image" accept="image/*">
                            <div class="form-text">รองรับไฟล์ภาพ JPG, PNG, GIF ขนาดไม่เกิน 2MB</div>
                            
                            @if($activity->cover_image_path)
                                <div class="mt-2">
                                    <label class="form-label">ภาพปกปัจจุบัน:</label>
                                    <br>
                                    <img src="{{ asset('storage/' . $activity->cover_image_path) }}" 
                                         alt="{{ $activity->title_th }}" 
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
                                   value="{{ old('order', $activity->order) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="is_active" class="form-label">สถานะ</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" {{ old('is_active', $activity->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    เปิดใช้งาน
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-secondary">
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