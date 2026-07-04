@extends('layouts.metronic.app')

@section('title', 'Tambah Data Dosen')
@section('menu', 'Tambah Data Dosen')
@section('breadcrumb', 'Tambah Data Dosen')

@section('sidebar')
    @include('layouts.metronic.partials.sidebar')
@endsection

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card card-flush">
            <div class="card-header pt-7">
                <div class="card-title">
                    <h3 class="fw-bold text-gray-900 m-0">Form Tambah Data Dosen</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('metronic.dosen.store') }}" method="POST" class="form">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="nama" class="form-label required">Nama Lengkap Dosen</label>
                            <input type="text" class="form-control form-control-solid" id="nama" name="nama">
                        </div>
                        <div class="col-md-6">
                            <label for="nip" class="form-label required">NIP</label>
                            <input type="text" class="form-control form-control-solid" id="nip" name="nip">
                        </div>
                        <div class="col-md-6">
                            <label for="nidn" class="form-label required">NIDN</label>
                            <input type="text" class="form-control form-control-solid" id="nidn" name="nidn">
                        </div>
                        <div class="col-md-6">
                            <label for="jurusan" class="form-label required">Jurusan</label>
                            <select name="jurusan" class="form-select form-select-solid" id="jurusan">
                                <option disabled selected>-- pilih jurusan --</option>
                                <option value="gizi">Gizi</option>
                                <option value="kebidanan">Kebidanan</option>
                                <option value="keperawatan">Keperawatan</option>
                                <option value="analis_kesehatan">Analis Kesehatan</option>
                                <option value="promosi_kesehatan">Promosi Kesehatan</option>
                                <option value="kesehatan_lingkungan">Kesehatan Lingkungan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="id_prodi_homebase" class="form-label required">Prodi Homebase</label>
                            <select name="id_prodi_homebase" class="form-select form-select-solid" id="id_prodi_homebase">
                                <option disabled selected>-- pilih prodi homebase --</option>
                                @foreach ($prodis as $prodi)
                                    <option value="{{ $prodi->id_prodi }}">{{ $prodi->nama_prodi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="jenis_kelamin" class="form-label required">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select form-select-solid" id="jenis_kelamin">
                                <option disabled selected>-- pilih jenis kelamin --</option>
                                <option value="L">Laki-Laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label required">E-mail</label>
                            <input type="text" class="form-control form-control-solid" id="email" name="email">
                        </div>
                        <div class="col-md-6">
                            <label for="nomor_rekening" class="form-label required">Nomor Rekening</label>
                            <input type="text" class="form-control form-control-solid" id="nomor_rekening" name="nomor_rekening">
                        </div>
                        <div class="col-md-6">
                            <label for="npwp" class="form-label required">NPWP</label>
                            <input type="text" class="form-control form-control-solid" id="npwp" name="npwp">
                        </div>
                        <div class="col-md-6">
                            <label for="no_whatsapp" class="form-label required">Nomor WhatsApp</label>
                            <input type="text" class="form-control form-control-solid" id="no_whatsapp" name="no_whatsapp">
                        </div>
                        <div class="col-md-6">
                            <label for="jabatan_dt_id" class="form-label">Jabatan DT</label>
                            <select name="jabatan_dt_id" id="jabatan_dt_id" class="form-select form-select-solid">
                                <option disabled selected>-- pilih jabatan DT --</option>
                                @foreach ($jabatanDts as $jabatanDt)
                                    <option value="{{ $jabatanDt->id }}">{{ $jabatanDt->nama_jabatan_dt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="is_serdos" class="form-label required">Dosen Tersertifikasi?</label>
                            <select name="is_serdos" class="form-select form-select-solid" id="is_serdos">
                                <option disabled selected>-- pilih satu --</option>
                                <option value="ya">Ya</option>
                                <option value="tidak">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-none" id="no_sertifikat_serdos">
                            <label class="form-label">Nomor Sertifikat Serdos</label>
                            <input type="text" class="form-control form-control-solid" name="no_sertifikat_serdos">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-10">
                        <a href="{{ route_metronic('metronic.dosen') }}" class="btn btn-light-warning">Kembali</a>
                        <button type="submit" class="btn btn-primary btnSubmit">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).on('change','#is_serdos',function(){
        $('#no_sertifikat_serdos').toggleClass('d-none', $(this).val() !== 'ya');
    });

    $(document).on('submit','.form',function (event){
        event.preventDefault();
        $('.btnSubmit').prop('disabled', true).html('Menyimpan');
        $.ajax({
            url: $(this).attr('action'),
            type: $(this).attr('method'),
            typeData: 'JSON',
            data: new FormData(this),
            processData:false,
            contentType:false,
            success : function(res) {
                toastr.success(res.text, 'Yeay, Berhasil');
                setTimeout(function () {
                    window.location.href = '{{ route_metronic('metronic.dosen') }}';
                }, 500);
            },
            error:function(xhr){
                toastr.error(xhr.responseJSON.text, 'Ooopps, Ada Kesalahan');
                setTimeout(function() {
                    $('.btnSubmit').prop('disabled', false).html('Simpan Data');
                }, 500);
            }
        })
    });
</script>
@endpush
