@include('clients.block.header_2')
@include('clients.block.banner_2')

<section class="contact-info-area pt-100 rel z-1">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-4">
                <div class="contact-info-content mb-30 rmb-55" data-aos="fade-up" data-aos-duration="1500"
                    data-aos-offset="50">
                    <div class="section-title mb-30">
                        <h2>Liên hệ Vivutravel</h2>
                    </div>
                    <p>Bạn cần tư vấn lịch trình, ngày khởi hành hay chi phí cho cả đoàn?
                        Nếu đã đặt tour, bạn có thể xem mã đơn và trạng thái xác nhận trong mục Tour đã đặt.</p>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-6">
                        <div class="contact-info-item">
                            <div class="icon"><i class="fas fa-map-marked-alt" aria-hidden="true"></i></div>
                            <div class="content">
                                <h5>Thông tin chuyến đi</h5>
                                <a href="{{ route('Tour') }}">Xem lịch trình và giá tour</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="contact-info-item">
                            <div class="icon"><i class="fas fa-ticket-alt" aria-hidden="true"></i></div>
                            <div class="content">
                                <h5>Đơn đặt tour</h5>
                                <a href="{{ route('booking.index') }}">Tra cứu đơn của bạn</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="contact-info-item">
                            <div class="icon"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></div>
                            <div class="content">
                                <h5>Địa điểm</h5>
                                <span>Hà Nội, Việt Nam</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="contact-info-item">
                            <div class="icon"><i class="far fa-clock" aria-hidden="true"></i></div>
                            <div class="content">
                                <h5>Giờ hỗ trợ</h5>
                                <span>Thứ 2 – Thứ 6, 08:00 – 17:00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact-form-area py-70 rel z-1">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="comment-form bgc-lighter z-1 rel mb-30 rmb-55">
                    <div class="section-title">
                        <h2>Gửi yêu cầu tư vấn</h2>
                    </div>
                    <p id="contact-form-status">Vivutravel hiện chưa tiếp nhận yêu cầu qua biểu mẫu này.</p>
                    <fieldset disabled aria-label="Thông tin liên hệ" aria-describedby="contact-form-status">
                        <div class="row mt-35">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Họ và tên</label>
                                    <input type="text" id="name" name="name" class="form-control"
                                        placeholder="Tên người liên hệ" autocomplete="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone_number">Điện thoại (tùy chọn)</label>
                                    <input type="tel" id="phone_number" name="phone_number" class="form-control"
                                        placeholder="Số điện thoại liên hệ" autocomplete="tel">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        placeholder="Email để nhận phản hồi" autocomplete="email" required>
                                </div>
                                <div class="form-group">
                                    <label for="message">Nội dung cần tư vấn</label>
                                    <textarea id="message" name="message" class="form-control" rows="5" required
                                        placeholder="Tên tour, ngày dự kiến hoặc mã đơn bạn cần hỗ trợ"></textarea>
                                </div>
                                <button type="button" class="theme-btn style-two" disabled>Gửi yêu cầu</button>
                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="contact-images-part" data-aos="fade-right" data-aos-duration="1500"
                    data-aos-offset="50">
                    <div class="row">
                        <div class="col-12">
                            <img src="{{ asset('clients/assets/images/contact/contact1.jpg') }}" alt="">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('clients/assets/images/contact/contact2.jpg') }}" alt="">
                        </div>
                        <div class="col-6">
                            <img src="{{ asset('clients/assets/images/contact/contact3.jpg') }}" alt="">
                        </div>
                    </div>
                    <div class="circle-logo">
                        <img src="{{ asset('clients/assets/images/contact/icon.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Contact Form Area end -->


<!-- Contact Map Start -->
{{-- <div class="contact-map">
    <iframe
        src="https://www.google.com/maps?q=Vietnam&z=5&output=embed"
        style="border:0; width: 100%;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
</div> --}}
<!-- Contact Map End -->
@include('clients.block.footer')
