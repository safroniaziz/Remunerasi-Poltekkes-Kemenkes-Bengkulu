@extends('layouts.metronic.app')
@section('subTitle','Data Nilai EWMP')
@section('page','Data Nilai EWMP')
@section('subPage','Edit Data Nilai EWMP')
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
                    <h3 class="fw-bold text-gray-900 m-0">Form Edit Data Nilai EWMP</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('nilai_ewmp.update', [$nilaiewmp->id]) }}" method="POST" class="form-ajax">
                    {{ csrf_field() }} {{ method_field('PATCH') }}
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="kelompok_rubrik_id" class="form-label required">Pilih Kelompok Rubrik</label>
                            <select name="kelompok_rubrik_id" id="kelompok_rubrik_id" class="form-select form-select-solid @error('kelompok_rubrik_id') is-invalid @enderror">
                                <option selected>-- Pilih Kelompok Rubrik --</option>
                                @foreach ($kelompokrubriks as $kelompokrubrik)
                                    <option @if ($nilaiewmp->kelompok_rubrik_id == $kelompokrubrik->id) selected @endif value="{{ $kelompokrubrik->id }}">{{ $kelompokrubrik->nama_kelompok_rubrik }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('kelompok_rubrik_id'))
                                <div class="text-danger fs-7 mt-1">{{ $errors->first('kelompok_rubrik_id') }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label for="nama_rubrik" class="form-label required">Nama Rubrik</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $nilaiewmp->nama_rubrik }}" id="nama_rubrik" name="nama_rubrik">
                        </div>
                        <div class="col-md-6">
                            <label for="nama_tabel_rubrik" class="form-label required">Nama Tabel Rubrik</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $nilaiewmp->nama_tabel_rubrik }}" id="nama_tabel_rubrik" name="nama_tabel_rubrik">
                        </div>
                        <div class="col-md-6">
                            <label for="ewmp" class="form-label required">Nilai EWMP</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $nilaiewmp->ewmp }}" id="ewmp" name="ewmp">
                        </div>
                        <div class="col-md-6">
                            <label for="maksimum_poin" class="form-label">Maksimum Poin</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $nilaiewmp->maksimum_poin }}" id="maksimum_poin" name="maksimum_poin" placeholder="cth: 12 (kosongkan bila tanpa batas)">
                            <div class="form-text">Batas maksimum poin kinerja yang dapat diperoleh setiap dosen pada rubrik ini.</div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-3 mt-10">
                        <a href="{{ route_metronic('nilai_ewmp') }}" class="btn btn-light-warning">Kembali</a>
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
