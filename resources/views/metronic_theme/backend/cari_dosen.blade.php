@extends('layouts.metronic.app')
@section('subTitle','Dashboard')
@section('page','Dashboard')
@push('styles')
    <link href="{{ asset('assets/select2/dist/css/select2.css') }}" rel="stylesheet" type="text/css" />
@endpush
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
        <div class="card card-flush mb-5">
            <div class="card-header pt-7">
                <div class="card-title">
                    <h3 class="fw-bold text-gray-900 m-0">
                        <i class="ki-duotone ki-home-2 fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span></i>
                        Silahkan Ketik Nama/Nip Dosen
                    </h3>
                </div>
            </div>
            <div class="card-body pt-5">
                <form action="{{ route_metronic('cari_dosen.post') }}" method="POST" id="form-cari-dosen">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="mb-5">
                        <label class="form-label">Ketik Nama/Nip Dosen</label>
                        <input type="hidden" name="dosen" id="dosen">
                        <select name="dosen_nip" class="form-select form-select-solid selectDosen" id="dosen_nip" style="width: 100%">
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="ki-duotone ki-magnifier fs-5"><span class="path1"></span><span class="path2"></span></i>Pilih Dosen
                    </button>
                </form>
            </div>
        </div>

        @if (!empty($dosen))
            <div class="card card-flush">
                <div class="card-header pt-7">
                    <div class="card-title">
                        <h3 class="fw-bold text-gray-900 m-0">
                            <i class="ki-duotone ki-chart-simple fs-2 text-primary me-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                            Informasi Dosen Yang Dipilih
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-5">
                    <table class="table table-row-dashed table-row-gray-300 gy-4 fs-6">
                        <tbody>
                            <tr>
                                <td class="text-gray-500 fw-semibold w-175px">Nama Dosen</td>
                                <td class="text-gray-900 fw-bold">{{ $dosen->nama }}</td>
                            </tr>
                            <tr>
                                <td class="text-gray-500 fw-semibold">NIP</td>
                                <td class="text-gray-800">{{ $dosen->nip }}</td>
                            </tr>
                            <tr>
                                <td class="text-gray-500 fw-semibold">Email</td>
                                <td class="text-gray-800">{{ $dosen->email }}</td>
                            </tr>
                            <tr>
                                <td class="text-gray-500 fw-semibold">Jenis Kelamin</td>
                                <td>
                                    @if ($dosen->jenis_kelamin == "L")
                                        <span class="badge badge-light-primary">Laki-Laki</span>
                                    @else
                                        <span class="badge badge-light-warning">Perempuan</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray-500 fw-semibold">Status Dosen</td>
                                <td>
                                    @if ($dosen->is_active == 1)
                                        <span class="badge badge-light-success">
                                            <i class="ki-duotone ki-check-circle fs-6 me-1"><span class="path1"></span><span class="path2"></span></i>Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-light-danger">
                                            <i class="ki-duotone ki-cross-circle fs-6 me-1"><span class="path1"></span><span class="path2"></span></i>Tidak Aktif
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray-500 fw-semibold">Jabatan DT</td>
                                <td>
                                    @if ($dosen->jabatan_dt_id != null)
                                        {{ $dosen->jabatanDt->nama_jabatan_dt }}
                                    @else
                                        <span class="text-danger">tidak ada jabatan dt</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="text-gray-500 fw-semibold">NIDN</td>
                                <td class="text-gray-800">{{ $dosen->nidn }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/select2/dist/js/select2.full.js') }}" type="text/javascript"></script>
    <script>
        $(".selectDosen").select2({
            minimumInputLength: 3,
            allowClear: true,
            placeholder: 'Masukan Nama/Nip Dosen',
            ajax: {
                type: 'get',
                dataType: 'json',
                url: '{{ route_metronic("cari_dosen.get_data_dosen") }}',
                data: function(params) {
                    return { keyword: params.term }
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return { text: item.nama, id: item.nip }
                        })
                    };
                },
            },
        });

        $('#dosen_nip').on('select2:select', function (e) {
            $("#dosen").val(e.params.data.text);
        });
    </script>
@endpush
