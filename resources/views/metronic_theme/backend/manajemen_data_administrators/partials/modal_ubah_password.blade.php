<div class="modal fade" id="modal_password" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action=" {{ route_metronic('manajemen_data_administrator.ubahPassword') }} " method="POST" class="form-ajax">
                {{ csrf_field() }} {{ method_field('PATCH') }}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">Ubah Password</h2>
                    </div>
                    <input type="hidden" name="id" id="id_password">
                    <div class="form-group">
                        <label for="exampleInputEmail1">Password Login</label>
                        <input type="password" name="password" id="password" class="form-control form-control-solid" placeholder="********">
                    </div>

                    <div class="form-group">
                        <label for="exampleInputEmail1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"  class="form-control form-control-solid" placeholder="********">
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
