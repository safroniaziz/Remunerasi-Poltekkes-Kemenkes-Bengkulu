<div class="modal fade" id="modal_edit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action="{{ route_metronic('manajemen_data_verifikator.update') }}" method="POST" class="form-ajax">
                {{ csrf_field() }} {{ method_field('PATCH') }}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">Edit Verifikator</h2>
                    </div>
                    <input type="hidden" name="verifikator_id" id="verifikator_id_edit">
                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Nama</label>
                            <input type="text" class="form-control form-control-solid" id="nama_user_edit" name="nama_user" >
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Jurusan</label>
                            <select name="kodefak" class="form-control form-control-solid" id="kodefak_edit">
                                <option disabled selected>-- pilih Jurusan --</option>
                                @foreach ($fakultases as $fakultas)
                                    <option value="{{ $fakultas->kodefak }}">{{ $fakultas->nmfak }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Email</label>
                            <input type="text" class="form-control form-control-solid" name="email" id="email_edit">
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Status Verifikator</label>
                            <select name="is_active" class="form-control form-control-solid" id="is_active_edit">
                                <option disabled selected>-- pilih status --</option>
                                <option value="1">Aktif</option>
                                <option value="0">Tidak Aktif</option>
                            </select>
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
