@extends('layouts.metronic.app')
@section('subTitle','Data Jabatan DT')
@section('page','Data Jabatan DT')
@section('subPage','Edit Data Jabatan DT')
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
                    <h3 class="fw-bold text-gray-900 m-0">Form Edit Data Jabatan DT</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('jabatan_dt.update', [$jabatandt->slug]) }}" method="POST" class="form-ajax">
                    {{ csrf_field() }} {{ method_field('PATCH') }}
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="nama_jabatan_dt" class="form-label required">Nama Jabatan DT</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatandt->nama_jabatan_dt }}" id="nama_jabatan_dt" name="nama_jabatan_dt">
                        </div>
                        <div class="col-md-6">
                            <label for="grade" class="form-label required">Grade</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatandt->grade }}" id="grade" name="grade">
                        </div>
                        <div class="col-md-6">
                            <label for="harga_point_dt" class="form-label required">Harga Point DT</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatandt->harga_point_dt }}" id="harga_point_dt" name="harga_point_dt">
                        </div>
                        <div class="col-md-6">
                            <label for="gaji_blu" class="form-label required">Gaji BLU</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatandt->gaji_blu }}" id="gaji_blu" name="gaji_blu">
                        </div>
                        <div class="col-md-6">
                            <label for="pir" class="form-label required">PIR</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatandt->pir }}" id="pir" name="pir">
                        </div>
                        <div class="col-md-6">
                            <label for="maksimum_kelebihan_poin" class="form-label">Maksimum Kelebihan Poin</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatandt->maksimum_kelebihan_poin }}" id="maksimum_kelebihan_poin" name="maksimum_kelebihan_poin" placeholder="cth: 10">
                        </div>
                        <div class="col-md-6">
                            <label for="job_value" class="form-label">Job Value</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatandt->job_value }}" id="job_value" name="job_value" placeholder="cth: 5000000">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-3 mt-10">
                        <a href="{{ route_metronic('jabatan_dt') }}" class="btn btn-light-warning">Kembali</a>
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
