@extends('layouts.metronic.app')
@section('subTitle','Data Jabatan Fungsional')
@section('page','Data Jabatan Fungsional')
@section('subPage','Edit Data Jabatan Fungsional')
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
                    <h3 class="fw-bold text-gray-900 m-0">Form Edit Data Jabatan Fungsional</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('jabatan_fungsional.update', [$jabatanfungsional->slug]) }}" method="POST" class="form-ajax">
                    {{ csrf_field() }} {{ method_field('PATCH') }}
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="nip" class="form-label required">Pilih NIP</label>
                            <select name="nip" id="nip" class="form-select form-select-solid @error('nip') is-invalid @enderror">
                                <option selected>-- Pilih NIP --</option>
                                @foreach ($dosens as $dosen)
                                    <option @if ($jabatanfungsional->nip == $dosen->nip) selected @endif value="{{ $dosen->nip }}">{{ $dosen->nama }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('nip'))
                                <div class="text-danger fs-7 mt-1">{{ $errors->first('nip') }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label for="nama_jabatan_fungsional" class="form-label required">Nama Jabatan Fungsional</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatanfungsional->nama_jabatan_fungsional }}" id="nama_jabatan_fungsional" name="nama_jabatan_fungsional">
                        </div>
                        <div class="col-md-6">
                            <label for="tmt_jabatan_fungsional" class="form-label required">TMT Jabatan Fungsional</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $jabatanfungsional->tmt_jabatan_fungsional }}" id="tmt_jabatan_fungsional" name="tmt_jabatan_fungsional">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-3 mt-10">
                        <a href="{{ route_metronic('jabatan_fungsional') }}" class="btn btn-light-warning">Kembali</a>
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
