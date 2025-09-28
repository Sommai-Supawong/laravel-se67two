<footer style="background-color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}; color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h3 class="footer-title" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}">หลักสูตรวิศวกรรมซอฟต์แวร์</h3>
                @if($footer && $footer->program_description_th)
                    <p style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}">{{ $footer->program_description_th }}</p>
                @else
                    <p style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}">ผลิตบัณฑิตที่มีคุณภาพด้านวิศวกรรมซอฟต์แวร์ 
                       เพื่อตอบสนองความต้องการของอุตสาหกรรมเทคโนโลยีสารสนเทศ</p>
                @endif
                
                @if($footer && $footer->social_links)
                    <div class="mt-4">
                        @foreach(json_decode($footer->social_links, true) as $link)
                            @if(!empty($link['name']) && !empty($link['url']))
                                <a href="{{ $link['url'] }}" class="social-icon" target="_blank" style="background-color: rgba(255, 255, 255, 0.1); color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}">
                                    <i class="{{ $link['icon'] ?? 'fab fa-facebook-f' }}"></i>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="mt-4">
                        <a href="#" class="social-icon" style="background-color: rgba(255, 255, 255, 0.1); color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon" style="background-color: rgba(255, 255, 255, 0.1); color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon" style="background-color: rgba(255, 255, 255, 0.1); color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-icon" style="background-color: rgba(255, 255, 255, 0.1); color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fab fa-instagram"></i></a>
                    </div>
                @endif
            </div>
            
            <div class="col-lg-2 col-md-4">
                <h3 class="footer-title" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}">ลิงก์ด่วน</h3>
                @if($footer && $footer->quick_links)
                    @foreach(json_decode($footer->quick_links, true) as $link)
                        @if(!empty($link['name_th']) && !empty($link['url']))
                            <a href="{{ $link['url'] }}" class="footer-link" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#adb5bd' }}">{{ $link['name_th'] }}</a>
                        @endif
                    @endforeach
                @else
                    <a href="#" class="footer-link" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#adb5bd' }}">หน้าแรก</a>
                    <a href="#" class="footer-link" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#adb5bd' }}">ข่าวสาร</a>
                    <a href="#" class="footer-link" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#adb5bd' }}">กิจกรรม</a>
                    <a href="#" class="footer-link" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#adb5bd' }}">ติดต่อเรา</a>
                @endif
            </div>
            
            <div class="col-lg-3 col-md-4">
                <h3 class="footer-title" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}">ติดต่อ</h3>
                @if($footer && $footer->contact_address_th)
                    <p class="mb-2" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fas fa-map-marker-alt me-2"></i> {{ $footer->contact_address_th }}</p>
                @else
                    <p class="mb-2" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fas fa-map-marker-alt me-2"></i> ที่อยู่: มหาวิทยาลัยราชภัฏนครปฐม</p>
                @endif
                
                @if($footer && $footer->contact_phone)
                    <p class="mb-2" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fas fa-phone me-2"></i> โทรศัพท์: {{ $footer->contact_phone }}</p>
                @else
                    <p class="mb-2" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fas fa-phone me-2"></i> โทรศัพท์: 034-123456</p>
                @endif
                
                @if($footer && $footer->contact_email)
                    <p class="mb-2" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fas fa-envelope me-2"></i> อีเมล: {{ $footer->contact_email }}</p>
                @else
                    <p class="mb-2" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}"><i class="fas fa-envelope me-2"></i> อีเมล: info@software.eng</p>
                @endif
            </div>
            
            <div class="col-lg-3 col-md-4">
                <h3 class="footer-title" style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#ffffff' }}">สถิติหลักสูตร</h3>
                <div class="row g-3">
                    @if($footer && $footer->statistics)
                        @foreach(json_decode($footer->statistics, true) as $stat)
                            @if(!empty($stat['label_th']) && !empty($stat['value']))
                                <div class="col-6">
                                    <div class="counter-box" style="background: white; color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">
                                        <div class="counter-number" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">{{ $stat['value'] }}</div>
                                        <div class="counter-label" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">{{ $stat['label_th'] }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @else
                        <div class="col-6">
                            <div class="counter-box" style="background: white; color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">
                                <div class="counter-number" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">95%</div>
                                <div class="counter-label" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">就业率</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="counter-box" style="background: white; color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">
                                <div class="counter-number" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">20+</div>
                                <div class="counter-label" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">อาจารย์</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="counter-box" style="background: white; color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">
                                <div class="counter-number" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">500+</div>
                                <div class="counter-label" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">นักศึกษา</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="counter-box" style="background: white; color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">
                                <div class="counter-number" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">10+</div>
                                <div class="counter-label" style="color: {{ $footer && $footer->background_color ? $footer->background_color : '#2c3e50' }}">ห้องปฏิบัติการ</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="copyright text-center" style="border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 20px; margin-top: 40px; color: {{ $footer && $footer->text_color ? $footer->text_color : '#adb5bd' }}">
            @if($footer && $footer->copyright_th)
                <p style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#adb5bd' }}">{!! $footer->copyright_th !!}</p>
            @else
                <p style="color: {{ $footer && $footer->text_color ? $footer->text_color : '#adb5bd' }}">&copy; 2025 หลักสูตรวิศวกรรมซอฟต์แวร์ มหาวิทยาลัยราชภัฏนครปฐม. สงวนลิขสิทธิ์.</p>
            @endif
        </div>
    </div>
</footer>