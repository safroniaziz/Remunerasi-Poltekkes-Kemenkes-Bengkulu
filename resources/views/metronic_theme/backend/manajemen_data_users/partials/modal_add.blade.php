<div class="modal fade" id="modal_add" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action="{{ route_metronic('manajemen_data_user.store') }}" method="POST" class="form-ajax">
                {{ csrf_field() }} {{ method_field('POST') }}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">Tambah User</h2>
                    </div>
                    <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Nama</label>
                            <input type="text" class="form-control form-control-solid" id="nama_user" name="nama_user" >
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Jurusan</label>
                            <select name="level_jurusan" class="form-control form-control-solid" id="level_jurusan">
                                <option disabled selected>-- pilih Jurusan --</option>
                                <option value="gizi">Gizi</option>
                                <option value="kebidanan">Kebidanan</option>
                                <option value="keperawatan">Keperawatan</option>
                                <option value="analis_kesehatan">Analis Kesehatan</option>
                                <option value="promosi_kesehatan">Promosi Kesehatan</option>
                                <option value="kesehatan_lingkungan">Kesehatan Lingkungan</option>
                            </select>
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Email</label>
                            <input type="text" class="form-control form-control-solid" id="email" name="email">
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Password</label>
                            <input type="text" class="form-control form-control-solid" id="password" name="password">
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
