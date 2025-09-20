@extends('Layout.Layout')
@section('body')
<div class="page-content bg-white">
		<!--banner-->
		<div class="dz-bnr-inr overlay-secondary-dark dz-bnr-inr-sm" style="background-image:url(images/background/bg3.jpg);">
			<div class="container">
				<div class="dz-bnr-inr-entry">
					<h1>Giới thiệu</h1>
					<nav aria-label="breadcrumb" class="breadcrumb-row">
						<ul class="breadcrumb">
							<li class="breadcrumb-item"><a href="index.html"> Trang chủ</a></li>
							<li class="breadcrumb-item">Giới thiệu</li>
						</ul>
					</nav>
				</div>
			</div>
		</div>
		
		<!--Our Mission Section-->
		<section class="content-inner overlay-white-middle">
			<div class="container">
				<div class="row about-style1 align-items-center">
					<div class="col-lg-6 m-b30">
						<div class="row sp10 about-thumb">
							<div class="col-sm-6 aos-item" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
								<div class="split-box">
									<div>
										<img class="m-b30" src="bookland_assets/images/about/about1.jpg" alt="">
									</div>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="split-box ">
									<div>
										<img class="m-b20 aos-item" src="bookland_assets/images/about/about2.jpg" alt="" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
									</div>
								</div>
								<div class="exp-bx aos-item"  data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
									<div class="exp-head">
										<div class="counter-num">
											<h2><span class="counter">50</span><small>+</small></h2>
										</div>
										<h6 class="title">Năm kinh nghiệm và kiến thức</h6>
									</div>
									<div class="exp-info">
										<ul class="list-check primary">
											<li>Truyện tranh</li>
											<li>Tiểu sử</li>
											<li>Bộ sưu tập văn học</li>
											<li>Tiểu thuyết thiếu nhi</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-6 m-b30 aos-item" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
						<div class="about-content px-lg-4">
							<div class="section-head style-1">
								<h2 class="title">Xem và quản lí tốt hơn với SenseLib</h2>
								<p>Thư viện chúng tôi chào đón bạn đến với không gian tri thức vô giá! Tại đây, bạn có thể tự do đọc và xem vô số tài liệu bổ ích, miễn phí và không giới hạn, khám phá những ký ức và mở rộng tầm hiểu biết.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Phần này cần nằm trong <body> của trang web đã liên kết Bootstrap 5 -->
		<div class="container py-5">
		<!-- Section 1: Đọc sách chất lượng -->
			<div class="row align-items-center mb-5">
				<div class="col-md-6 mb-4 mb-md-0 text-center">
				<img src="bookland_assets\images\background\uc.jpg" alt="Approved" class="img-fluid" style="max-height: 300px;">
				</div>
				<div class="col-md-6">
				<h2 class="fw-bold mb-3">Đọc sách chất lượng</h2>
				<p class="">
					Thư viện đầy đủ những tài liệu chính thống và an toàn , đảm bảo chất lượng kiến thức mà bạn nạp vào.
				</p>
				</div>
			</div>

			<!-- Section 2: Trải nghiệm miễn phí -->
			<div class="row align-items-center flex-md-row-reverse">
				<div class="col-md-6 mb-4 mb-md-0 text-center">
				<img src="c:\Users\NKAQuoc002\Downloads\book\images\background\bg2.jpg" alt="Free Trial" class="img-fluid" style="max-height: 300px;">
				</div>
				<div class="col-md-6">
				<h2 class="fw-bold mb-3">Trải nghiệm miễn phí</h2>
				<p class="">
					Những tài liệu là hoàn toàn miễn phí bạn có thể đọc bất cứ lúc nào.
				</p>
				</div>
			</div>
			<!-- Section 2: Đọc không giới hạn-->
			<div class="row align-items-center mb-5">
				<div class="col-md-6 mb-4 mb-md-0 text-center">
				<img src="bookland_assets\images\background\sach.jpg" alt="Approved" class="img-fluid" style="max-height: 300px;">
				</div>
				<div class="col-md-6">
				<h2 class="fw-bold mb-3">Đọc không giới hạn</h2>
				<p class="">
					Thư viện chứa vô vàn tài liệu để bạn thỏa sức khám phá.
				</p>
				</div>
			</div>
		</div>

		</section>
		<!--icon-box3 section-->
		<section class="content-inner-1 bg-light">
			<div class="container">
				<div class="section-head text-center">
					<h2 class="title">Đến với SenseLib</h2>
					<p>Chúng tôi cung cấp một thư viện với muôn vàn tài tiệu bổ ích và các công cụ tìm kiếm giúp người dùng tìm hiểu , tìm kiếm và xem các tài liệu bổ ích một cách dễ dàng và trực quan nhất</p>
				</div>
				<div class="row">
					<div class="col-lg-4 col-md-6">
						<div class="icon-bx-wraper style-3 m-b30">
							<div class="icon-lg m-b20">
								<i class="flaticon-exclusive icon-cell"></i>
							</div>
							<div class="icon-content">
								<h4 class="title">Đăng nhập</h4>
								<p>Cho phép người dùng tạo tài khoản, đổi mật khẩu 	, thay đổi thông tin cá nhân</p>
								<!-- <a href="about-us.html">Learn More <i class="fa-solid fa-angles-right"></i></a> -->
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6">
						<div class="icon-bx-wraper style-3 m-b30">
							<div class="icon-lg m-b20">
								
								<i class="flaticon-open-book-1 icon-cell"></i>
							</div>
							<div class="icon-content">
								<h4 class="title">Cập nhật tài liệu</h4>
								<p>Cho phép người dùng tải lên tài liệu và tải xuống tài liệu cũng như chọn tài liệu yêu thích </p>
								<!-- <a href="about-us.html">Learn More <i class="fa-solid fa-angles-right"></i></a> -->
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-12">
						<div class="icon-bx-wraper style-3 m-b30">
							<div class="icon-lg m-b20">
								<i class="flaticon-store icon-cell"></i>
							</div>
							<div class="icon-content">
								<h4 class="title">Xem tài liệu</h4>
								<p>Cho phép người dùng tìm kiếm , xem tài liệu ,bình luận và liên hệ với quản tri viên</p>
								<!-- <a href="about-us.html">Learn More <i class="fa-solid fa-angles-right"></i></a> -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Testimonial -->
		<section class="content-inner-1 testimonial-wrapper">
			<div class="container">
				<div class="testimonial">
					<div class="section-head book-align">
						<div>
							<h2 class="title mb-0">Đánh giá người dùng</h2>
							<!-- <p class="m-b0">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p> -->
						</div>
						<div class="pagination-align style-1">
							<div class="testimonial-button-prev swiper-button-prev"><i class="fa-solid fa-angle-left"></i></div>
							<div class="testimonial-button-next swiper-button-next"><i class="fa-solid fa-angle-right"></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="swiper-container testimonial-swiper">
				<div class="swiper-wrapper">
					<div class="swiper-slide">
						<div class="testimonial-1">
							<div class="testimonial-info">
								<ul class="dz-rating">
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
								</ul>
								<div class="testimonial-text">
									<p>Cửa hàng rất ấn tượng. Tôi rất thích</p>
								</div>
								<div class="testimonial-detail">
									<div class="testimonial-pic">
										<img src="bookland_assets/images/testimonial/testimonial3.jpg" alt="">
									</div>
									<div class="info-right">
										<h6 class="testimonial-name">Long</h6> 
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="swiper-slide">
						<div class="testimonial-1">
							<div class="testimonial-info">
								<ul class="dz-rating">
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-muted"></i></li>	
								</ul>
								<div class="testimonial-text">
									<p>Thư viện rất đa dạng tôi rất thích</p>
								</div>
								<div class="testimonial-detail">
									<div class="testimonial-pic radius">
										<img src="bookland_assets/images/testimonial/testimonial2.jpg" alt="">
									</div>
									<div>
										<h6 class="testimonial-name">Phương</h6> 
										<!-- <span class="testimonial-position">Book Lovers</span>  -->
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="swiper-slide">
						<div class="testimonial-1">
							<div class="testimonial-info">
								<ul class="dz-rating">
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-muted"></i></li>	
									<li><i class="flaticon-star text-muted"></i></li>	
								</ul>
								<div class="testimonial-text">
									<p>Tôi khá hài lòng về những cuốn sách</p>
								</div>
								<div class="testimonial-detail">
									<div class="testimonial-pic radius">
										<img src="bookland_assets\images\testimonial\testimonial5.jpg" alt="">
									</div>
									<div>
										<h6 class="testimonial-name">Yến</h6> 
										<!-- <span class="testimonial-position">Book Lovers</span> -->
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="swiper-slide">
						<div class="testimonial-1">
							<div class="testimonial-info">
								<ul class="dz-rating">
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>
									<li><i class="flaticon-star text-yellow"></i></li>
									<li><i class="flaticon-star text-muted"></i></li>
								</ul>
								<div class="testimonial-text">
									<p>Cuốn sách của bạn chính là thứ tôi đang tìm kiếm. Cảm ơn bạn</p>
								</div>
								<div class="testimonial-detail">
									<div class="testimonial-pic radius">
										<img src="bookland_assets/images/testimonial/testimonial4.jpg" alt="">
									</div>
									<div>
										<h6 class="testimonial-name"></h6> 
										<span class="testimonial-position">Hoàng</span> 
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="swiper-slide">
						<div class="testimonial-1">
							<div class="testimonial-info">
								<ul class="dz-rating">
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-yellow"></i></li>	
									<li><i class="flaticon-star text-muted"></i></li>	
								</ul>
								<div class="testimonial-text">
									<p>Thư viện khá thú vị</p>
								</div>
								<div class="testimonial-detail">
									<div class="testimonial-pic radius">
										<img src="bookland_assets\images\testimonial\testimonial6.jpg" alt="">
									</div>
									<div>
										<h6 class="testimonial-name">Dương</h6> 
										<!-- <span class="testimonial-position">Book Lovers</span>  -->
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section> 

		<!-- Newsletter -->
		<section class="py-5 newsletter-wrapper" style="background-image: url('images/background/bg1.jpg'); background-size: cover;">
			<div class="container">
				<div class="subscride-inner">
					<div class="row style-1 justify-content-xl-between justify-content-lg-center align-items-center text-xl-start text-center">
						<div class="col-xl-7 col-lg-12">
							<div class="section-head mb-0">
								<h2 class="title text-white my-lg-3 mt-0">Đăng kí theo dõi để cập nhật thông tin mới nhất</h2>
							</div>
						</div>
						<div class="col-xl-5 col-lg-6">
							<form class="dzSubscribe style-1" action="https://bookland.dexignzone.com/xhtml/script/mailchamp.php" method="post">
								<div class="dzSubscribeMsg"></div>
								<div class="form-group">
									<div class="input-group mb-0">
										<input name="dzEmail" required="required" type="email" class="form-control bg-transparent text-white" placeholder="Nhập địa chỉ emai của bạn">
										<div class="input-group-addon">
											<button name="submit" value="Submit" type="submit" class="btn btn-primary btnhover">
												<span>Theo dõi</span>
												<i class="fa-solid fa-paper-plane"></i>
											</button>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</section>
		<!-- Newsletter End -->
		
	</div>	
@stop()