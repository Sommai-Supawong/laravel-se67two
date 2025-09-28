@extends('layouts.app')

@section('content')
<div class="admin-header">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="margin: 0; font-size: 24px; color: #1e293b;">จัดการสไลเดอร์</h2>
        <a href="{{ route('admin.sliders.create') }}" class="btn" style="display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3a.5.5 0 0 1 .5-.5z"/>
            </svg>
            เพิ่มสไลเดอร์ใหม่
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert success" style="display: flex; align-items: flex-start; gap: 12px; padding: 16px; margin-bottom: 24px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
            <path d="M8 16A8 8 0 1 1 8 0a8 8 0 0 1 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
        </svg>
        <div>{{ session('success') }}</div>
    </div>
@endif

<div class="admin-content">
    <div class="responsive-table">
        <table>
            <thead>
                <tr>
                    <th>รูปภาพ</th>
                    <th>หัวเรื่อง</th>
                    <th>URL</th>
                    <th>ลำดับ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sliders as $slider)
                <tr>
                    <td>
                        @if($slider->image_path)
                        <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}" style="width: 80px; height: 60px; object-fit: cover;">
                        @else
                        <span>-</span>
                        @endif
                    </td>
                    <td>{{ $slider->title }}</td>
                    <td>
                        @if($slider->url)
                        <a href="{{ $slider->url }}" target="_blank">{{ Str::limit($slider->url, 30) }}</a>
                        @else
                        <span>-</span>
                        @endif
                    </td>
                    <td>{{ $slider->order }}</td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('admin.sliders.edit', $slider) }}" class="btn edit btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                                </svg>
                                แก้ไข
                            </a>
                            
                            <form method="POST" action="{{ route('admin.sliders.destroy', $slider) }}" class="inline" 
                                  onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบสไลเดอร์นี้?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete btn-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                        <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                    </svg>
                                    ลบ
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">
                        ไม่พบข้อมูลสไลเดอร์
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection