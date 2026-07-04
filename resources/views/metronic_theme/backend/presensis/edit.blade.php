@extends('layouts.metronic.app')
@section('subTitle','Data Presensi')
@section('page','Data Presensi')
@section('subPage','Edit Data Presensi')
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
                    <h3 class="fw-bold text-gray-900 m-0">Form Edit Data Presensi</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('presensi.update', [$presensi->id]) }}" method="POST" class="form-ajax">
                    {{ csrf_field() }} {{ method_field('PATCH') }}
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="periode_id" class="form-label required">Pilih Periode</label>
                            <select name="periode_id" id="periode_id" class="form-select form-select-solid @error('periode_id') is-invalid @enderror">
                                <option selected>-- Pilih Periode --</option>
                                @foreach ($periodes as $periode)
                                    <option @if ($presensi->periode_id == $periode->id) selected @endif value="{{ $periode->id }}">{{ $periode->nama_periode }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('periode_id'))
                                <div class="text-danger fs-7 mt-1">{{ $errors->first('periode_id') }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label for="nip" class="form-label required">Pilih NIP</label>
                            <select name="nip" id="nip" class="form-select form-select-solid @error('nip') is-invalid @enderror">
                                <option selected>-- Pilih NIP --</option>
                                @foreach ($dosens as $dosen)
                                    <option @if ($presensi->nip == $dosen->nip) selected @endif value="{{ $dosen->nip }}">{{ $dosen->nama }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('nip'))
                                <div class="text-danger fs-7 mt-1">{{ $errors->first('nip') }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label for="nama_presensi" class="form-label">Nama Presensi</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $presensi->nama_presensi }}" id="nama_presensi" name="nama_presensi">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-3 mt-10">
                        <a href="{{ route_metronic('presensi') }}" class="btn btn-light-warning">Kembali</a>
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
