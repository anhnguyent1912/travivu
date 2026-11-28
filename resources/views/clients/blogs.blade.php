@include('clients.block.header_2')
@include('clients.block.banner_2')

<main class="blog-list-page travel-guides py-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-xl-9">
                <article id="chon-diem-den" class="blog-item">
                    <div class="image">
                        <img src="{{ asset('clients/assets/images/image-tour/anh-danang-1.webp') }}" alt="Đà Nẵng">
                    </div>
                    <div class="content">
                        <h2 class="h4">Chọn tour theo điểm đến và ngày khởi hành</h2>
                        <p>Nếu đã chốt ngày nghỉ, hãy chọn điểm đến và ngày khởi hành trên trang chủ, rồi bấm <strong>Tìm kiếm</strong>. Kết quả sẽ hiện những tour khởi hành đúng ngày bạn chọn. Nếu lịch còn linh hoạt, hãy để trống ô ngày để xem thêm lựa chọn.</p>
                        <p>Bạn cũng có thể bắt đầu từ trang <strong>Điểm đến</strong>. Chọn một miền rồi bấm vào ảnh địa điểm để xem các tour ở đó. Dùng bộ lọc thời lượng và khoảng giá để thu hẹp danh sách.</p>
                        <a href="{{ route('destination') }}" class="theme-btn style-two">
                            <span data-hover="Khám phá điểm đến">Khám phá điểm đến</span>
                            <i class="fal fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <article id="lich-trinh-va-chi-phi" class="blog-item">
                    <div class="image">
                        <img src="{{ asset('clients/assets/images/image-tour/anh3N2D-phuQuoc-1.webp') }}" alt="Phú Quốc" loading="lazy">
                    </div>
                    <div class="content">
                        <h2 class="h4">Xem lịch trình và tính chi phí cho cả đoàn</h2>
                        <p>Trên trang chi tiết tour, hãy đối chiếu ngày khởi hành, ngày kết thúc với kỳ nghỉ của bạn. Mở từng ngày trong mục <strong>Lịch trình</strong> để biết các điểm dừng trước khi chọn chuyến.</p>
                        <p>Chẳng hạn, nếu đoàn có hai người lớn và một trẻ em, hãy nhập đúng số khách của từng nhóm. Tổng tiền dự kiến bằng hai vé người lớn cộng một vé trẻ em. Bạn có thể chỉnh số khách ở bước thanh toán và xem lại tổng tiền trước khi bấm <strong>Xác nhận đặt tour</strong>.</p>
                        <a href="{{ route('Tour') }}" class="theme-btn style-two">
                            <span data-hover="Xem danh sách tour">Xem danh sách tour</span>
                            <i class="fal fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <article id="theo-doi-don" class="blog-item">
                    <div class="image">
                        <img src="{{ asset('clients/assets/images/blog/blog-list3.jpg') }}" alt="" loading="lazy">
                    </div>
                    <div class="content">
                        <h2 class="h4">Sau khi đặt tour, kiểm tra đơn ở đâu?</h2>
                        <p>Đăng nhập bằng tài khoản đã đặt tour, mở menu tài khoản và chọn <strong>Tour đã đặt</strong>. Bấm <strong>Xem chi tiết</strong> ở đơn cần kiểm tra. Khi cần hỗ trợ, hãy ghi lại mã đơn để dễ tra cứu.</p>
                        <ul class="list-unstyled mb-20">
                            <li><strong>Chờ xác nhận:</strong> Vivutravel đã nhận yêu cầu. Bạn có thể hủy đơn ở trạng thái này.</li>
                            <li><strong>Đã xác nhận:</strong> quản trị viên đã xác nhận đơn. Nút hủy sẽ không còn hiển thị.</li>
                            <li><strong>Đã hủy:</strong> đơn vẫn có trong danh sách để bạn xem lại và số chỗ đã đặt được trả về cho tour.</li>
                        </ul>
                        <a href="{{ route('booking.index') }}" class="theme-btn style-two">
                            <span data-hover="Xem tour đã đặt">Xem tour đã đặt</span>
                            <i class="fal fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            </div>

            <aside class="col-lg-4 col-xl-3 order-first order-lg-last">
                <div class="blog-sidebar">
                    <nav class="widget widget-category" aria-labelledby="guide-contents">
                        <h2 id="guide-contents" class="widget-title h5">Trong cẩm nang</h2>
                        <ul class="list-style-three">
                            <li><a href="#chon-diem-den">Chọn điểm đến và ngày đi</a></li>
                            <li><a href="#lich-trinh-va-chi-phi">Lịch trình và chi phí</a></li>
                            <li><a href="#theo-doi-don">Theo dõi đơn đặt tour</a></li>
                        </ul>
                    </nav>
                    <nav class="widget widget-category" aria-labelledby="guide-links">
                        <h2 id="guide-links" class="widget-title h5">Tra cứu nhanh</h2>
                        <ul class="list-style-three">
                            <li><a href="{{ route('destination') }}">Điểm đến theo miền</a></li>
                            <li><a href="{{ route('Tour') }}">Danh sách tour</a></li>
                        </ul>
                    </nav>
                </div>
            </aside>
        </div>
    </div>
</main>

@include('clients.block.footer')
