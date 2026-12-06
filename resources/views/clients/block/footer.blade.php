<!-- footer area start -->
<footer class="main-footer bgs-cover overlay rel z-1 pb-25"
    style="background-image: url({{ asset('clients/assets/images/backgrounds/footer.jpg') }});">
    <div class="container">
        <div class="footer-top pt-100 pb-30">
            <div class="row justify-content-between">
                <div class="col-xl-5 col-lg-6" @unless($disableAos ?? false) data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50" @endunless>
                    <div class="footer-widget footer-text">
                        <div class="footer-logo mb-25">
                            {{-- <a href="index.html"><img src="{{ asset('clients/assets/images/logos/logo.png') }}"
                                    alt="Logo"></a> --}}
                        </div>
                        <p>Chúng tôi biên soạn các hành trình riêng biệt phù hợp với sở thích của bạn, đảm bảo mọi
                            chuyến đi đều
                            liền mạch và làm phong phú thêm những viên ngọc ẩn giấu.</p>
                        <div class="social-style-one mt-15" aria-hidden="true">
                            <span><i class="fab fa-facebook-f"></i></span>
                            <span><i class="fab fa-youtube"></i></span>
                            <span><i class="fab fa-pinterest"></i></span>
                            <span><i class="fab fa-twitter"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6" @unless($disableAos ?? false) data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500"
                    data-aos-offset="50" @endunless>
                    @auth
                        <div class="section-title mb-25">
                            <h2>Chuyến đi của bạn</h2>
                            <p>Xem lại các tour bạn đã đặt và trạng thái xác nhận.</p>
                        </div>
                        <a href="{{ route('booking.index') }}" class="theme-btn bgc-secondary style-two mb-50">
                            <span data-hover="Tour đã đặt">Tour đã đặt</span>
                            <i class="fal fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <div class="section-title mb-25">
                            <h2>Tạo tài khoản Vivutravel</h2>
                            <p>Đặt tour và theo dõi các chuyến đi của bạn.</p>
                        </div>
                        <a href="{{ route('register.form') }}" class="theme-btn bgc-secondary style-two mb-50">
                            <span data-hover="Đăng ký">Đăng ký</span>
                            <i class="fal fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    <div class="widget-area pt-95 pb-45">
        <div class="container">
            <div class="row row-cols-xl-4 row-cols-md-2 row-cols-2">
                <div class="col col-small" @unless($disableAos ?? false) data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50" @endunless>
                    <div class="footer-widget footer-links">
                        <div class="footer-title"><h5>Dịch vụ</h5></div>
                        <ul class="list-style-three">
                            <li><a href="{{ route('Tour') }}">Khám phá và đặt tour</a></li>
                            <li><a href="{{ route('contact') }}">Tư vấn lịch trình</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col col-small" @unless($disableAos ?? false) data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500" data-aos-offset="50" @endunless>
                    <div class="footer-widget footer-links">
                        <div class="footer-title"><h5>Vivutravel</h5></div>
                        <ul class="list-style-three">
                            <li><a href="{{ route('about') }}">Về Vivutravel</a></li>
                            <li><a href="{{ route('blog') }}">Cẩm nang du lịch</a></li>
                            <li><a href="{{ route('contact') }}">Liên hệ với chúng tôi</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col col-small" @unless($disableAos ?? false) data-aos="fade-up" data-aos-delay="100" data-aos-duration="1500" data-aos-offset="50" @endunless>
                    <div class="footer-widget footer-links">
                        <div class="footer-title"><h5>Điểm đến</h5></div>
                        <ul class="list-style-three">
                            <li><a href="{{ route('Tour', ['domain' => 'b']) }}">Miền Bắc</a></li>
                            <li><a href="{{ route('Tour', ['domain' => 't']) }}">Miền Trung</a></li>
                            <li><a href="{{ route('Tour', ['domain' => 'n']) }}">Miền Nam</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col col-md-6 col-10 col-small" @unless($disableAos ?? false) data-aos="fade-up" data-aos-delay="150" data-aos-duration="1500" data-aos-offset="50" @endunless>
                    <div class="footer-widget footer-contact">
                        <div class="footer-title"><h5>Liên hệ</h5></div>
                        <ul class="list-style-one">
                            <li><i class="fal fa-map-marked-alt"></i> Hà Nội, Việt Nam</li>
                            <li><i class="fal fa-envelope"></i> <a href="mailto:support@gmail.com">support@gmail.com</a></li>
                            <li><i class="fal fa-clock"></i> Thứ 2 – Thứ 6, 08:00 – 17:00</li>
                            <li><i class="fal fa-phone-volume"></i> <a href="tel:+0001234588">+000 (123) 45 88</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom bg-transparent pt-20 pb-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="copyright-text text-center text-lg-start">
                        <p>&copy; {{ date('Y') }} <a href="{{ route('home') }}">Vivutravel</a>. Bảo lưu mọi quyền.</p>
                    </div>
                </div>
                <div class="col-lg-5 text-center text-lg-end">
                    <ul class="footer-bottom-nav">
                        <li><a href="{{ route('about') }}">Giới thiệu</a></li>
                        <li><a href="{{ route('contact') }}">Hỗ trợ khách hàng</a></li>
                    </ul>
                </div>
            </div>
            <button class="scroll-top scroll-to-target" data-target="html"><img
                    src="{{ asset('clients/assets/images/icons/scroll-up.png') }}" alt="Về đầu trang"></button>
        </div>
    </div>
</footer>
<!-- footer area end -->

</div>
<!--End pagewrapper-->

@if (session('error') && !($hideSessionAlert ?? false))
    <script>
        alert("{{ session('error') }}");
    </script>
@endif
<!-- Jquery -->
<script src="{{ asset('clients/assets/js/jquery-3.6.0.min.js') }}"></script>
<!-- Bootstrap -->
<script src="{{ asset('clients/assets/js/bootstrap.min.js') }}"></script>
<!-- Appear Js -->
<script src="{{ asset('clients/assets/js/appear.min.js') }}"></script>
<!-- Slick -->
<script src="{{ asset('clients/assets/js/slick.min.js') }}"></script>
<!-- Magnific Popup -->
<script src="{{ asset('clients/assets/js/jquery.magnific-popup.min.js') }}"></script>
<!-- Nice Select -->
<script src="{{ asset('clients/assets/js/jquery.nice-select.min.js') }}"></script>
<!-- Image Loader -->
<script src="{{ asset('clients/assets/js/imagesloaded.pkgd.min.js') }}"></script>
<!-- Jquery UI -->
<script src="{{ asset('clients/assets/js/jquery-ui.min.js') }}"></script>
<!-- Isotope -->
<script src="{{ asset('clients/assets/js/isotope.pkgd.min.js') }}"></script>
<!--  AOS Animation -->
<script src="{{ asset('clients/assets/js/aos.js') }}"></script>
<!-- Custom script -->
<script src="{{ asset('clients/assets/js/script.js') }}"></script>
{{-- jquery-toast  --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

{{-- paypal-payment  --}}
{{-- <script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_SANDBOX_CLIENT_ID') }}"></script> --}}
<script src="{{ asset('clients/assets/js/login.js') }}"></script>
</body>

</html>
