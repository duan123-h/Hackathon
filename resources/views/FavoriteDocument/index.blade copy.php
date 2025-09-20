@php
    use Illuminate\Support\Str;
@endphp
@extends('Layout.Layout')
@section('body')
<div class="container" style="overflow: hidden;">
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
@stop()