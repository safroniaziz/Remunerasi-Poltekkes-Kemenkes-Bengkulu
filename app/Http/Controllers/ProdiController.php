<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Prodi;
use App\Models\User;
use App\Services\Siakad\SiakadClient;
use App\Services\Siakad\SiakadException;
use App\Services\Siakad\SiakadSyncLock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Spatie\Activitylog\Traits\LogsActivity;


class ProdiController extends Controller
{
    public function index(){
        if (!Gate::allows('view-prodi')) {
            abort(403);
        }
        $prodis = Prodi::withCount('dosens')->get();

        return view('backend/prodis.index',[
            'prodis'    =>  $prodis,
        ]);
    }

    public function generate(SiakadClient $siakad){
        if (!Gate::allows('generate-prodi')) {
            abort(403);
        }

        $lock = SiakadSyncLock::acquire('prodi');
        if (!$lock) {
            return redirect_metronic('prodi')->with([
                'message'    => 'Sinkronisasi sedang berjalan oleh user lain, coba beberapa saat lagi',
                'alert-type' => 'error',
            ]);
        }

        try {
            try {
                $prodiList = $siakad->getProdi();
            } catch (SiakadException $e) {
                Log::warning('Sinkronisasi prodi gagal', ['error' => $e->getMessage()]);
                return redirect_metronic('prodi')->with([
                    'message'    => 'Ooooppss, Sinkronisasi gagal: ' . $e->getMessage(),
                    'alert-type' => 'error',
                ]);
            }

            if (!is_array($prodiList) || empty($prodiList)) {
                return redirect_metronic('prodi')->with([
                    'message'    => 'Ooooppss, data prodi kosong dari SIAKAD',
                    'alert-type' => 'error',
                ]);
            }

            // Batch upsert: 1 query SQL untuk semua prodi, bukan loop per-item.
            $now  = now();
            $rows = array_map(fn ($prodi) => [
                'id_prodi'           => $prodi['id_prodi'],
                'kdjen'              => $prodi['kdjen'],
                'kdpst'              => $prodi['kdpst'],
                'nama_jenjang'       => $prodi['nama_jenjang'],
                'nama_prodi'         => $prodi['nama_prodi'],
                'nama_lengkap_prodi' => $prodi['nmprodi'],
                'kodefak'            => $prodi['kodefak'],
                'nmfak'              => $prodi['nmfak'],
                'created_at'         => $now,
                'updated_at'         => $now,
            ], $prodiList);

            Prodi::upsert(
                $rows,
                uniqueBy: ['id_prodi'],
                update:   ['kdjen', 'kdpst', 'nama_jenjang', 'nama_prodi', 'nama_lengkap_prodi', 'kodefak', 'nmfak', 'updated_at'],
            );

            activity()
                ->causedBy(auth()->user()->id)
                ->event('created')
                ->log(auth()->user()->nama_user . ' has Click the Generate Program Studi value page.');

            return redirect_metronic('prodi')->with([
                'message'    => 'Yeayy, Sinkronisasi Program Studi Dari Siakad Berhasil (' . count($prodiList) . ' prodi)',
                'alert-type' => 'success',
            ]);
        } finally {
            $lock->release();
        }
    }

    public function dataDosen(Prodi $prodi){
        if (!Gate::allows('view-dosen-prodi')) {
            abort(403);
        }
        $prodi = Prodi::with(['dosens'])->where('id_prodi',$prodi->id_prodi)->first();

        return view('backend.prodis.data_dosen',[
            'prodi' =>  $prodi,
        ]);
    }

    public function dataVerifikator(Prodi $prodi){
        if (!Gate::allows('view-verifikator-prodi')) {
            abort(403);
        }
        $verifikators = Pegawai::all();

        return view('backend.prodis.data_verifikator',[
            'prodi' =>  $prodi,
            'verifikators' =>  $verifikators,
        ]);
    }

    public function verifikatorStore(Prodi $prodi, Request $request){
        if (!Gate::allows('store-verifikator-prodi')) {
            abort(403);
        }

        $rules = [
            'verifikator_nip'      =>  'required',
            'penanggung_jawab_nip'      =>  'required',
        ];

        $text = [
            'verifikator_nip.required'           => 'Verifikator harus dipilih',
            'penanggung_jawab_nip.required'           => 'Penanggung Jawab harus dipilih',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $update = $prodi->update([
            'verifikator_nip'    =>  $request->verifikator_nip,
            'penanggung_jawab_nip'    =>  $request->penanggung_jawab_nip,
        ]);

        $verifikator = Pegawai::where('nip',$request->verifikator_nip)->first();
        $isCreated = User::where('pegawai_nip',$request->verifikator_nip)->first();
        if (empty($isCreated)) {
            $userVerifikator = User::create([
                'nama_user' =>  $verifikator->nama,
                'pegawai_nip'       =>  $verifikator->nip,
                'email'       =>  $verifikator->email,
                'password'  =>  Hash::make('Remunerasi@2023'),
                'is_active' =>  1,
            ]);
            $userVerifikator->assignRole('verifikator');
        }

        if ($update) {
            return response()->json([
                'text'  =>  'Yeay, Verifikator berhasil ditambahkan',
                'url'   =>  route_metronic('prodi.verifikator',[$prodi->id_prodi]),
            ]);
        }else {
            return response()->json(['text' =>  'Oopps, Permission gagal ditambahkan']);
        }
    }
}
