@extends('Admin.Layout.Layout')
@section('body')
<div class="d-flex mb-1">
    <div class="d-flex">
        <a href="/admin/document/" class="btn btn-primary me-2"><i class="fa-solid fa-left-long"></i></a>
        <h3 class="m-0">Chỉnh sửa tài liệu</h3>
    </div>
    <button id="Aicontents" class="btn btn-primary ms-auto">Dùng AI để tự động hóa nhập dữ liệu</button>
</div>
<div  class="row pb-2" >
    <div class="col-12 col-md-6">
        <div class="py-1">
            <label for="" class="fw-bold">Tên tài liệu</label>
            <input disabled class="form-control border-primary" type="text" value="{{$document->title}}" name="title" id="">
        </div>
        <div class="py-1">
            <label for="" class="fw-bold">Tác giả</label>
            <input disabled class="form-control border-primary" type="text" value="{{$document?->author?->name}}" name="title" id="">
        </div>
        <div class="py-1">
            <label for="" class="fw-bold">Nhà xuất bản</label>
            <input disabled class="form-control border-primary" type="text" value="{{$document?->publisher?->name}}" name="title" id="">
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="py-1">
            <label for="" class="fw-bold">Tên người tải</label>
            <input disabled class="form-control border-primary" type="text" value="{{$document?->user?->name}}" name="title" id="">
        </div>
        <div class="py-1">
            <label for="" class="fw-bold">Số điện thoại</label>
            <input disabled class="form-control border-primary" type="text" value="{{$document?->user?->phonenumber}}" name="title" id="">
        </div>
        <div class="py-1">
            <label for="" class="fw-bold">Email</label>
            <input disabled class="form-control border-primary" type="text" value="{{$document?->user?->email}}" name="title" id="">
        </div>
    </div>
</div>
<iframe src="/document/preview/{{$document->documentid}}" style="width:100%; max-height:800px;height:800px;" frameborder="0"></iframe>
<form action="/admin/document/approve/{{$document->documentid}}" method="get">
    <div class="py-1">
        <label for="" class="fw-bold">Công điểm cho tài khoản</label>
        <input class="form-control border-primary" type="number" value="10" name="paymentpoints" id="">
    </div>
    <div class="d-flex">
        <button class="btn btn-primary me-2" type="submit">Chấp nhận</button>
        <a class="btn btn-danger me-2" href="/admin/document/reject/{{$document->documentid}}">Từ chối</a>
    </div>
</form>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
    function extractJsonFromMarkdown(markdown) {
        const match = markdown.match(/```json\s*([\s\S]*?)```/);
        if (!match) return null;

        try {
            return JSON.parse(match[1]);
        } catch (e) {
            console.error("JSON parse error:", e.message);
            return null;
        }
    }
    $('#Aicontents').click(function () {
    const fileInput = $('#document')[0].files[0];
    if (!fileInput) {
        alert("Vui lòng chọn một tài liệu.");
        return;
    }

    const formData = new FormData();
    formData.append('document', fileInput);

    $.ajax({
        url: 'http://127.0.0.1:3500/api/extract-ai',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            const parsedData = extractJsonFromMarkdown(response.result);
            console.log(parsedData);
            $('#title').val(parsedData.title);
            $('#description').text(parsedData.description);
            const html = marked.parse(parsedData.maindetail);
            quill.clipboard.dangerouslyPasteHTML(html);

        },
        error: function (xhr) {
            alert('Lỗi xử lý AI hoặc gửi file: ' + xhr.statusText);
        }
    });
});
</script>
@stop()