@extends('layouts.metronic.app')

@section('title', 'Edit Data Dosen')
@section('menu', 'Edit Data Dosen')
@section('breadcrumb', 'Edit Data Dosen')

@section('sidebar')
    @include('layouts.metronic.partials.sidebar')
@endsection

@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card card-flush">
            <div class="card-header pt-7">
                <div class="card-title">
                    <h3 class="fw-bold text-gray-900 m-0">Form Edit Data Dosen</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('metronic.dosen.update',[$pegawai->slug]) }}" method="POST" class="form">
                    {{ csrf_field() }} {{ method_field('PATCH') }}
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="nama" class="form-label required">Nama Lengkap Dosen</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pegawai->nama }}" id="nama" name="nama">
                        </div>
                        <div class="col-md-6">
                            <label for="nip" class="form-label required">NIP</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pegawai->nip }}" id="nip" name="nip">
                        </div>
                        <div class="col-md-6">
                            <label for="nidn" class="form-label required">NIDN</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pegawai->nidn }}" id="nidn" name="nidn">
                        </div>
                        <div class="col-md-6">
                            <label for="jurusan" class="form-label required">Jurusan</label>
                            <select name="jurusan" class="form-select form-select-solid" id="jurusan">
                                <option disabled selected>-- pilih jurusan --</option>
                                <option value="gizi" {{ $pegawai->jurusan == 'gizi' ? 'selected' : '' }}>Gizi</option>
                                <option value="kebidanan" {{ $pegawai->jurusan == 'kebidanan' ? 'selected' : '' }}>Kebidanan</option>
                                <option value="keperawatan" {{ $pegawai->jurusan == 'keperawatan' ? 'selected' : '' }}>Keperawatan</option>
                                <option value="analis_kesehatan" {{ $pegawai->jurusan == 'analis_kesehatan' ? 'selected' : '' }}>Analis Kesehatan</option>
                                <option value="promosi_kesehatan" {{ $pegawai->jurusan == 'promosi_kesehatan' ? 'selected' : '' }}>Promosi Kesehatan</option>
                                <option value="kesehatan_lingkungan" {{ $pegawai->jurusan == 'kesehatan_lingkungan' ? 'selected' : '' }}>Kesehatan Lingkungan</option>
                                <option value="farmasi" {{ $pegawai->jurusan == 'farmasi' ? 'selected' : '' }}>Farmasi</option>
                                <option value="sanitasi" {{ $pegawai->jurusan == 'sanitasi' ? 'selected' : '' }}>Sanitasi</option>
                                <option value="teknologi_laboratorium_medis" {{ $pegawai->jurusan == 'teknologi_laboratorium_medis' ? 'selected' : '' }}>Teknologi Laboratorium Medis</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="id_prodi_homebase" class="form-label required">Prodi Homebase</label>
                            <select name="id_prodi_homebase" class="form-select form-select-solid" id="id_prodi_homebase">
                                <option disabled selected>-- pilih prodi homebase --</option>
                                @foreach ($prodis as $prodi)
                                    <option value="{{ $prodi->id_prodi }}" {{ $prodi->id_prodi == $pegawai->id_prodi_homebase ? 'selected' : '' }}>{{ $prodi->nama_prodi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="jenis_kelamin" class="form-label required">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select form-select-solid" id="jenis_kelamin">
                                <option disabled selected>-- pilih jenis kelamin --</option>
                                <option value="L" {{ $pegawai->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="P" {{ $pegawai->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label required">E-mail</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pegawai->email }}" id="email" name="email">
                        </div>
                        <div class="col-md-6">
                            <label for="nomor_rekening" class="form-label required">Nomor Rekening</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pegawai->nomor_rekening }}" id="nomor_rekening" name="nomor_rekening">
                        </div>
                        <div class="col-md-6">
                            <label for="npwp" class="form-label required">NPWP</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pegawai->npwp }}" id="npwp" name="npwp">
                        </div>
                        <div class="col-md-6">
                            <label for="no_whatsapp" class="form-label required">Nomor WhatsApp</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pegawai->no_whatsapp }}" id="no_whatsapp" name="no_whatsapp">
                        </div>
                        <div class="col-md-6">
                            <label for="jabatan_dt_id" class="form-label">Jabatan DT</label>
                            <select name="jabatan_dt_id" id="jabatan_dt_id" class="form-select form-select-solid">
                                <option disabled selected>-- pilih jabatan DT --</option>
                                @foreach ($jabatanDts as $jabatanDt)
                                    <option value="{{ $jabatanDt->id }}" {{ $jabatanDt->id == $pegawai->jabatan_dt_id ? 'selected' : '' }}>{{ $jabatanDt->nama_jabatan_dt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="is_serdos" class="form-label required">Dosen Tersertifikasi?</label>
                            <select name="is_serdos" class="form-select form-select-solid" id="is_serdos">
                                <option disabled selected>-- pilih satu --</option>
                                <option value="ya" {{ $pegawai->is_serdos == 1 ? 'selected' : '' }}>Ya</option>
                                <option value="tidak" {{ $pegawai->is_serdos == 0 ? 'selected' : '' }}>Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-6 {{ $pegawai->is_serdos == 1 ? '' : 'd-none' }}" id="no_sertifikat_serdos">
                            <label class="form-label">Nomor Sertifikat Serdos</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pegawai->no_sertifikat_serdos }}" name="no_sertifikat_serdos">
                        </div>
                        <div class="col-md-6">
                            <label for="is_active" class="form-label required">Status Dosen</label>
                            <select name="is_active" class="form-select form-select-solid" id="is_active">
                                <option value="1" {{ $pegawai->is_active == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ $pegawai->is_active == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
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
