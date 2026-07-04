@extends('layouts.metronic.app')
@section('subTitle','Data Rubrik 14 Karya Inovasi')
@section('page','Data Rubrik 14 Karya Inovasi')
@section('subPage','Semua Data')
@section('sidebar')
    @include('layouts.metronic.partials.sidebar_dosen')
@endsection
@section('login_as')
    Halaman Dosen
@endsection
@section('user-login2')
    @if (isset($_SESSION['data']['namatitle']))
        {{ $_SESSION['data']['nama'] }}
    @endif
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12">
            <section class="panel" style="margin-bottom:20px;">
                <header class="bg-primary" style="color: #ffffff;background-color: #3c8dbc;border-color: #fff000;border-image: none;border-style: solid solid none;border-width: 4px 0px 0;border-radius: 0;font-size: 14px;font-weight: 700;padding: 15px;">
                    <i class="fa fa-users"></i>&nbsp; Manajemen Data Rubrik 14 Karya Inovasi
                </header>
                <div class="panel-body" style="border-top: 1px solid #eee; padding:15px; background:white;">
                    <div class="row" style="margin-right:-15px; margin-left:-15px;">
                        <div class="col-md-12">
                            @if ($message = Session::get('success'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>Berhasil :</strong>{{ $message }}
                                </div>
                                @elseif ($message = Session::get('error'))
                                    <div class="alert alert-danger alert-block">
                                        <button type="button" class="close" data-dismiss="alert">×</button>
                                        <strong>Gagal :</strong>{{ $message }}
                                    </div>
                                    @else
                            @endif
                        </div>
                        <div class="col-md-12">
                            <div style="margin-bottom: 10px !important;">
                                <button type="button" class="btn btn-primary btn-sm btn-flat" data-toggle="modal" data-target="#modal-default">
                                    <i class="fa fa-plus"></i>&nbsp; Tambah Rubrik 14
                                </button>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered" id="table" style="width:100%;">
                                <thead class="bg-primary">
                                    <tr>
                                        <th style=" vertical-align:middle">No</th>
                                        <th style="text-align:center; vertical-align:middle">NIP</th>
                                        <th style="text-align:center; vertical-align:middle">Nama Dosen</th>
                                        <th style="text-align:center; vertical-align:middle">Judul</th>
                                        <th style="text-align:center; vertical-align:middle">Status Penulis</th>
                                        <th style="text-align:center; vertical-align:middle">Jumlah Penulis</th>
                                        <th style="text-align:center; vertical-align:middle">Jenis</th>
                                        <th style="text-align:center; vertical-align:middle">Bukti Validasi Data</th>

                                        <th style="text-align:center; vertical-align:middle">Status Data</th>
                                        <th style="text-align:center; vertical-align:middle">Status Verifikasi</th>
                                        {{--  <th style="text-align:center; vertical-align:middle">Point</th>  --}}
                                        <th style="text-align:center; vertical-align:middle">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $no=1;
                                    @endphp
                                    @foreach ($r014karyainovasis as $index => $r014karyainovasi)
                                        <tr>
                                            <td>{{ $index+1 }}</td>
                                            <td class="text-center">{{ $r014karyainovasi->nip }}</td>
                                            <td class="text-center">{{ $r014karyainovasi->pegawai->nama }}</td>
                                            <td class="text-center">{{ $r014karyainovasi->judul }}</td>
                                            <td class="text-center">{{ $r014karyainovasi->penulis_ke == "penulis_utama" ? 'Penulis Utama' : 'Penulis Anggota' }}</td>
                                            <td class="text-center">{{ $r014karyainovasi->jumlah_penulis }}</td>
                                            {{--  <td class="text-center" style="text-transform:capitalize">{{ $r014karyainovasi->jenis }}</td>  --}}
                                            <td class="text-center">
                                                @if ($r014karyainovasi->jenis == 'menghasilkan_pendapatan_blu')
                                                   <small class="label label-danger">Menghasilkan Pendapatan BLU</small>
                                                @elseif($r014karyainovasi->jenis == 'paten_yang_belum_dikonversi')
                                                   <small class="label label-success">Paten Yang Belum Dikonversi</small>
                                                @elseif($r014karyainovasi->jenis == 'paten_sederhana')
                                                   <small class="label label-success">Paten Sederhana</small>
                                                @else
                                                   <small class="label label-success">HKI</small>
                                                @endif
                                            </td>
                                            <td>{{ $r014karyainovasi->keterangan }}</td>

                                            <td class="text-center">
                                                @if ($r014karyainovasi->is_bkd == 1)
                                                    <small class="label label-danger">BKD</small>
                                                @else
                                                    <small class="label label-success">Non BKD</small>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($r014karyainovasi->is_verified == 1)
                                                    <small class="label label-success">Terverifikasi</small>
                                                @else
                                                    <small class="label label-danger">Belum Verifikasi</small>
                                                @endif
                                            </td>
                                                {{--  <td class="text-center">{{ $r014karyainovasi->point }}</td>  --}}
                                            <td>
                                                <table>
                                                    <tr>
                                                        <td>
                                                            <a onclick="editr014karyainovasi({{ $r014karyainovasi->id }})" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-edit"></i>&nbsp; Edit</a>
                                                        </td>
                                                        <td>
                                                            <form action="{{ route_metronic('dosen.r_014_karya_inovasi.delete',[$r014karyainovasi->id]) }}" method="POST" id="form-hapus">
                                                                {{ csrf_field() }} {{ method_field('DELETE') }}

                                                                <button type="submit" class="btn btn-danger btn-sm btn-flat show_confirm"><i class="fa fa-trash"></i>&nbsp; Hapus</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                </table>
                                           </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @include('backend/dosen/rubriks/r_014_karya_inovasis.partials.modal_add')
                    </div>
                    @include('backend/dosen/rubriks/r_014_karya_inovasis.partials.modal_edit')
                </div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#table').DataTable({
                responsive : true,
            });
        } );

        $(document).on('submit','#form-hapus',function (event){
            event.preventDefault();
            $("#btnSubmit"). attr("disabled", true);
            $.ajax({
                url: $(this).attr('action'),
                type: $(this).attr('method'),
                dataType: "JSON", // Perbaiki typo di "typeData" menjadi "dataType"
                data: new FormData(this),
                processData:false,
                contentType:false,
                success : function(res) {
                    toastr.success(res.text, 'Yeay, Berhasil');
                    setTimeout(function () {
                        window.location.href=res.url;
                    } , 500);
                },
                error:function(xhr){
                    toastr.error(xhr.responseJSON.text, 'Ooopps, Ada Kesalahan');
                },
            })
        });

        function editr014karyainovasi(id){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            url = "{{ url('dosen/r_014_karya_inovasi').'/' }}"+id+'/edit';
            $.ajax({
                url : url,
                type : 'GET',
                success : function(data){
                    $('#modalEdit').modal('show');
                    $('#r014karyainovasi_id_edit').val(data.id);
                    $('#periode_id_edit').val(data.periode_id);
                    $('#judul_edit').val(data.judul);
                    $('#penulis_ke_edit').val(data.penulis_ke);
                    $('#jumlah_penulis_edit').val(data.jumlah_penulis);
                    $('#jenis_edit').val(data.jenis);
                    $('#is_bkd_edit').val(data.is_bkd);
                    $('#keterangan_edit').val(data.keterangan);
                },
                error:function(){
                    $('#gagal').show(100);
                }
            });
            return false;
        }

        $('.show_confirm').click(function(event) {
            var form =  $(this).closest("form");
            var name = $(this).data("name");
            event.preventDefault();
            swal({
                title: `Apakah Anda Yakin?`,
                text: "Harap untuk memeriksa kembali sebelum menghapus data.",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                form.submit();
                }
            });
        });
    </script>
@endpush

@push('scripts')
    <script>
        $(document).on('submit','.form',function (event){
            event.preventDefault();
            $(".btnSubmit"). attr("disabled", true);
            $('.btnSubmit').html('<i class="fa fa-check-circle"></i>&nbsp; Menyimpan');  // Mengembalikan teks tombol
            $.ajax({
                url: $(this).attr('action'),
                type: $(this).attr('method'),
                typeData: "JSON",
                data: new FormData(this),
                processData:false,
                contentType:false,
                success : function(res) {
                    $(".btnSubmit"). attr("disabled", true);
                    toastr.success(res.text, 'Yeay, Berhasil');
                    setTimeout(function () {
                        window.location.href=res.url;
                    } , 500);
                },
                error:function(xhr){
                    toastr.error(xhr.responseJSON.text, 'Ooopps, Ada Kesalahan');
                    setTimeout(function() {
                        $(".btnSubmit").prop('disabled', false);  // Mengaktifkan tombol kembali
                        $(".btnSubmit").html('<i class="fa fa-check-circle"></i>&nbsp; Simpan Data');  // Mengembalikan teks tombol
                    }, 500); // Waktu dalam milidetik (2000 ms = 2 detik)
                }
            })
        });
    </script>
@endpush
