<form action="{{ route_metronic('prodi.verifikator_store',[$prodi->id_prodi]) }}" method="POST" class="form-ajax">
    @csrf @method('PATCH')
    <div class="mb-6">
        <label class="required fw-semibold fs-6 mb-2">Pilih Verifikator</label>
        <select name="verifikator_nip" data-control="select2" data-placeholder="-- pilih verifikator --" class="form-select form-select-solid">
            <option></option>
            @foreach ($verifikators as $verifikator)
                <option value="{{ $verifikator->nip }}">{{ $verifikator->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-8">
        <label class="required fw-semibold fs-6 mb-2">Pilih Penanggung Jawab</label>
        <select name="penanggung_jawab_nip" data-control="select2" data-placeholder="-- pilih penanggung jawab --" class="form-select form-select-solid">
            <option></option>
            @foreach ($verifikators as $verifikator)
                <option value="{{ $verifikator->nip }}">{{ $verifikator->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="d-flex gap-3">
        <button type="reset" class="btn btn-light-danger">
            <i class="ki-duotone ki-arrows-circle fs-4"><span class="path1"></span><span class="path2"></span></i>Reset
        </button>
        <button type="submit" class="btn btn-primary btnSubmit">
            <i class="ki-duotone ki-check-circle fs-4"><span class="path1"></span><span class="path2"></span></i>Simpan
        </button>
    </div>
</form>
