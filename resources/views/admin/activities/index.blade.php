@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>กิจกรรมเด่นของนักศึกษา</h2>
        <a class="btn btn-primary" href="{{ route('admin.activities.create') }}">เพิ่มกิจกรรม</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($activities->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ชื่อกิจกรรม</th>
                                <th>วันที่จัดกิจกรรม</th>
                                <th>ลำดับ</th>
                                <th>สถานะ</th>
                                <th>วันที่สร้าง</th>
                                <th>การกระทำ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activities as $activity)
                                <tr>
                                    <td>
                                        @if($activity->cover_image_path)
                                            <img src="{{ asset('storage/' . $activity->cover_image_path) }}" 
                                                 alt="{{ $activity->title_th }}" 
                                                 class="rounded me-2" 
                                                 style="width: 50px; height: 40px; object-fit: cover;">
                                        @elseif($activity->image_path)
                                            <img src="{{ asset('storage/' . $activity->image_path) }}" 
                                                 alt="{{ $activity->title_th }}" 
                                                 class="rounded me-2" 
                                                 style="width: 50px; height: 40px; object-fit: cover;">
                                        @else
                                            <i class="fas fa-calendar-alt fa-2x text-muted me-2"></i>
                                        @endif
                                        {{ $activity->title_th }}
                                    </td>
                                    <td>{{ $activity->activity_date->format('d/m/Y') }}</td>
                                    <td>{{ $activity->order }}</td>
                                    <td>
                                        @if($activity->is_active)
                                            <span class="badge bg-success">เปิดใช้งาน</span>
                                        @else
                                            <span class="badge bg-secondary">ปิดใช้งาน</span>
                                        @endif
                                    </td>
                                    <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.activities.edit', $activity) }}" class="btn edit btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                                                </svg>
                                                แก้ไข
                                            </a>
                                            <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" 
                                                  onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายการนี้?');">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">ยังไม่มีข้อมูลกิจกรรม</h4>
                    <p class="text-muted">คลิกที่ปุ่ม "เพิ่มกิจกรรม" เพื่อเพิ่มข้อมูลใหม่</p>
                </div>
            @endif
        </div>
    </div>
@endsection