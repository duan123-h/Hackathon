@extends('Admin.Layout.Layout')
@section('body')
<div class="d-flex mb-1">
    <a href="/admin/contact" class="btn btn-primary me-2"><i class="fa-solid fa-left-long"></i></a>
    <h3 class="m-0">Chi tiết liên hệ</h3>
</div>
<div class="col">
    <div class="py-1">
        <label for="" class="fw-bold">Tên người liên hệ</label>
        <input class="form-control border-primary" type="text" value="{{$contact->name}}" name="Name" id="">
    </div>
    <div class="py-1">
        <label for="" class="fw-bold">Số diện thoại</label>
        <input class="form-control border-primary" type="text" value="{{$contact->phone}}" name="Name" id="">
    </div>
    <div class="py-1">
        <label for="" class="fw-bold">Email</label>
        <input class="form-control border-primary" type="text" value="{{$contact->email}}" name="Name" id="">
    </div>
    <div class="py-1">
        <label for="" class="fw-bold">Ngày liên hệ</label>
        <input class="form-control border-primary" type="text" value="{{$contact->createddate?->format('d-m-Y')}}" name="Name" id="">
    </div>
    <div class="py-1">
        <label for="" class="fw-bold">Nội dung liên hệ</label>
        <textarea class="form-control border-primary" >{!!$contact->message!!}</textarea>
    </div>
</div>
@stop()