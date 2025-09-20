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
										<a href="/favoritedocument" class="active"><i class="far fa-heart" aria-hidden="true"></i> 
										<span>Yêu thích</span></a>
									</li>
                                    <li>
										<a href="/document/mydocument"><i class="far fa-heart" aria-hidden="true"></i> 
										<span>Taì liệu của tôi</span></a>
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
						   <div class="d-flex py-3">
                                <h3 class="mx-auto fs-3 text-white py-1 px-4 title" style="background-color: #ab7a32;border-radius: 10px;"><b>Tài liệu yêu thích</b></h3>
                            </div>
                            <div class="p-4 row mb-3" style="background:	rgb(242, 241, 241) ;border-radius: 20px;">
                                @foreach ($data as $item2)
                                <div class="card col-6 col-sm-6 col-md-4 col-lg-3 col-xl-2 " style="background: none;border: none;">
                                    <a class="position-relative" href="/document/{{ Str::slug($item2->document->title) }}/{{$item2->document->documentid}}">
                                        <img src="{{$item2->document->image}}" style="aspect-ratio: 9 / 12;object-fit: cover;display: block;border-radius: 10px;" class="card-img-top" alt="...">
                                        <div class="d-flex position-absolute" style="left: 4px; top: 4px;">
                                            @if($item2->document->isnew) 
                                            <b  class=" badge bg-secondary me-2">New</b>
                                            @endif
                                            <b class=" badge bg-danger">Love <?php echo $item2->isnew;?></b>
                                        </div>
                                    </a>
                                    <div class="card-body px-0 pb-0" style="background: none;">
                                        <a class="nav-link text-dark p-0" href="/document/{{$item2->document->alias}}/{{$item2->document->documentid}}">
                                            <h5 class="multi-line-ellipsis text-dark" style="font-size: 16px;">{{$item2->document->title}}</h5>
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
					</div>
				</div>
			</div>
		</section>
        <!-- Browse Jobs END -->
	</div>
</div>
@stop()