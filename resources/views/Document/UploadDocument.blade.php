@php
    use Illuminate\Support\Str;
@endphp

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

										</div>
									</div>
								</div>
								<ul class="account-list">
									<li>
										<a href="/updateaccount"><i class="far fa-user" aria-hidden="true"></i> 
										<span>Hồ sơ</span></a>
									</li>
									<li>
										<a href="/favoritedocument"><i class="far fa-heart" aria-hidden="true"></i> 
										<span>Yêu thích</span></a>
									</li>
									<li>
										<a href="/favoritedocument" class="active"><i class="far fa-heart" aria-hidden="true"></i> 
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
						   <div class="d-flex mb-1">
								<div class="d-flex">
									<a href="/document/mydocument" class="btn btn-primary me-2"><i class="fa-solid fa-left-long"></i></a>
									<h3 class="m-0">Thêm mới tài liệu</h3>
								</div>
								<button id="Aicontents" class="btn btn-primary ms-auto">Dùng AI để tự động hóa nhập dữ liệu</button>
							</div>
							<form action="/document/store" method="post" id="myform" class="row pb-2" enctype="multipart/form-data">
								@csrf
								<div class="col-12 col-md-6">
									<div class="py-1">
										<label for="" class="fw-bold">Tên tài liệu</label>
										<input class="form-control border-primary" type="text" name="title" id="title">
									</div>
									<div class="py-1">
										<label for="" class="fw-bold">Tác giả</label>
										<select class="form-select border-primary" name="authorid" aria-label="Default select example">
											<option selected  value="">--</option>
											@foreach ($author as $item) 
												<option value="{{$item->authorid}}">{{$item->name}}</option>
											@endforeach
										</select>
									</div>
									<div class="py-1">
										<label for="" class="fw-bold">Nhà xuất bản</label>
										<select class="form-select border-primary" name="publisherid" aria-label="Default select example">
											<option selected value="">--</option>
											@foreach ($publisher as $item) 
												<option value="{{$item->publisherid}}">{{$item->name}}</option>
											@endforeach
										</select>
									</div>
									<div class="py-1">
										<label for="" class="fw-bold">Ngày xuất bản</label>
										<input class="form-control border-primary" type="datetime-local" name="publishdate" id="publishdate">
									</div>
									<div class="py-1">
										<label for="" class="fw-bold">Ngôn ngữ</label>
										<select class="form-select border-primary" name="languageid" aria-label="Default select example">
											<option selected value="">--</option>
											@foreach ($language as $item) 
												<option value="{{$item->languageid}}">{{$item->name}}</option>
											@endforeach
										</select>
									</div>
									<div class="py-1">
										<label for="" class="fw-bold">Số trang</label>
										<input class="form-control border-primary" type="number" name="pagecount" id="">
									</div>
									<div class="py-1">
										<label for="" class="fw-bold">Trạng thái</label>
										<select class="form-select border-primary" name="isactive" aria-label="Default select example">
											<option selected value="1">Hiện</option>
											<option value="0">Ẩn</option>
										</select>
									</div>
									<div class="py-1">
										<label for="" class="fw-bold">Tài liệu mới</label>
										<select class="form-select border-primary" name="isnew" aria-label="Default select example">
											<option selected value="1">Mới</option>
											<option value="0">Bình thường</option>
										</select>
									</div>
									<div class="py-1">
										<label for="" class="fw-bold">Thê loại</label>
										<div>
											@foreach ($category as $item) 
											<div class="me-2" style="display: inline-block;">
												<input class="form-check-input border-dark" type="checkbox" name="categoryid[]" value="{{$item->categoryid}}">
												<label class="form-check-label" for="category1">
													{{$item->name}}
												</label>
											</div>
											@endforeach
										</div>
									</div>
								</div>
								<div class="col-12 col-md-6">
									<div class="py-1">
										<label for="documentPoints" class="form-label">Điểm số tài liệu</label>
										<input type="number" class="form-control" id="documentPoints" name="paymentpoints" min="0" placeholder="Nếu để trống tức là tài liệu này miễn phí">
									</div>	
									<div class="py-1">
										<label for="" class="fw-bold">Tải tài liệu lên</label>
										<input type="file" id="document" name="document" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt">
									</div>
									<div class="py-1 d-flex flex-column ">
										<label for="" class="fw-bold">Nội dung chính</label>
										<div  id="editor"></div>
										<textarea class="d-none" name="maindetail" id="textarea"></textarea>
									</div>
									<div class="py-1 d-flex flex-column">
										<label for="" class="fw-bold">Mô tả ngắn</label>
										<textarea class="form-control border-primary" id="description" name="description"></textarea>
									</div>
									<div class="py-1 d-flex flex-column">
										<label for="" class="fw-bold">Tải ảnh bìa lên</label>
										<input class="form-control border-primary" type="file" name="image" id="fileimage" onchange="loadimg()">
										<img style="width: 250px;" id="img" class="img-fluid mx-auto" src="" alt="">
									</div>
									<!-- <div class="py-1 d-flex flex-column">
										<label for="" class="fw-bold">Anh bia</label>
										<input class="form-control border-primary" type="text" name="image" id="urlCoverImage " onchange="loadimg()">
										<img style="width: 250px; background-image: url();" id="img" class="img-fluid mx-auto" src="" alt="">
									</div> -->
									<div class="py-1 d-flex">
										<button type="button" class="btn btn-primary ms-auto" onclick="sumbitform()">Thêm</button>
									</div>
								</div>
							</form>
					</div>
				</div>
			</div>
		</section>
        <!-- Browse Jobs END -->
	</div>
</div>
@stop()