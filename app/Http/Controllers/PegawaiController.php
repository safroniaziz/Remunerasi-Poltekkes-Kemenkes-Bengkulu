<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Pegawai;
use App\Models\JabatanDs;
use App\Models\JabatanDt;
use App\Services\Siakad\SiakadClient;
use App\Services\Siakad\SiakadException;
use App\Services\Siakad\SiakadSyncLock;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PangkatGolongan;
use Illuminate\Validation\Rule;
use App\Models\RiwayatJabatanDt;
use App\Models\JabatanFungsional;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use App\Models\RiwayatJabatanFungsional;
use Illuminate\Support\Facades\Validator;
use Spatie\Activitylog\Traits\LogsActivity;


class PegawaiController extends Controller
{
    public function index(Request $request){
        if (!Gate::allows('read-pegawai')) {
            abort(403);
        }
        $nama = $request->query('nama');
        if (!empty($nama)) {
            $dosens = Pegawai::with(['jabatanFungsionals'])
                                ->where('nama','LIKE','%'.$nama.'%')
                                ->orWhere('nip','LIKE','%'.$nama.'%')
                                ->orderBy('nama','asc')->paginate(10);

        }else {
            $dosens = Pegawai::with(['jabatanFungsionals'])->orderBy('nama','asc')->paginate(10);
        }

        return view('backend/dosens.index',[
            'dosens'    =>  $dosens,
            'nama'    =>  $nama,
        ]);
    }

    /**
     * Mapping nama homebase (prodi) ke slug jurusan internal.
     * Case-insensitive, pakai substring match.
     */
    private const JURUSAN_MAP = [
        'promosi'     => 'promosi_kesehatan',
        'lingkungan'  => 'kesehatan_lingkungan',
        'keperawatan' => 'keperawatan',
        'kebidanan'   => 'kebidanan',
        'gizi'        => 'gizi',
        'analis'      => 'analis_kesehatan',
        'sanitasi'    => 'sanitasi',
        'farmasi'     => 'farmasi',
        'teknologi'   => 'teknologi_laboratorium_medis',
    ];

    private function mapHomebaseToJurusan(?string $homebase): ?string
    {
        if (empty($homebase)) {
            return null;
        }
        $homebase = strtolower($homebase);
        foreach (self::JURUSAN_MAP as $keyword => $jurusan) {
            if (str_contains($homebase, $keyword)) {
                return $jurusan;
            }
        }
        return null;
    }

    public function generateSiakad(SiakadClient $siakad){
        $lock = SiakadSyncLock::acquire('dosen');
        if (!$lock) {
            return redirect_metronic('dosen')->with([
                'message'    => 'Sinkronisasi sedang berjalan oleh user lain, coba beberapa saat lagi',
                'alert-type' => 'error',
            ]);
        }

        $totalSynced = 0;

        try {
            try {
                foreach ($siakad->iterateAllDosen(chunk: 30) as $batch) {
                    DB::transaction(function () use ($batch, &$totalSynced) {
                        foreach ($batch as $pegawaiData) {
                            $nama = $pegawaiData['nametitle'] ?? $pegawaiData['nama'] ?? '';
                            if (empty($pegawaiData['nodos']) || empty($nama)) {
                                return; // skip row invalid
                            }

                            Pegawai::updateOrCreate(
                                ['nip' => $pegawaiData['nodos']],
                                [
                                    'nip'               => $pegawaiData['nodos'],
                                    'nidn'              => $pegawaiData['nidn'] ?? null,
                                    'nama'              => $nama,
                                    'slug'              => Str::slug($nama),
                                    'id_prodi_homebase' => $pegawaiData['id_prodi_homebase'] ?: null,
                                    'jurusan'           => $this->mapHomebaseToJurusan($pegawaiData['homebase'] ?? null),
                                ]
                            );
                            $totalSynced++;
                        }
                    });
                }
            } catch (SiakadException $e) {
                Log::warning('Sinkronisasi dosen gagal', ['error' => $e->getMessage()]);
                return redirect_metronic('dosen')->with([
                    'message'    => 'Ooooppss, Sinkronisasi gagal: ' . $e->getMessage(),
                    'alert-type' => 'error',
                ]);
            }

            if ($totalSynced === 0) {
                return redirect_metronic('dosen')->with([
                    'message'    => 'Ooooppss, tidak ada data dosen dari SIAKAD',
                    'alert-type' => 'error',
                ]);
            }

            activity()
                ->causedBy(auth()->user()->id)
                ->event('create')
                ->log(auth()->user()->nama_user . ' has click the Generate Siakad value page.');

            return redirect_metronic('dosen')->with([
                'message'    => "Yeay, sinkronisasi data dosen dari siakad berhasil ({$totalSynced} dosen)",
                'alert-type' => 'success',
            ]);
        } finally {
            $lock->release();
        }
    }

