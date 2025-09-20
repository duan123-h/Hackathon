@extends('Admin.Layout.Layout')
@section('body')
<h3>Quản lý liên hệ</h3>
<div class="d-sm-flex flex-row d-block align-items-center">
    <form action="" method="get" class="d-flex flex-row align-items-center">
        <input name="search" type="text" class="form-control border-dark me-2" style="width: 250px;"
            id="exampleFormControlInput1" placeholder="name@example.com">
        <button class="btn btn-primary" type="submit"><i class="fa-solid fa-search"></i></button>
        <a href="/admin/contact" class="btn btn-primary ms-2"><i class="fa-solid fa-rotate-right"></i></a>
    </form>
</div>
<div class="table-responsive">
    <table class="table" style="width: 100%;">
        <thead class="border-bottom-2 border-dark">
            <tr>
                <th scope="col">Mã liên hệ</th>
                <th scope="col">Người liên hệ</th>
                <th scope="col">Số điện thoại</th>
                <th scope="col">Email</th>
                <th scope="col">Ngày liên hệ</th>
                <th scope="col">Trạng thái</th>
                <th scope="col">Chức năng</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item) 
                <tr>
                    <th class="align-middle" style="min-width: 120px;" scope="row">{{$item->contactid}}</th>
                    <td class="align-middle" style="min-width: 120px;">{{$item->name}}</td>
                    <td class="align-middle" style="min-width: 120px;">{{$item->phone}}</td>
                    <td class="align-middle" style="min-width: 120px;">{{$item->email}}</td>
                    <td class="align-middle" style="min-width: 120px;">{{$item->createddate?->format('d-m-Y')}}</td>
                    <td class="align-middle" style="min-width: 120px;">
                        @if ($item->isread) 
                            <b class="text-success">Đã xem</b>
                        @else 
                            <b class="text-danger">Chưa xem</b>
                        @endif
                    </td>
                    <td class="align-middle text-nowrap text-end" >
                        <a href="{{route('contact.show',$item->contactid)}}" class="btn btn-primary mx-1 px-2 py-1"><i class="fa-regular fa-edit fs-6"></i></a>
                        <form class="mx-1 d-inline-block" action="{{route('contact.destroy',$item->contactid)}}" method="post">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger px-2 py-1"> <i class="fa-regular fa-trash-can fs-6"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@stop()