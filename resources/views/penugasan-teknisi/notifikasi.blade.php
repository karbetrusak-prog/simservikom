@if(session('status'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        title: @json(session('status')['judul'] ?? 'Informasi'),
        text: @json(session('status')['pesan'] ?? ''),
        icon: @json(session('status')['icon'] ?? 'info'),
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#08783e',
        borderRadius: '18px'
    });
});
</script>
@endif

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        title: 'Berhasil!',
        text: @json(session('success')),
        icon: 'success',
        confirmButtonColor: '#08783e',
        borderRadius: '18px'
    });
});
</script>
@endif

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        title: 'Periksa Kembali Data',
        text: @json($errors->first()),
        icon: 'error',
        confirmButtonColor: '#08783e',
        borderRadius: '18px'
    });
});
</script>
@endif