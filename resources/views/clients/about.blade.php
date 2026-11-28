@include('clients.block.header_2')
@include('clients.block.banner_2')

<!-- About Area start -->
<section class="about-area-two py-100 rel z-1">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xl-3">
                <span class="subtitle mb-35">Về chúng tôi</span>
            </div>
            <div class="col-xl-9">
                <div class="about-page-content">
                    <div class="row">
                        <div class="col-lg-8 pe-lg-5 me-lg-5">
                            <div class="section-title mb-25">
                                <h2>Khám phá Việt Nam cùng Vivutravel</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="experience-years rmb-20">
                                <span class="title bgc-secondary">Tour nội địa</span>
                                <span class="text">Việt Nam</span>
                                <span class="years" aria-hidden="true"><i class="flaticon-travel-1"></i></span>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <p>Vivutravel giúp bạn tìm tour trong nước theo điểm đến và ngày khởi hành. Trên mỗi trang tour, bạn có thể xem lịch trình từng ngày và giá cho người lớn, trẻ em trước khi quyết định đặt chỗ.</p>
                            <ul class="list-style-two mt-35">
                                <li>Tìm tour theo điểm đến</li>
                                <li>Xem lịch trình từng ngày</li>
                                <li>So sánh giá tour</li>
                                <li>Theo dõi đơn đã đặt</li>
                            </ul>
                            <a href="{{ route('Tour') }}" class="theme-btn style-three mt-30">
                                <span data-hover="Khám phá tour">Khám phá tour</span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Area end -->


<!-- Features Area start -->
<section class="about-features-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-4 col-md-6">
                <div class="about-feature-image">
                    <img src="{{asset('clients/assets/images/about/about-feature1.jpg')}}" alt="About">
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="about-feature-image">
                    <img src="{{asset('clients/assets/images/about/about-feature2.jpg')}}" alt="About">
                </div>
            </div>
            <div class="col-xl-4 col-md-8">
                <div class="about-feature-boxes">
                    <div class="feature-item style-three bgc-secondary">
                        <div class="icon-title">
                            <div class="icon"><i class="flaticon-award-symbol"></i></div>
                            <h5><a href="{{ route('Tour') }}">Chọn tour theo ngân sách</a></h5>
                        </div>
                        <div class="content">
                            <p>Lọc theo khoảng giá hoặc sắp xếp tour từ giá thấp đến cao để tìm chuyến đi phù hợp.</p>
                        </div>
                    </div>
                    <div class="feature-item style-three bgc-primary">
                        <div class="icon-title">
                            <div class="icon"><i class="flaticon-tourism"></i></div>
                            <h5><a href="{{ route('destination') }}">Điểm đến theo miền</a></h5>
                        </div>
                        <div class="content">
                            <p>Chọn miền Bắc, miền Trung hoặc miền Nam, rồi bấm vào địa điểm bạn muốn đến để xem các tour tại đó.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Features Area end -->


<!-- About Us Area start -->
<section class="about-us-area pt-70 pb-100 rel z-1">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-5 col-lg-6">
                <div class="about-us-content rmb-55">
                    <div class="section-title mb-25">
                        <h2>Chuyến đi nào phù hợp với bạn?</h2>
                    </div>
                    <p>Nếu đã chọn được nơi muốn đi, bạn có thể so sánh các tour cùng điểm đến theo ngày khởi hành, thời lượng và những chặng dừng trong lịch trình.</p>
                    <div class="row pt-25">
                        <div class="col-6">
                            <div class="counter-item">
                                <h5>Ngày khởi hành</h5>
                                <span class="counter-title">Chọn ngày phù hợp với lịch nghỉ.</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="counter-item">
                                <h5>Lịch trình</h5>
                                <span class="counter-title">Xem từng ngày sẽ ghé thăm đâu.</span>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('destination') }}" class="theme-btn mt-10 style-two">
                        <span data-hover="Khám phá các điểm đến">Khám phá các điểm đến</span>
                        <i class="fal fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-xl-7 col-lg-6">
                <div class="about-us-page">
                    <img src="{{asset('clients/assets/images/about/about-page.jpg')}}" alt="About">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- About Us Area end -->


<!-- Features Area start -->
<section class="about-feature-two bgc-black pt-100 pb-45 rel z-1">
    <div class="container">
        <div class="section-title text-center text-white mb-50">
            <h2>Đặt tour cùng Vivutravel</h2>
        </div>
        <div class="row">
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="feature-item style-two">
                    <div class="icon"><i class="flaticon-save-money"></i></div>
                    <div class="content">
                        <h5>Chọn tour</h5>
                        <p>Tìm theo điểm đến hoặc ngày khởi hành rồi mở tour để xem chi tiết.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="feature-item style-two">
                    <div class="icon"><i class="flaticon-travel-1"></i></div>
                    <div class="content">
                        <h5>Chọn số khách</h5>
                        <p>Nhập số người lớn và trẻ em để xem tổng tiền dự kiến của cả đoàn.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="feature-item style-two">
                    <div class="icon"><i class="flaticon-booking"></i></div>
                    <div class="content">
                        <h5>Gửi yêu cầu đặt tour</h5>
                        <p>Điền thông tin liên hệ, chọn cách thanh toán và kiểm tra đơn trước khi gửi.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="feature-item style-two">
                    <div class="icon"><i class="flaticon-guidepost"></i></div>
                    <div class="content">
                        <h5>Theo dõi đơn</h5>
                        <p>Mở mục “Tour đã đặt” để xem trạng thái đơn. Bạn có thể hủy khi đơn còn chờ xác nhận.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="shape">
        <img src="{{asset('clients/assets/images/video/shape1.png')}}" alt="shape">
    </div>
</section>
<!-- Features Area end -->


@include('clients.block.footer', ['disableAos' => true])
