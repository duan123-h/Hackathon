<iframe src="{{ $pdfUrl }}" width="100%" height="800px"></iframe>
<script>
    const deleteUrl = "{{ route('document.deletePreview') }}";
    const pdfName = "{{ $pdfName }}";
    const token = "{{ csrf_token() }}";

    window.addEventListener('beforeunload', function () {
        const data = new FormData();
        data.append('pdfName', pdfName);
        data.append('_token', token);

        navigator.sendBeacon(deleteUrl, data);
    });
</script>
