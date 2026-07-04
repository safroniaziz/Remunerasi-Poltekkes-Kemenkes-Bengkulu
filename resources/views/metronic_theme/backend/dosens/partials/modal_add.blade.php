<div class="modal fade" id="modal_add" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action="{{ route_metronic('dosen.riwayat_jabatan_fungsional.store',[$pegawai->slug]) }}" method="POST" class="form-ajax">
                {{ csrf_field() }} {{ method_field('POST') }}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">Tambah Riwayat Jabatan Fungsional</h2>
                    </div>
                    <div class="fv-row mb-7" >
                            <label for="exampleInputEmail1">Nip Dosen</label>
                            <input type="text" class="form-control form-control-solid" id="nip" name="nip" value="{{ $pegawai->nip }}" disabled>
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="exampleInputEmail1">Nama Dosen</label>
                            <input type="text" class="form-control form-control-solid" id="nama" name="nama" value="{{ $pegawai->nama }}" disabled>
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nama_jabatan_fungsional" class="fw-semibold fs-6 mb-2">Nama Jabatan Fungsional</label>
                            <select name="nama_jabatan_fungsional" id="nama_jabatan_fungsional" class="form-control @error('nama_jabatan_fungsional') is-invalid @enderror form-control-solid">
                                <option disabled selected>-- Pilih Jabatan --</option>
                                @foreach ($jabatans as $jabatan)
                                    <option value="{{ $jabatan->id }}">{{ $jabatan->nama_jabatan_ds }}</option>
                                @endforeach
                            </select>
                            <div>
                                @if ($errors->has('nip'))
                                    <small class="form-text text-danger">{{ $errors->first('nip') }}</small>
                                @endif
                            </div>
                        </div>

                        <div class="fv-row mb-7" >
                            <label>TMT Jabatan Fungsional</label>
                            <div class="input-group date">
                                <div class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                                </div>
                                <input type="text" value="{{ old('tmt_jabatan_fungsional') }}" name="tmt_jabatan_fungsional" id="tmt_jabatan_fungsional" class="form-control pull-right form-control-solid">
                            </div>
                        </div>
                    <div class="text-center mt-8">
                        <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btnSubmit">
                            <span class="indicator-label"><i class="ki-duotone ki-check fs-3"></i>Simpan Data</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
