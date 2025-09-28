@extends('layouts.app')

@section('content')
    <h2>แก้ไขข้อมูลห้องปฏิบัติการ</h2>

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
            <form action="{{ route('admin.labs.update', $lab) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name_th" class="form-label">ชื่อห้องปฏิบัติการ (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name_th" name="name_th" 
                                   value="{{ old('name_th', $lab->name_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name_en" class="form-label">ชื่อห้องปฏิบัติการ (อังกฤษ)</label>
                            <input type="text" class="form-control" id="name_en" name="name_en" 
                                   value="{{ old('name_en', $lab->name_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="building_th" class="form-label">อาคาร (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="building_th" name="building_th" 
                                   value="{{ old('building_th', $lab->building_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="building_en" class="form-label">อาคาร (อังกฤษ)</label>
                            <input type="text" class="form-control" id="building_en" name="building_en" 
                                   value="{{ old('building_en', $lab->building_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description_th" class="form-label">คำอธิบาย (ไทย)</label>
                            <textarea class="form-control" id="description_th" name="description_th" rows="3">{{ old('description_th', $lab->description_th) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description_en" class="form-label">คำอธิบาย (อังกฤษ)</label>
                            <textarea class="form-control" id="description_en" name="description_en" rows="3">{{ old('description_en', $lab->description_en) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="image" class="form-label">อัปโหลดรูปภาพใหม่</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">รองรับไฟล์ภาพ JPG, PNG, GIF ขนาดไม่เกิน 2MB</div>
                            
                            @if($lab->image_path)
                                <div class="mt-2">
                                    <label class="form-label">รูปภาพปัจจุบัน:</label>
                                    <br>
                                    @if($lab->image_type === 'local')
                                        <img src="{{ asset('storage/' . $lab->image_path) }}" 
                                             alt="{{ $lab->name_th }}" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px; height: auto;">
                                        <p class="small text-muted mt-1">รูปภาพจากไฟล์ในระบบ</p>
                                    @else
                                        <img src="{{ $lab->image_path }}" 
                                             alt="{{ $lab->name_th }}" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px; height: auto;">
                                        <p class="small text-muted mt-1">รูปภาพจาก URL: {{ $lab->image_path }}</p>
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
                                   value="{{ old('image_url', $lab->image_type === 'url' ? $lab->image_path : '') }}" 
                                   placeholder="https://example.com/image.jpg">
                            <div class="form-text">กรุณากรอก URL หากต้องการใช้รูปภาพจากภายนอก (ถ้ากรอกจะแทนที่รูปเดิม)</div>
                        </div>
                    </div>
                </div>

                @if($lab->image_path)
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
                                   value="{{ old('order', $lab->order) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="is_active" class="form-label">สถานะ</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" {{ old('is_active', $lab->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    เปิดใช้งาน
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.labs.index') }}" class="btn btn-secondary">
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