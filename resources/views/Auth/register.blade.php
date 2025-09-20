@extends('Layout.Layout')
@section('body')

<section class="content-inner shop-account">
	<!-- Product -->
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-6 col-md-6 mb-4">
				<div class="login-area">
					<form method="POST" action="{{ route('auth.register.post') }}">
						 @csrf
						<h4 class="text-secondary">Tạo tài khoản</h4>
						<p class="font-weight-600">Nếu bạn chưa có tài khoản vui lòng tạo tại đây.</p>
						<div class="mb-4">
							<label class="label-title">Tên đăng nhập *</label>
							<input name="username" required="" class="form-control" placeholder="Tên đăng nhập" type="text">
						</div>
						
						<div class="mb-4">
							<label class="label-title">Mật khẩu *</label>
							<input name="password" required="" class="form-control " placeholder="Nhập mật khẩu" type="password">
						</div>
						<div class="mb-5">
							<small>Dữ liệu cá nhân của bạn sẽ được sử dụng để hỗ trợ trải nghiệm của bạn trên toàn bộ trang web này, để quản lý quyền truy cập vào tài khoản của bạn và cho các mục đích khác được mô tả trong chính sách bảo mật của chúng tôi.</small>
						</div>
						<div class="text-left">
							<button class="btn btn-primary btnhover w-100 me-2">Đăng ký</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
	<!-- Product END -->
</section>

@stop()


