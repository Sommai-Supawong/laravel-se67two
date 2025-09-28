@extends('layouts.app')

@section('content')
<div class="container">
    <div class="admin-header">
        <h2>จัดการข้อมูล Footer</h2>
    </div>
    
    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert success" style="background: var(--error-bg); color: var(--error-text);">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-content">
        <div class="card">
            <div class="card-header">
                <h3>ข้อมูล Footer</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.footer.update') }}" method="POST">
                    @csrf
                    @method('POST')

                    <div class="form-row">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="program_description_th">คำอธิบายหลักสูตร (ภาษาไทย)</label>
                                <textarea name="program_description_th" id="program_description_th" class="form-control" rows="3">{{ old('program_description_th', $footer->program_description_th) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="program_description_en">คำอธิบายหลักสูตร (ภาษาอังกฤษ)</label>
                                <textarea name="program_description_en" id="program_description_en" class="form-control" rows="3">{{ old('program_description_en', $footer->program_description_en) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="contact_address_th">ที่อยู่ติดต่อ (ภาษาไทย)</label>
                                <input type="text" name="contact_address_th" id="contact_address_th" class="form-control" value="{{ old('contact_address_th', $footer->contact_address_th) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="contact_address_en">ที่อยู่ติดต่อ (ภาษาอังกฤษ)</label>
                                <input type="text" name="contact_address_en" id="contact_address_en" class="form-control" value="{{ old('contact_address_en', $footer->contact_address_en) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="contact_phone">เบอร์โทรศัพท์</label>
                                <input type="text" name="contact_phone" id="contact_phone" class="form-control" value="{{ old('contact_phone', $footer->contact_phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="contact_email">อีเมลติดต่อ</label>
                                <input type="email" name="contact_email" id="contact_email" class="form-control" value="{{ old('contact_email', $footer->contact_email) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="background_color">สีพื้นหลัง Footer</label>
                                <input type="color" name="background_color" id="background_color" class="form-control" value="{{ old('background_color', $footer->background_color) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="text_color">สีข้อความ</label>
                                <input type="color" name="text_color" id="text_color" class="form-control" value="{{ old('text_color', $footer->text_color) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <label>ลิงก์โซเชียลมีเดีย</label>
                        <div id="social-links-container">
                            @if($footer->social_links)
                                @foreach(json_decode($footer->social_links, true) as $index => $link)
                                    <div class="row mb-2 social-link-row">
                                        <div class="col-md-4">
                                            <input type="text" name="social_links[{{ $index }}][name]" class="form-control" placeholder="ชื่อโซเชียลมีเดีย" value="{{ $link['name'] ?? '' }}">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="social_links[{{ $index }}][url]" class="form-control" placeholder="URL ลิงก์" value="{{ $link['url'] ?? '' }}">
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" name="social_links[{{ $index }}][icon]" class="form-control" placeholder="Icon class" value="{{ $link['icon'] ?? '' }}">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn.delete">ลบ</button>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row mb-2 social-link-row">
                                    <div class="col-md-4">
                                        <input type="text" name="social_links[0][name]" class="form-control" placeholder="ชื่อโซเชียลมีเดีย">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="social_links[0][url]" class="form-control" placeholder="URL ลิงก์">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="text" name="social_links[0][icon]" class="form-control" placeholder="Icon class">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn.delete">ลบ</button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn secondary" id="add-social-link">เพิ่มลิงก์โซเชียล</button>
                    </div>

                    <div class="form-row">
                        <label>ลิงก์ด่วน</label>
                        <div id="quick-links-container">
                            @if($footer->quick_links)
                                @foreach(json_decode($footer->quick_links, true) as $index => $link)
                                    <div class="row mb-2 quick-link-row">
                                        <div class="col-md-3">
                                            <input type="text" name="quick_links[{{ $index }}][name_th]" class="form-control" placeholder="ชื่อลิงก์ (ไทย)" value="{{ $link['name_th'] ?? '' }}">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" name="quick_links[{{ $index }}][name_en]" class="form-control" placeholder="ชื่อลิงก์ (อังกฤษ)" value="{{ $link['name_en'] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="quick_links[{{ $index }}][url]" class="form-control" placeholder="URL ลิงก์" value="{{ $link['url'] ?? '' }}">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn.delete">ลบ</button>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row mb-2 quick-link-row">
                                    <div class="col-md-3">
                                        <input type="text" name="quick_links[0][name_th]" class="form-control" placeholder="ชื่อลิงก์ (ไทย)">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="quick_links[0][name_en]" class="form-control" placeholder="ชื่อลิงก์ (อังกฤษ)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="quick_links[0][url]" class="form-control" placeholder="URL ลิงก์">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn.delete">ลบ</button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn secondary" id="add-quick-link">เพิ่มลิงก์ด่วน</button>
                    </div>

                    <div class="form-row">
                        <label>สถิติ</label>
                        <div id="statistics-container">
                            @if($footer->statistics)
                                @foreach(json_decode($footer->statistics, true) as $index => $stat)
                                    <div class="row mb-2 statistic-row">
                                        <div class="col-md-4">
                                            <input type="text" name="statistics[{{ $index }}][label_th]" class="form-control" placeholder="ชื่อสถิติ (ไทย)" value="{{ $stat['label_th'] ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="statistics[{{ $index }}][label_en]" class="form-control" placeholder="ชื่อสถิติ (อังกฤษ)" value="{{ $stat['label_en'] ?? '' }}">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" name="statistics[{{ $index }}][value]" class="form-control" placeholder="ค่าสถิติ" value="{{ $stat['value'] ?? '' }}">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn.delete">ลบ</button>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="row mb-2 statistic-row">
                                    <div class="col-md-4">
                                        <input type="text" name="statistics[0][label_th]" class="form-control" placeholder="ชื่อสถิติ (ไทย)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="statistics[0][label_en]" class="form-control" placeholder="ชื่อสถิติ (อังกฤษ)">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="statistics[0][value]" class="form-control" placeholder="ค่าสถิติ">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn.delete">ลบ</button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn secondary" id="add-statistic">เพิ่มสถิติ</button>
                    </div>

                    <div class="form-row">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="copyright_th">ข้อความลิขสิทธิ์ (ภาษาไทย)</label>
                                <textarea name="copyright_th" id="copyright_th" class="form-control" rows="2">{{ old('copyright_th', $footer->copyright_th) }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="copyright_en">ข้อความลิขสิทธิ์ (ภาษาอังกฤษ)</label>
                                <textarea name="copyright_en" id="copyright_en" class="form-control" rows="2">{{ old('copyright_en', $footer->copyright_en) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn">บันทึกข้อมูล Footer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Social links management
    document.getElementById('add-social-link').addEventListener('click', function() {
        const container = document.getElementById('social-links-container');
        const index = container.children.length;
        const newRow = document.createElement('div');
        newRow.className = 'row mb-2 social-link-row';
        newRow.innerHTML = `
            <div class="col-md-4">
                <input type="text" name="social_links[${index}][name]" class="form-control" placeholder="ชื่อโซเชียลมีเดีย">
            </div>
            <div class="col-md-5">
                <input type="text" name="social_links[${index}][url]" class="form-control" placeholder="URL ลิงก์">
            </div>
            <div class="col-md-2">
                <input type="text" name="social_links[${index}][icon]" class="form-control" placeholder="Icon class">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn.delete">ลบ</button>
            </div>
        `;
        container.appendChild(newRow);
        
        // Add event to the remove button
        newRow.querySelector('.btn.delete').addEventListener('click', function() {
            newRow.remove();
        });
    });

    // Add event listeners to existing remove buttons
    document.querySelectorAll('.btn.delete').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.social-link-row').remove();
        });
    });

    // Quick links management
    document.getElementById('add-quick-link').addEventListener('click', function() {
        const container = document.getElementById('quick-links-container');
        const index = container.children.length;
        const newRow = document.createElement('div');
        newRow.className = 'row mb-2 quick-link-row';
        newRow.innerHTML = `
            <div class="col-md-3">
                <input type="text" name="quick_links[${index}][name_th]" class="form-control" placeholder="ชื่อลิงก์ (ไทย)">
            </div>
            <div class="col-md-3">
                <input type="text" name="quick_links[${index}][name_en]" class="form-control" placeholder="ชื่อลิงก์ (อังกฤษ)">
            </div>
            <div class="col-md-4">
                <input type="text" name="quick_links[${index}][url]" class="form-control" placeholder="URL ลิงก์">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn.delete">ลบ</button>
            </div>
        `;
        container.appendChild(newRow);
        
        // Add event to the remove button
        newRow.querySelector('.btn.delete').addEventListener('click', function() {
            newRow.remove();
        });
    });

    // Add event listeners to existing remove buttons
    document.querySelectorAll('.btn.delete').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.quick-link-row').remove();
        });
    });

    // Statistics management
    document.getElementById('add-statistic').addEventListener('click', function() {
        const container = document.getElementById('statistics-container');
        const index = container.children.length;
        const newRow = document.createElement('div');
        newRow.className = 'row mb-2 statistic-row';
        newRow.innerHTML = `
            <div class="col-md-4">
                <input type="text" name="statistics[${index}][label_th]" class="form-control" placeholder="ชื่อสถิติ (ไทย)">
            </div>
            <div class="col-md-4">
                <input type="text" name="statistics[${index}][label_en]" class="form-control" placeholder="ชื่อสถิติ (อังกฤษ)">
            </div>
            <div class="col-md-3">
                <input type="text" name="statistics[${index}][value]" class="form-control" placeholder="ค่าสถิติ">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn.delete">ลบ</button>
            </div>
        `;
        container.appendChild(newRow);
        
        // Add event to the remove button
        newRow.querySelector('.btn.delete').addEventListener('click', function() {
            newRow.remove();
        });
    });

    // Add event listeners to existing remove buttons
    document.querySelectorAll('.btn.delete').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.statistic-row').remove();
        });
    });
});
</script>
@endsection