    public function create(){
        if (!Gate::allows('create-pegawai')) {
            abort(403);
        }
        $jabatanDts = JabatanDt::all();
        $prodis = Prodi::all();
        return view('backend/dosens.create',[
            'jabatanDts'    =>   $jabatanDts,
            'prodis'        =>   $prodis,
        ]);
    }

    public function store(Request $request){
        if (!Gate::allows('store-pegawai')) {
            abort(403);
        }
        $rules = [
            'nama'                  =>  'required',
            'nip'                   =>  'required|unique:pegawais',
            'nidn'                  =>  'required|numeric',
            'email'                 =>  'required|email|unique:pegawais',
            'jenis_kelamin'         =>  'required',
            'jurusan'               =>  'required',
            'nomor_rekening'        =>  'required|numeric',
            'npwp'                  =>  'required|numeric',
            'no_whatsapp'           =>  'required|numeric',
            'is_serdos'             =>  'required',
        ];
        $text = [
            'nama.required'                     => 'Nama Lengkap harus diisi',
            'nip.required'                      => 'Nip harus dipilih',
            'nip.unique'                        => 'Nip sudah digunakan',
            'nidn.required'                     => 'Jenis Kegiatan harus dipilih',
            'nidn.numeric '                     => 'NIDN harus berupa angka',
            'email.required'                    => 'Email harus diisi',
            'email.email'                       => 'Email harus berupa email',
            'email.unique'                      => 'Email sudah digunakan',
            'jenis_kelamin.required'            => 'Jenis kelamin harus dipilih',
            'jurusan.required'                  => 'Jurusan harus diisi',
            'nomor_rekening.required'           => 'Nomor Rekening harus diisi',
            'nomor_rekening.numeric'            => 'Nomor Rekening harus berupa angka',
            'npwp.required'                     => 'NPWP harus diisi',
            'npwp.numeric'                      => 'NPWP harus berupa angka',
            'no_whatsapp.numeric'               => 'Nomor WhatsApp harus berupa angka ',
            'is_serdos.required'                => 'Status Serdos harus dipilih',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $simpan = Pegawai::create([
            'nama'                  =>  $request->nama,
            'nip'                   =>  $request->nip,
            'slug'                  =>  Str::slug($request->nama),
            'nidn'                  =>  $request->nidn,
            'email'                 =>  $request->email,
            'jenis_kelamin'         =>  $request->jenis_kelamin,
            'jurusan'               =>  $request->jurusan,
            'nomor_rekening'        =>  $request->nomor_rekening,
            'jabatan_dt_id'         =>  $request->jabatan_dt_id,
            'npwp'                  =>  $request->npwp,
            'no_whatsapp'           =>  $request->no_whatsapp,
            'is_serdos'             =>  $request->is_serdos == 'ya' ? 1 : 0,
            'no_sertifikat_serdos'  =>  $request->no_sertifikat_serdos,
            'id_prodi_homebase'      =>  $request->id_prodi_homebase,
            'is_active'             =>  1,
        ]);

        activity()
        ->causedBy(auth()->user()->id)
        ->performedOn($simpan)
        ->event('created')
        ->withProperties([
            'created_fields' => $simpan, // Contoh informasi tambahan
        ])
        ->log(auth()->user()->nama_user . ' has created a new dosen.');
        if ($simpan) {
            return response()->json([
                'text'  =>  'Yeay, dosen baru berhasil ditambahkan',
                'url'   =>  url_metronic('manajemen_data_dosen/'),
            ]);
        }else {
            return response()->json(['text' =>  'Oopps, usulan anda gagal disimpan']);
        }
    }

    public function edit(Pegawai $pegawai){
        if (!Gate::allows('edit-pegawai')) {
            abort(403);
        }
        $prodis = Prodi::all();
        $jabatanDts = JabatanDt::all();
        return view('backend.dosens.edit',[
            'pegawai'   =>  $pegawai,
            'jabatanDts'   =>  $jabatanDts,
            'prodis'   =>  $prodis,
        ]);
    }

    public function update(Request $request, Pegawai $pegawai){
        if (!Gate::allows('update-pegawai')) {
            abort(403);
        }
        $rules = [
            'nama'                  =>  'required',
            'nip'                   =>  'required',
            'nidn'                  =>  'required|numeric',
            'email'                 =>  'email|',
            'jenis_kelamin'         =>  'required',
            'jurusan'               =>  'required',
            'nomor_rekening'        =>  'required|numeric',
            'npwp'                  =>  'required|numeric',
            'no_whatsapp'           =>  'required|numeric',
            'is_serdos'             =>  'required',
        ];
        $text = [
            'nama.required'                     => 'Nama Lengkap harus diisi',
            'nip.required'                      => 'Nip harus diisi',
            'nidn.required'                     => 'NIDN harus diisi',
            'email.required'                    => 'Email harus diisi',
            'email.email'                       => 'Email harus berupa email',
            'email.unique'                      => 'Email sudah digunakan',
            'jenis_kelamin.required'            => 'Jenis kelamin harus dipilih',
            'jurusan.required'                  => 'Jurusan harus diisi',
            'nomor_rekening.required'           => 'Nomor Rekening harus diisi',
            'nomor_rekening.numeric'            => 'Nomor Rekening harus berupa angka',
            'npwp.required'                     => 'NPWP harus diisi',
            'npwp.numeric'                      => 'NPWP harus berupa angka',
            'no_whatsapp.numeric'               => 'Nomor WhatsApp harus berupa angka ',
            'is_serdos.required'                => 'Status Serdos harus dipilih',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }
        $oldData = $pegawai->toArray();

        $update = $pegawai->update([
            'nama'                  =>  $request->nama,
            'slug'                  =>  Str::slug($request->nama),
            'nip'                   =>  $request->nip,
            'nidn'                  =>  $request->nidn,
            'email'                 =>  $request->email,
            'jenis_kelamin'         =>  $request->jenis_kelamin,
            'jurusan'               =>  $request->jurusan,
            'nomor_rekening'        =>  $request->nomor_rekening,
            'npwp'                  =>  $request->npwp,
            'no_whatsapp'           =>  $request->no_whatsapp,
            'is_serdos'             =>  $request->is_serdos == 'ya' ? 1 : 0,
            'no_sertifikat_serdos'  =>  $request->no_sertifikat_serdos,
            'id_prodi_homebase'      =>  $request->id_prodi_homebase,
            'is_active'             =>  $request->has('is_active') ? (int) $request->is_active : $pegawai->is_active,
        ]);
        $newData = $pegawai->toArray();

        activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($pegawai)
            ->event('updated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(auth()->user()->nama_user . ' has updated the dosen data.');
            if ($update) {
                return response()->json([
                    'text'  =>  'Yeay, dosen baru berhasil diubah',
                    'url'   =>  url_metronic('manajemen_data_dosen/'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, usulan anda gagal diubah']);
            }
    }

    public function setNonActive(Pegawai $dosen){

        $oldData = $dosen->toArray();
        $update = $dosen->update([
            'is_active' =>  0,
        ]);
        $newData = $dosen->toArray();
        activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($dosen)
            ->event('deactivated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(auth()->user()->nama_user . ' has deactivated the dosen data.');
            if ($update) {
                $notification = array(
                    'message' => 'Yeay, data dosen berhasil dinonaktifkan',
                    'alert-type' => 'success'
                );
                return redirect_metronic('dosen')->with($notification);
            }else {
                $notification = array(
                    'message' => 'Ooopps, data dosen gagal dinonaktifkan',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
    }
    public function setActive(Pegawai $dosen){

        $oldData = $dosen->toArray();
        $update = $dosen->update([
            'is_active' =>  1,
        ]);
        $newData = $dosen->toArray();

        activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($dosen)
            ->event('activated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(auth()->user()->nama_user . ' has activated the dosen data.');
            if ($update) {
                $notification = array(
                    'message' => 'Yeay, data dosen berhasil diaktifkan',
                    'alert-type' => 'success'
                );
                return redirect_metronic('dosen')->with($notification);
            }else {
                $notification = array(
                    'message' => 'Ooopps, data dosen gagal diaktifkan',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
    }

    public function riwayatJabatanFungsional(Pegawai $pegawai){
        if (!Gate::allows('read-jabatan-fungsional')) {
            abort(403);
        }
        $jabatans = JabatanDs::select('id','nama_jabatan_ds')->whereNotIn('nama_jabatan_ds',function($query) use ($pegawai) {
            $query->select('nama_jabatan_fungsional')->from('riwayat_jabatan_fungsionals')->where('nip',$pegawai->nip);
         })->get();
        return view('backend.dosens.riwayat_jabatan_fungsional',[
            'pegawai'   =>  $pegawai,
            'jabatans'  =>  $jabatans,
        ]);
    }

    public function storeRiwayatJabatanFungsional(Request $request, Pegawai $pegawai){
        if (!Gate::allows('update-jabatan-fungsional')) {
            abort(403);
        }
        $rules = [
            'nama_jabatan_fungsional'       =>  'required',
            'tmt_jabatan_fungsional'        =>  'required',
        ];
        $text = [
            'nama_jabatan_fungsional.required'      => 'Nama Jabatan Fungsional harus diisi',
            'tmt_jabatan_fungsional.required'       => 'TMT Jabatan Fungsional harus diisi',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $jabatanFungsional = JabatanDs::where('id',$request->nama_jabatan_fungsional)->first();
        $simpan = RiwayatJabatanFungsional::create([
            'nip'                       =>  $pegawai->nip,
            'jabatan_ds_id'   =>  $request->nama_jabatan_fungsional,
            'nama_jabatan_fungsional'   =>  $jabatanFungsional->nama_jabatan_ds,
            'slug'                      =>  Str::slug($request->nama_jabatan_fungsional),
            'tmt_jabatan_fungsional'   =>  $request->tmt_jabatan_fungsional,
            'is_active'   =>  0,
        ]);
        activity()
        ->causedBy(auth()->user()->id)
        ->performedOn($simpan)
        ->event('created')
        ->withProperties([
            'created_fields' => $simpan, // Contoh informasi tambahan
        ])
        ->log(auth()->user()->nama_user . ' has created a new riwayat jabatan fungsional.');
        if ($simpan) {
            return response()->json([
                'text'  =>  'Yeay, riwayat jabatan fungsional berhasil ditambahkan',
                'url'   =>  route_metronic('dosen.riwayat_jabatan_fungsional',[$pegawai->slug]),
            ]);
        }else {
            return response()->json(['text' =>  'Oopps, riwayat jabatan fungsional gagal disimpan']);
        }
    }

    public function setActiveRiwayatJabatanFungsional(Pegawai $pegawai, RiwayatJabatanFungsional $jabatanFungsional){
        RiwayatJabatanFungsional::where('nip',$pegawai->nip)->where('id','!=',$jabatanFungsional->id)->update([
            'is_active' =>  0,
        ]);

        $oldData = $jabatanFungsional->toArray();

        $update = $jabatanFungsional->update([
            'is_active' =>  1,
        ]);
        $newData = $jabatanFungsional->toArray();

        activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($jabatanFungsional)
            ->event('activated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(auth()->user()->nama_user . ' has activated the riwayat jabatan fungsional data.');
            if ($update) {
                $notification = array(
                    'message' => 'Yeay, data riwayat jabatan fungsional berhasil diaktifkan',
                    'alert-type' => 'success'
                );
                return redirect_metronic('dosen.riwayat_jabatan_fungsional',[$pegawai->slug])->with($notification);
            }else {
                $notification = array(
                    'message' => 'Ooopps, data riwayat jabatan fungsional gagal diaktifkan',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
    }

    public function setNonActiveRiwayatJabatanFungsional(Pegawai $pegawai, RiwayatJabatanFungsional $jabatanFungsional){

        $oldData = $jabatanFungsional->toArray();
        $update = $jabatanFungsional->update([
            'is_active' =>  0,
        ]);
        $newData = $jabatanFungsional->toArray();
        activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($jabatanFungsional)
            ->event('deactivated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(auth()->user()->nama_user . ' has deactivated the riwayat jabatan fungsional data.');
            if ($update) {
                $notification = array(
                    'message' => 'Yeay, data riwayat jabatan fungsional berhasil dinonaktifkan',
                    'alert-type' => 'success'
                );
                return redirect_metronic('dosen.riwayat_jabatan_fungsional',[$pegawai->slug])->with($notification);
            }else {
                $notification = array(
                    'message' => 'Ooopps, data riwayat jabatan fungsional gagal dinonaktifkan',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
    }

    public function deleteRiwayatJabatanFungsional(Pegawai $pegawai, RiwayatJabatanFungsional $jabatanFungsional){
        if (!Gate::allows('delete-jabatan-fungsional')) {
            abort(403);
        }


        if ($jabatanFungsional->is_active == 1) {
            $notification = array(
                'message' => 'Ooopps, riwayat jabatan fungsional aktif tidak bisa dihapus',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }else {
            $oldData = $jabatanFungsional->toArray();
            $jabatanFungsional->delete();
            activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($jabatanFungsional)
            ->event('deleted')
            ->withProperties([
                'old_data' => $oldData, // Data lama
            ])
            ->log(auth()->user()->nama_user . ' has deleted the riwayat jabatan fungsional data.');
            $notification = array(
                'message' => 'Yeay, data riwayat jabatan fungsional berhasil dihapus',
                'alert-type' => 'success'
            );
            return redirect_metronic('dosen.riwayat_jabatan_fungsional',[$pegawai->slug])->with($notification);
        }
    }

    public function riwayatPangkatGolongan(Pegawai $pegawai){
        if (!Gate::allows('read-pangkat-golongan')) {
            abort(403);
        }
        return view('backend.dosens.riwayat_pangkat_golongan',[
            'pegawai'   =>  $pegawai,
        ]);
    }

    public function storeRiwayatPangkatGolongan(Request $request, Pegawai $pegawai){
        if (!Gate::allows('store-pangkat-golongan')) {
            abort(403);
        }
        $rules = [
            'nama_pangkat'                  =>  'required',
            'golongan'                      =>  'required',
            'tmt_pangkat_golongan'          =>  'required',
        ];
        $text = [
            'nama_pangkat.required'             => 'Nama Pangkat harus diisi',
            'golongan.required'                 => 'Golongan harus diisi',
            'tmt_pangkat_golongan.required'     => 'TMT Pangkat & Golongan harus diisi',

        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        if ($request->nama_pangkat == "IA") {
            $golongan = "Juru Muda";
        }elseif ($request->nama_pangkat == "IB") {
            $golongan = "Juru Muda Tingkat 1";
        }elseif ($request->nama_pangkat == "IC") {
            $golongan = "Juru";
        }elseif ($request->nama_pangkat == "ID") {
            $golongan = "Juru Tingkat 1";
        }elseif ($request->nama_pangkat == "IIA") {
            $golongan = "Pengatur Muda";
        }elseif ($request->nama_pangkat == "IIB") {
            $golongan = "Pengatur Muda Tingkat 1";
        }elseif ($request->nama_pangkat == "IIC") {
            $golongan = "Pengatur";
        }elseif ($request->nama_pangkat == "IID") {
            $golongan = "Pengatur Tingkat 1";
        }elseif ($request->nama_pangkat == "IIIA") {
            $golongan = "Penata Muda";
        }elseif ($request->nama_pangkat == "IIIB") {
            $golongan = "Penata Muda Tingkat 1";
        }elseif ($request->nama_pangkat == "IIIC") {
            $golongan = "Penata";
        }elseif ($request->nama_pangkat == "IIID") {
            $golongan = "Penata Tingkat 1";
        }elseif ($request->nama_pangkat == "IVA") {
            $golongan = "Pembina";
        }elseif ($request->nama_pangkat == "IVB") {
            $golongan = "Pembina Tingkat 1";
        }elseif ($request->nama_pangkat == "IVC") {
            $golongan = "Pembina Utama Muda";
        }elseif ($request->nama_pangkat == "IVD") {
            $golongan = "Pembina Utama Madya";
        }elseif ($request->nama_pangkat == "IVE") {
            $golongan = "Pembina Utama";
        }

        $simpan = PangkatGolongan::create([
            'nip'                       =>  $pegawai->nip,
            'nama_pangkat'              =>  $request->nama_pangkat,
            'golongan'                  =>  $golongan,
            'slug'                      =>  Str::slug($request->nama_pangkat),
            'tmt_pangkat_golongan'      =>  $request->tmt_pangkat_golongan,
            'is_active'   =>  0,
        ]);

        activity()
        ->causedBy(auth()->user()->id)
        ->performedOn($simpan)
        ->event('created')
        ->withProperties([
            'created_fields' => $simpan, // Contoh informasi tambahan
        ])
        ->log(auth()->user()->nama_user . ' has created a new riwayat pangkat & golongan.');

        if ($simpan) {
            return response()->json([
                'text'  =>  'Yeay, riwayat pangkat & golongan berhasil ditambahkan',
                'url'   =>  route_metronic('dosen.riwayat_pangkat_golongan',[$pegawai->slug]),
            ]);
        }else {
            return response()->json(['text' =>  'Oopps, riwayat pangkat & golongan gagal disimpan']);
        }
    }

    public function setActiveRiwayatPangkatGolongan(Pegawai $pegawai, PangkatGolongan $pangkatGolongan){
        PangkatGolongan::where('nip',$pegawai->nip)->where('id','!=',$pangkatGolongan->id)->update([
            'is_active' =>  0,
        ]);

        $oldData = $pangkatGolongan->toArray();
        $update = $pangkatGolongan->update([
            'is_active' =>  1,
        ]);
        $newData = $pangkatGolongan->toArray();

        activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($pangkatGolongan)
            ->event('activated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(auth()->user()->nama_user . ' has activated the riwayat pangkat & golongan data.');
            if ($update) {
                $notification = array(
                    'message' => 'Yeay, data riwayat pangkat & golongan berhasil diaktifkan',
                    'alert-type' => 'success'
                );
                return redirect_metronic('dosen.riwayat_pangkat_golongan',[$pegawai->slug])->with($notification);
            }else {
                $notification = array(
                    'message' => 'Ooopps, data riwayat pangkat & golongan gagal diaktifkan',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
    }

    public function deleteRiwayatPangkatGolongan(Pegawai $pegawai, PangkatGolongan $pangkatGolongan){
        if (!Gate::allows('delete-pangkat-golongan')) {
            abort(403);
        }

        if ($pangkatGolongan->is_active == 1) {
            $notification = array(
                'message' => 'Ooopps, riwayat pangkat & golongan aktif tidak bisa dihapus',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }else {
            $oldData = $pangkatGolongan->toArray();
            $pangkatGolongan->delete();
            activity()
                ->causedBy(auth()->user()->id)
                ->performedOn($pangkatGolongan)
                ->event('deleted')
                ->withProperties([
                    'old_data' => $oldData, // Data lama
                ])
                ->log(auth()->user()->nama_user . ' has deleted the riwayat pangkat & golongan data.');
            $notification = array(
                'message' => 'Yeay, data riwayat pangkat & golongan berhasil dihapus',
                'alert-type' => 'success'
            );
            return redirect_metronic('dosen.riwayat_pangkat_golongan',[$pegawai->slug])->with($notification);
        }
    }

    public function riwayatJabatanDt(Pegawai $pegawai){
        if (!Gate::allows('read-jabatan-dt')) {
            abort(403);
        }
        $jabatans = JabatanDt::select('id','nama_jabatan_dt')->whereNotIn('nama_jabatan_dt',function($query) use ($pegawai) {
            $query->select('nama_jabatan_dt')->from('riwayat_jabatan_dts')->where('nip',$pegawai->nip);
         })->get();
        return view('backend.dosens.riwayat_jabatan_dt',[
            'pegawai'   =>  $pegawai,
            'jabatans'  =>  $jabatans,
        ]);
    }

    public function storeRiwayatJabatanDt(Request $request, Pegawai $pegawai){
        if (!Gate::allows('update-jabatan-fungsional')) {
            abort(403);
        }

        $rules = [
            'nama_jabatan_dt'       =>  'required',
            'tmt_jabatan_dt'        =>  'required|',
        ];
        $text = [
            'nama_jabatan_dt.required'      => 'Nama Jabatan DT harus diisi',
            'tmt_jabatan_dt.required'       => 'TMT Jabatan DT harus diisi',

        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }
        $jabatanDt = JabatanDt::where('id',$request->nama_jabatan_dt)->first();
        $simpan = RiwayatJabatanDt::create([
            'nip'                       =>  $pegawai->nip,
            'jabatan_dt_id'   =>  $request->nama_jabatan_dt,
            'nama_jabatan_dt'   =>  $jabatanDt->nama_jabatan_dt,
            'slug'                      =>  Str::slug($request->nama_jabatan_dt),
            'tmt_jabatan_dt'   =>  $request->tmt_jabatan_dt,
            'is_active'   =>  0,
        ]);
        activity()
        ->causedBy(auth()->user()->id)
        ->performedOn($simpan)
        ->event('created')
        ->withProperties([
            'created_fields' => $simpan, // Contoh informasi tambahan
        ])
        ->log(auth()->user()->nama_user . ' has created a new riwayat jabatan DT.');

        if ($simpan) {
            return response()->json([
                'text'  =>  'Yeay, riwayat jabatan DT berhasil ditambahkan',
                'url'   =>  route_metronic('dosen.riwayat_jabatan_dt',[$pegawai->slug]),
            ]);
        }else {
            return response()->json(['text' =>  'Oopps, riwayat jabatan DT gagal disimpan']);
        }
    }

    public function setActiveRiwayatJabatanDt(Pegawai $pegawai, RiwayatJabatanDt $jabatanDt){
        RiwayatJabatanDt::where('nip',$pegawai->nip)->where('id','!=',$jabatanDt->id)->update([
            'is_active' =>  0,
        ]);


        $oldData = $jabatanDt->toArray();
        $update = $jabatanDt->update([
            'is_active' =>  1,
        ]);
        $newData = $jabatanDt->toArray();
        activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($jabatanDt)
            ->event('activated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(auth()->user()->nama_user . ' has activated the riwayat jabatan fungsional  data.');
            if ($update) {
                $notification = array(
                    'message' => 'Yeay, data riwayat jabatan dt berhasil diaktifkan',
                    'alert-type' => 'success'
                );
                return redirect_metronic('dosen.riwayat_jabatan_dt',[$pegawai->slug])->with($notification);
            }else {
                $notification = array(
                    'message' => 'Ooopps, data riwayat jabatan dt gagal diaktifkan',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
    }

    public function setNonActiveRiwayatJabatanDt(Pegawai $pegawai, RiwayatJabatanDt $jabatanDt){

        $oldData = $jabatanDt->toArray();
        $update = $jabatanDt->update([
            'is_active' =>  0,
        ]);
        $newData = $jabatanDt->toArray();
        activity()
            ->causedBy(auth()->user()->id)
            ->performedOn($jabatanDt)
            ->event('deactivated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(auth()->user()->nama_user . ' has deactivated the riwayat jabatan fungsional data.');
            if ($update) {
                $notification = array(
                    'message' => 'Yeay, data riwayat jabatan dt berhasil dinonaktifkan',
                    'alert-type' => 'success'
                );
                return redirect_metronic('dosen.riwayat_jabatan_dt',[$pegawai->slug])->with($notification);
            }else {
                $notification = array(
                    'message' => 'Ooopps, data riwayat jabatan dt gagal dinonaktifkan',
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
    }

    public function deleteRiwayatJabatanDt(Pegawai $pegawai, RiwayatJabatanDt $jabatanDt){
        if (!Gate::allows('delete-jabatan-fungsional')) {
            abort(403);
        }
        if ($jabatanDt->is_active == 1) {
            $notification = array(
                'message' => 'Ooopps, riwayat jabatan fungsional aktif tidak bisa dihapus',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }else {
            $oldData = $jabatanDt->toArray();
            $jabatanDt->delete();
            activity()
                ->causedBy(auth()->user()->id)
                ->performedOn($jabatanDt)
                ->event('deleted')
                ->withProperties([
                    'old_data' => $oldData, // Data lama
                ])
                ->log(auth()->user()->nama_user . ' has deleted the riwayat jabatan fungsional  data.');
            $notification = array(
                'message' => 'Yeay, data riwayat jabatan fungsional berhasil dihapus',
                'alert-type' => 'success'
            );
            return redirect_metronic('dosen.riwayat_jabatan_fungsional',[$pegawai->slug])->with($notification);
        }

    }
}

