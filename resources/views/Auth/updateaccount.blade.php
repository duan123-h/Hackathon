@extends('Layout.Layout')
@section('body')
<style>
    .avatar-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #ddd;
    }
</style>
<div class="page-content bg-white">
	<!-- contact area -->
    <div class="content-block">
		<!-- Browse Jobs -->
		<section class="content-inner bg-white">
			<div class="container">
				<div class="row">
					<div class="col-xl-3 col-lg-4 m-b30">
						<div class="sticky-top">
							<div class="shop-account">
								<div class="account-detail text-center">
									<div class="my-image">
										<a href="javascript:void(0);">
											<img alt="avatar"  src="{{ asset($user->avatar ?? 'images/default-avatar.jpg') }}" class="avatar-img">
										</a>
									</div>
									<div class="account-title">
										<div class="">
											<h4 class="m-b5"><a href="javascript:void(0);">{{ $user?->name }}</a></h4>
											<form id="avatar-form" action="{{ route('update.avatar') }}" method="POST" enctype="multipart/form-data" style="display: none;">
												@csrf
												<input type="file" name="avatar" id="avatar-input" accept="image/*" onchange="document.getElementById('avatar-form').submit();">
											</form>

											<p class="m-b0">
												<a href="javascript:void(0);" onclick="document.getElementById('avatar-input').click();">Chỉnh sửa ảnh đại diện</a>
											</p>

										</div>
									</div>
								</div>
								<ul class="account-list">
									<li>
										<a href="/updateaccount" class="active"><i class="far fa-user" aria-hidden="true"></i> 
										<span>Hồ sơ</span></a>
									</li>
									<li>
										<a href="/favoritedocument"><i class="far fa-heart" aria-hidden="true"></i> 
										<span>Yêu thích</span></a>
									</li>
									<li>
										<a href="/document/mydocument"><i class="far fa-heart" aria-hidden="true"></i> 
										<span>Tài liệu của tôi</span></a>
									</li>
									<li>
										<a href="/purchasehistory"><i class="far fa-heart" aria-hidden="true"></i> 
										<span>Lịch sử giao dịch</span></a>
									</li>
									<li>
										<a href="shop-login.html"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> 
										<span>Đăng xuất</span></a>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-xl-9 col-lg-8 m-b30">
						<div class="shop-bx shop-profile">
							<div class="shop-bx-title clearfix">
								<h5 class="text-uppercase">Thông tin cá nhân</h5>
							</div>
							@if(session('success'))
								<div class="alert alert-success">
									{{ session('success') }}
								</div>
							@endif

							@if($errors->any())
								<div class="alert alert-danger">
									{{ $errors->first() }}
								</div>
							@endif
							<script>
							document.addEventListener('DOMContentLoaded', function () {
								const newPassword = document.getElementById('new_password');
								const confirmPassword = document.getElementById('confirm_password');
								const message = document.getElementById('password-match-message');

								function checkPasswordMatch() {
									if (!confirmPassword.value) {
										message.style.display = 'none';
										return;
									}

									if (newPassword.value === confirmPassword.value) {
										message.style.display = 'none';
									} else {
										message.style.display = 'inline';
									}
								}

								confirmPassword.addEventListener('input', checkPasswordMatch);
								newPassword.addEventListener('input', checkPasswordMatch);
							});
							</script>
							<form id="profile-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
								@csrf
								<div class="row m-b30">
									<div class="col-lg-6 col-md-6">
										<div class="mb-3">
											<label for="formcontrolinput1" class="form-label">Tên người dùng:</label>
											<input type="text" class="form-control" name="name" value="{{ old('name', $user?->name) }}" placeholder="Tên người dùng">
										</div>
									</div>
									<div class="col-lg-6 col-md-6">
										<div class="mb-3">
											<label for="formcontrolinput2" class="form-label">Địa chỉ:</label>
											<input type="text" class="form-control" name="address" value="{{ old('address', $user?->address) }}" placeholder="Địa chỉ">
										</div>
									</div>
									<div class="col-lg-6 col-md-6">
										<div class="mb-3">
											<label for="formcontrolinput3" class="form-label">Tên tài khoản:</label>
											<input type="text" class="form-control" name="username" value="{{ old('username', $user?->username) }}" placeholder="Tên tài khoản">
										</div>
									</div>
									<div class="col-lg-6 col-md-6">
										<div class="mb-3">
											<label for="formcontrolinput4" class="form-label">Mật khẩu cũ:</label>
											<input type="password" class="form-control" name="current_password" value="{{ old('password', $user?->password) }}" placeholder="Mật khẩu mới (nếu muốn đổi)" readonly><br>
											<label for="new_password" class="form-label">Mật khẩu mới:</label>
										<div class="input-group">
											<input type="password" class="form-control" name="new_password" id="new_password" placeholder="Mật khẩu mới">
											<button type="button" class="btn btn-light" id="toggle-password" onclick="togglePassword('new_password')">
												<i class="fa fa-eye" id="password-icon"></i>
											</button>
										</div>

										<label for="confirm_password" class="form-label">Xác nhận lại mật khẩu mới:</label>
										<div class="input-group">
											<input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Xác nhận mật khẩu mới">
											<button type="button" class="btn btn-light" id="toggle-confirm-password" onclick="togglePassword('confirm_password')">
												<i class="fa fa-eye" id="confirm-password-icon"></i>
											</button>
										</div>
										<small id="password-match-message" style="color:red; display:none;">Mật khẩu không khớp</small>
										</div>
									</div>

									{{-- <div class="col-lg-12 col-md-12">
										
										<div class="mb-3">
											<label for="exampleFormControlTextarea" class="form-label">Một số thông tin:</label>
											<textarea class="form-control" id="exampleFormControlTextarea" rows="5">
												
											</textarea>
										</div>
									</div> --}}
								</div>
								<div class="shop-bx-title clearfix">
									<h5 class="text-uppercase">Thông tin liên hệ</h5>
								</div>
								<div class="row">
									<div class="col-lg-6 col-md-6">
										<div class="mb-3">
											<label for="formcontrolinput5" class="form-label">Số điện thoại:</label>
											<input type="text" class="form-control" name="phonenumber" value="{{ old('phonenumber', $user?->phonenumber) }}" placeholder="Số liên hệ: ">
										</div>
									</div>
									<div class="col-lg-6 col-md-6">
										<div class="mb-3">
											<label for="formcontrolinput6" class="form-label">Email:</label>
											<input type="text" class="form-control" name="email" value="{{ old('email', $user?->email) }}" placeholder="info@example.com">
										</div>
									</div>
									{{-- <div class="col-lg-6 col-md-6">
										<div class="mb-3">
											<label for="formcontrolinput7" class="form-label">Nơi thường trú:</label>
											<input type="text" class="form-control" id="formcontrolinput7" placeholder="Địa chỉ thường trú">
										</div>
									</div>
									<div class="col-lg-6 col-md-6">
										<div class="mb-3">
											<label for="formcontrolinput9" class="form-label">Chỗ ở hiện tại:</label>
											<input type="text" class="form-control" id="formcontrolinput9" placeholder="Địa chỉ hiện tại">
										</div>
									</div> --}}
								</div>
								<button class="btn btn-primary btnhover">Lưu</button>
							</form>
						</div>    
					</div>
				</div>
			</div>
		</section>
        <!-- Browse Jobs END -->
	</div>
</div>

@stop()

<script>
function togglePassword(inputId) {
    const passwordField = document.getElementById(inputId);
    const passwordIcon = document.getElementById(inputId === 'new_password' ? 'password-icon' : 'confirm-password-icon');

    if (passwordField.type === "password") {
        passwordField.type = "text"; 
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = "password"; 
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    const message = document.getElementById('password-match-message');

    function checkPasswordMatch() {
        if (!confirmPassword.value) {
            message.style.display = 'none';
            return;
        }

        if (newPassword.value === confirmPassword.value) {
            message.style.display = 'none';
        } else {
            message.style.display = 'inline';
        }
    }

    confirmPassword.addEventListener('input', checkPasswordMatch);
    newPassword.addEventListener('input', checkPasswordMatch);
});
</script>
