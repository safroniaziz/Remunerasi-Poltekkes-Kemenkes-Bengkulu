<div class="modal fade" id="modal_add" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-750px">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action="{{ route_metronic('pengumuman.store') }}" method="POST" class="form-ajax">
                {{ csrf_field() }} {{ method_field('POST') }}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">Tambah Pengumuman</h2>
                    </div>
                    <div class="fv-row mb-7" >
                            <label for="nama" class="fw-semibold fs-6 mb-2">Judul Pengumuman</label>
                            <input type="text" class="form-control form-control-solid" id="judul_pengumuman" name="judul_pengumuman" >
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nama" class="fw-semibold fs-6 mb-2">Isi Pengumuman</label>
                            <textarea name="isi_pengumuman" class="form-control editor form-control-solid"></textarea>
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Tanggal Pengumuman</label>
                            <input type="date" class="form-control form-control-solid" id="tanggal_pengumuman" name="tanggal_pengumuman" >
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="file" class="fw-semibold fs-6 mb-2">Tanggal Pengumuman</label>
                            <input type="file" class="form-control form-control-solid" id="file_pengumuman" name="file_pengumuman" >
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
