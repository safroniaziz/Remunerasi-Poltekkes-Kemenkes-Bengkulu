<div class="modal fade" id="modal_edit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action="{{ route_metronic('dosen.riwayat_jabatan_fungsional.update') }}" method="POST" class="form-ajax">
                {{ csrf_field() }} {{ method_field('PATCH') }}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">Edit Periode Penilaian</h2>
                    </div>
                    <input type="hidden" name="jabatan_fungsional_id" id="jabatan_fungsional_id">
                        <div class="form-group col-md-6" >
                            <label for="exampleInputEmail1">Pilih NIP Terlebih Dahulu</label>
                            <select name="nip" id="nip"  class="form-control @error('nip') is-invalid @enderror form-control-solid">
                                <option  selected>-- pilih NIP --</option>

                            </select>
                            <div>
                                @if ($errors->has('nip'))
                                    <small class="form-text text-danger">{{ $errors->first('nip') }}</small>
                                @endif
                            </div>
                        </div>

                        <div class="form-group col-md-6" >
                            <label for="nama" class="fw-semibold fs-6 mb-2">Nama Jabatan Fungsional</label>
                            <input type="text" class="form-control form-control-solid" id="nama_jabatan_fungsional" name="nama_jabatan_fungsional" >
                        </div>

                        <div class="form-group col-md-6" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">TMT Jabatan Fungsional</label>
                            <input type="text" class="form-control form-control-solid" id="tmt_jabatan_fungsional" name="tmt_jabatan_fungsional" >
                        </div>
                    <div class="text-center mt-8">
                        <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btnSubmit">
                            <span class="indicator-label"><i class="ki-duotone ki-check fs-3"></i>Update Data</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
