<div class="mb-8">
    <div class="d-flex align-items-center mb-4">
        <span class="badge badge-light-primary fs-7 fw-bold text-uppercase">Data Verifikator</span>
        <span class="separator flex-grow-1 border-gray-300 ms-3"></span>
    </div>
    <table class="table table-row-dashed table-row-gray-300 gy-3 fs-6 mb-0">
        <tbody>
            <tr><td class="text-gray-500 fw-semibold w-200px">Nama Verifikator</td><td class="text-gray-900 fw-bold">{{ $prodi->verifikator->nama }}</td></tr>
            <tr><td class="text-gray-500 fw-semibold">NIP Verifikator</td><td class="text-gray-800">{{ $prodi->verifikator->nip }}</td></tr>
            <tr><td class="text-gray-500 fw-semibold">Prodi Verifikator</td><td class="text-gray-800">{{ $prodi->verifikator->prodi ? $prodi->verifikator->prodi->nama_prodi : '-' }}</td></tr>
            <tr><td class="text-gray-500 fw-semibold">Fakultas Verifikator</td><td class="text-gray-800">{{ $prodi->verifikator->prodi && $prodi->verifikator->prodi->nmfak != null ? $prodi->verifikator->prodi->nmfak : '-' }}</td></tr>
        </tbody>
    </table>
</div>

<div class="mb-8">
    <div class="d-flex align-items-center mb-4">
        <span class="badge badge-light-info fs-7 fw-bold text-uppercase">Data Penanggung Jawab</span>
        <span class="separator flex-grow-1 border-gray-300 ms-3"></span>
    </div>
    <table class="table table-row-dashed table-row-gray-300 gy-3 fs-6 mb-0">
        <tbody>
            <tr><td class="text-gray-500 fw-semibold w-200px">Nama Penanggung Jawab</td><td class="text-gray-900 fw-bold">{{ $prodi->penanggungJawab->nama }}</td></tr>
            <tr><td class="text-gray-500 fw-semibold">NIP Penanggung Jawab</td><td class="text-gray-800">{{ $prodi->penanggungJawab->nip }}</td></tr>
            <tr><td class="text-gray-500 fw-semibold">Prodi Penanggung Jawab</td><td class="text-gray-800">{{ $prodi->penanggungJawab->prodi ? $prodi->penanggungJawab->prodi->nama_prodi : '-' }}</td></tr>
            <tr><td class="text-gray-500 fw-semibold">Fakultas Penanggung Jawab</td><td class="text-gray-800">{{ $prodi->penanggungJawab->prodi && $prodi->penanggungJawab->prodi->nmfak != null ? $prodi->penanggungJawab->prodi->nmfak : '-' }}</td></tr>
        </tbody>
    </table>
</div>

<form action="{{ route_metronic('prodi.verifikator_store',[$prodi->id_prodi]) }}" method="POST" class="form-ajax">
    @csrf @method('PATCH')
    <div class="mb-6">
        <label class="required fw-semibold fs-6 mb-2">Ubah Verifikator</label>
        <select name="verifikator_nip" data-control="select2" data-placeholder="-- pilih verifikator --" class="form-select form-select-solid">
            <option></option>
            @foreach ($verifikators as $verifikator)
                <option value="{{ $verifikator->nip }}" {{ $prodi->verifikator_nip == $verifikator->nip ? 'selected' : '' }}>{{ $verifikator->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-8">
        <label class="required fw-semibold fs-6 mb-2">Ubah Penanggung Jawab</label>
        <select name="penanggung_jawab_nip" data-control="select2" data-placeholder="-- pilih penanggung jawab --" class="form-select form-select-solid">
            <option></option>
            @foreach ($verifikators as $verifikator)
                <option value="{{ $verifikator->nip }}" {{ $prodi->penanggung_jawab_nip == $verifikator->nip ? 'selected' : '' }}>{{ $verifikator->nama }}</option>
            @endforeach
        </select>
    </div>
    <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary btnSubmit">
            <i class="ki-duotone ki-check-circle fs-4"><span class="path1"></span><span class="path2"></span></i>Perbarui
        </button>
    </div>
</form>
