@extends('layouts.app')

@section('content')
<div class="admin-header">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; font-size: 24px; color: #1e293b;">เพิ่มสไลเดอร์ใหม่</h2>
        <a href="{{ route('admin.sliders.index') }}" class="btn secondary" style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
            </svg>
            กลับหน้าจัดการ
        </a>
    </div>
</div>

@if($errors->any())
    <div style="padding: 16px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 8px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
        </svg>
        <div>
            <strong style="display: block; margin-bottom: 8px;">มีข้อผิดพลาดในการบันทึกข้อมูล:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $err)
                    <li style="margin-bottom: 4px;">{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="admin-content">
    <form method="POST" action="{{ route('admin.sliders.store') }}" enctype="multipart/form-data" style="max-width: 800px;">
        @csrf
        
        <div class="form-row">
            <label for="title" style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 4a.5.5 0 0 1 .5.5V6H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V7H6a.5.5 0 0 1 0-1h1.5V4.5A.5.5 0 0 1 8 4z"/>
                    <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2z"/>
                    <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1H1z"/>
                </svg>
                หัวเรื่องสไลเดอร์
            </label>
            <input id="title" name="title" value="{{ old('title') }}" required placeholder="หัวเรื่องของสไลเดอร์" style="padding: 12px 16px;">
        </div>
        
        <div class="form-row">
            <label for="image" style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                    <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/>
                </svg>
                อัปโหลดรูปภาพสไลเดอร์
            </label>
            <input type="file" id="image" name="image" accept="image/*" style="padding: 12px 16px;">
            <div style="font-size: 14px; color: #64748b; margin-top: 8px;">ระบบรองรับไฟล์ JPG, PNG, GIF ขนาดไม่เกิน 2MB (ไม่บังคับหากใช้ URL รูปภาพ)</div>
        </div>
        
        <div class="form-row">
            <label for="image_url" style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H2z"/>
                    <path d="M5.854 4.854a.5.5 0 1 0-.708-.708l-3.5 3.5a.5.5 0 0 0 0 .708l3.5 3.5a.5.5 0 0 0 .708-.708L2.707 8l3.147-3.146zm4.292 0a.5.5 0 0 0 .708-.708l3.5 3.5a.5.5 0 0 0 0 .708l-3.5 3.5a.5.5 0 0 0-.708-.708L13.293 8l-3.147-3.146z"/>
                </svg>
                หรือ URL รูปภาพ
            </label>
            <input id="image_url" name="image_url" type="url" value="{{ old('image_url') }}" placeholder="https://example.com/image.jpg" style="padding: 12px 16px;">
            <div style="font-size: 14px; color: #64748b; margin-top: 8px;">กรุณากรอก URL หากต้องการใช้รูปภาพจากภายนอก</div>
        </div>
        
        <div class="form-row">
            <label for="url" style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H2z"/>
                    <path d="M5.854 4.854a.5.5 0 1 0-.708-.708l-3.5 3.5a.5.5 0 0 0 0 .708l3.5 3.5a.5.5 0 0 0 .708-.708L2.707 8l3.147-3.146zm4.292 0a.5.5 0 0 0 .708-.708l3.5 3.5a.5.5 0 0 0 0 .708l-3.5 3.5a.5.5 0 0 0-.708-.708L13.293 8l-3.147-3.146z"/>
                </svg>
                URL ลิงก์ (ไม่บังคับ)
            </label>
            <input id="url" name="url" type="url" value="{{ old('url') }}" placeholder="https://example.com" style="padding: 12px 16px;">
        </div>
        
        <div class="form-row">
            <label for="order" style="display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                </svg>
                ลำดับการแสดง
            </label>
            <input id="order" name="order" type="number" min="0" value="{{ old('order', 0) }}" style="padding: 12px 16px;">
        </div>
        
        <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 16px;">
            <a href="{{ route('admin.sliders.index') }}" class="btn secondary" style="padding: 12px 24px; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm3.5 7.5a.5.5 0 0 1 0 1H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5z"/>
                </svg>
                ยกเลิก
            </a>
            <button class="btn" type="submit" style="padding: 12px 24px; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 3.218l-3.178 4.995L15.314.037a.5.5 0 0 0-.54-.11L6.636 3.218Z"/>
                </svg>
                บันทึกข้อมูล
            </button>
        </div>
    </form>
</div>
@endsection