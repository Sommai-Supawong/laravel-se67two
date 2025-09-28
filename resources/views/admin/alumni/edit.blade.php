@extends('layouts.app')

@section('content')
    <h2>แก้ไขข้อมูลศิษย์เก่า</h2>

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
            <form action="{{ route('admin.alumni.update', $alumnus) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name_th" class="form-label">ชื่อ-นามสกุล (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name_th" name="name_th" 
                                   value="{{ old('name_th', $alumnus->name_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name_en" class="form-label">ชื่อ-นามสกุล (อังกฤษ)</label>
                            <input type="text" class="form-control" id="name_en" name="name_en" 
                                   value="{{ old('name_en', $alumnus->name_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="position_th" class="form-label">ตำแหน่ง (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="position_th" name="position_th" 
                                   value="{{ old('position_th', $alumnus->position_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="position_en" class="form-label">ตำแหน่ง (อังกฤษ)</label>
                            <input type="text" class="form-control" id="position_en" name="position_en" 
                                   value="{{ old('position_en', $alumnus->position_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="company_th" class="form-label">บริษัท (ไทย) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="company_th" name="company_th" 
                                   value="{{ old('company_th', $alumnus->company_th) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="company_en" class="form-label">บริษัท (อังกฤษ)</label>
                            <input type="text" class="form-control" id="company_en" name="company_en" 
                                   value="{{ old('company_en', $alumnus->company_en) }}">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="role_th" class="form-label">บทบาทในการร่วมกิจกรรม</label>
                            <textarea class="form-control" id="role_th" name="role_th" rows="3">{{ old('role_th', $alumnus->role_th) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="role_en" class="form-label">บทบาทในการร่วมกิจกรรม (อังกฤษ)</label>
                            <textarea class="form-control" id="role_en" name="role_en" rows="3">{{ old('role_en', $alumnus->role_en) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="image" class="form-label">รูปภาพ</label>
                            <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            <div class="form-text">รองรับไฟล์ภาพ JPG, PNG, GIF ขนาดไม่เกิน 2MB</div>
                            
                            @if($alumnus->image_path)
                                <div class="mt-2">
                                    <label class="form-label">รูปภาพปัจจุบัน:</label>
                                    <br>
                                    <img src="{{ asset('storage/' . $alumnus->image_path) }}" 
                                         alt="{{ $alumnus->name_th }}" 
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
                                   value="{{ old('order', $alumnus->order) }}" min="0">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="is_active" class="form-label">สถานะ</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                       value="1" {{ old('is_active', $alumnus->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    เปิดใช้งาน
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.alumni.index') }}" class="btn btn-secondary">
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