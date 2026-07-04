@extends('layouts.metronic.app')
@section('subTitle','Data Jabatan DS')
@section('page','Data Jabatan DS')
@section('subPage','Edit Data Jabatan DS')
@section('login_as')
    Selamat Datang,
@endsection
@section('user-login2')
    {{ Auth::user()->nama_user }}
@endsection
@section('sidebar')
    @include('layouts.metronic.partials.sidebar')
@endsection
@section('content')
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card card-flush">
            <div class="card-header pt-7">
                <div class="card-title">
                    <h3 class="fw-bold text-gray-900 m-0">Form Edit Data Jabatan DS</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('jabatan_ds.update', [$jabatands->slug]) }}" method="POST" class="form-ajax">
                    {{ csrf_field() }} {{ method_field('PATCH') }}
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="nama_jabatan_ds" class="form-label required">Nama Jabatan DS</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatands->nama_jabatan_ds }}" id="nama_jabatan_ds" name="nama_jabatan_ds">
                        </div>
                        <div class="col-md-6">
                            <label for="grade" class="form-label required">Grade</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatands->grade }}" id="grade" name="grade">
                        </div>
                        <div class="col-md-6">
                            <label for="harga_point_ds" class="form-label required">Harga Point DS</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatands->harga_point_ds }}" id="harga_point_ds" name="harga_point_ds">
                        </div>
                        <div class="col-md-6">
                            <label for="gaji_blu" class="form-label required">Gaji BLU</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatands->gaji_blu }}" id="gaji_blu" name="gaji_blu">
                        </div>
                        <div class="col-md-6">
                            <label for="pir" class="form-label required">PIR</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatands->pir }}" id="pir" name="pir">
                        </div>
                        <div class="col-md-6">
                            <label for="maksimum_kelebihan_poin" class="form-label">Maksimum Kelebihan Poin</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatands->maksimum_kelebihan_poin }}" id="maksimum_kelebihan_poin" name="maksimum_kelebihan_poin" placeholder="cth: 10">
                        </div>
                        <div class="col-md-6">
                            <label for="job_value" class="form-label">Job Value</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatands->job_value }}" id="job_value" name="job_value" placeholder="cth: 5000000">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-3 mt-10">
                        <a href="{{ route_metronic('jabatan_ds') }}" class="btn btn-light-warning">Kembali</a>
                        <button type="submit" class="btn btn-primary btnSubmit">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @include('layouts.metronic.partials.crud-scripts')
@endpush
