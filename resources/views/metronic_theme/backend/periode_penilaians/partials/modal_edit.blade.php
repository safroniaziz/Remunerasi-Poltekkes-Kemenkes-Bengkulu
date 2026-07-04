<div class="modal fade" id="modal_edit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-750px">
        <div class="modal-content rounded">
            <div class="modal-header pb-0 border-0 justify-content-end">
                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
            </div>
            <form action="{{ route_metronic('periode_penilaian.update') }}" method="POST" class="form-ajax">
                {{ csrf_field() }} {{ method_field('PATCH') }}
                <div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
                    <div class="text-center mb-10">
                        <h2 class="mb-3 fw-bold">Edit Periode Penilaian</h2>
                    </div>
                    <input type="hidden" name="periode_id_edit" id="periode_id_edit">
                        <div class="fv-row mb-7" >
                            <label for="nama" class="fw-semibold fs-6 mb-2">Nama Periode Penilaian</label>
                            <input type="text" class="form-control form-control-solid" id="nama_periode_edit" name="nama_periode_edit" >
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Semester</label>
                            <select name="semester_edit" class="form-control form-control-solid" id="semester_edit">
                                <option disabled selected>-- pilih semester --</option>
                                <option value="1">Semester 1</option>
                                <option value="2">Semester 2</option>
                            </select>
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Tahun Ajaran</label>
                            <input type="text" class="form-control form-control-solid" id="tahun_ajaran_edit" name="tahun_ajaran_edit" >
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Bulan</label>
                            <select name="bulan_edit" class="form-control form-control-solid" id="bulan_edit">
                                <option disabled selected>-- pilih bulan--</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                        </div>

                        <div class="fv-row mb-7" >
                            <label for="nip" class="fw-semibold fs-6 mb-2">Bulan Pembayaran</label>
                            <select name="bulan_pembayaran_edit" class="form-control form-control-solid" id="bulan_pembayaran_edit">
                                <option disabled selected>-- pilih bulan pembayaran--</option>
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8">Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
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
