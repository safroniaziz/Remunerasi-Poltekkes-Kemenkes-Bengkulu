<div class="modal fade" id="modal_edit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-500px">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action="{{ route_metronic('kelompok_rubrik.update') }}" method="POST" class="form-ajax">
                {{ csrf_field() }} {{ method_field('PATCH') }}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">Edit Kelompok Rubrik</h2>
                        <div class="text-muted fw-semibold fs-6">Perbarui data kelompok rubrik di bawah ini.</div>
                    </div>
                    <input type="hidden" name="kelompok_rubrik_id_edit" id="kelompok_rubrik_id_edit">
                    <div class="fv-row mb-7">
                        <label class="required fw-semibold fs-6 mb-2">Nama Kelompok Rubrik</label>
                        <input type="text" class="form-control form-control-solid" id="nama_kelompok_rubrik_edit" name="nama_kelompok_rubrik_edit" placeholder="Masukkan nama kelompok rubrik" />
                    </div>
                    <div class="text-center">
                        <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btnSubmit">
                            <span class="indicator-label">
                                <i class="ki-duotone ki-check fs-3"></i>Update Data
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
