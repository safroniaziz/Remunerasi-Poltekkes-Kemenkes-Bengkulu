@extends('layouts.metronic.app')
@section('subTitle','Data Pangkat Golongan')
@section('page','Data Pangkat Golongan')
@section('subPage','Edit Data Pangkat Golongan')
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
                    <h3 class="fw-bold text-gray-900 m-0">Form Edit Data Pangkat Golongan</h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('pangkat_golongan.update', [$pangkatgolongan->slug]) }}" method="POST" class="form-ajax">
                    {{ csrf_field() }} {{ method_field('PATCH') }}
                    <div class="row g-5">
                        <div class="col-md-6">
                            <label for="nip" class="form-label required">Pilih NIP</label>
                            <select name="nip" id="nip" class="form-select form-select-solid @error('nip') is-invalid @enderror">
                                <option selected>-- Pilih NIP --</option>
                                @foreach ($dosens as $dosen)
                                    <option @if ($pangkatgolongan->nip == $dosen->nip) selected @endif value="{{ $dosen->nip }}">{{ $dosen->nama }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('nip'))
                                <div class="text-danger fs-7 mt-1">{{ $errors->first('nip') }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label for="nama_pangkat" class="form-label required">Nama Pangkat</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pangkatgolongan->nama_pangkat }}" id="nama_pangkat" name="nama_pangkat">
                        </div>
                        <div class="col-md-6">
                            <label for="golongan" class="form-label required">Golongan</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pangkatgolongan->golongan }}" id="golongan" name="golongan">
                        </div>
                        <div class="col-md-6">
                            <label for="tmt_pangkat_golongan" class="form-label required">TMT Pangkat Golongan</label>
                            <input type="text" class="form-control form-control-solid" value="{{ $pangkatgolongan->tmt_pangkat_golongan }}" id="tmt_pangkat_golongan" name="tmt_pangkat_golongan">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-3 mt-10">
                        <a href="{{ route_metronic('pangkat_golongan') }}" class="btn btn-light-warning">Kembali</a>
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
