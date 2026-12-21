<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Spatie\Activitylog\Traits\LogsActivity;

class SessionController extends Controller
{
    public function cariDosen(Request $request){
        if (!Gate::allows('dashboard-verifikator')) {
            abort(403);
        }
        $dosen = Pegawai::where('nip',$request->session()->get('nip_dosen'))->first();

        return view('backend.cari_dosen',[
            'dosen' =>  $dosen,
        ]);
    }

    public function removeSession(Request $request){
        $request->session()->forget('nama_dosen');
        $request->session()->forget('nip_dosen');
        $request->session()->forget('jurusan');

        return redirect_metronic('cari_dosen');
    }

    public function getDataDosen(Request $request){
        if (!Gate::allows('dashboard-verifikator')) {
            abort(403);
        }
        $keyword  = (string) $request->keyword;
        $prodiIds = Prodi::where('verifikator_nip', Auth::user()->pegawai_nip)
            ->pluck('id_prodi')
            ->toArray();

        if (empty($prodiIds)) {
            return [];
        }

        return Pegawai::whereIn('id_prodi_homebase', $prodiIds)
            ->where(function ($query) use ($keyword) {
                $query->where('nip', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('nama', 'LIKE', '%' . $keyword . '%');
            })
            ->limit(50)
            ->get(['nip', 'nama']);
    }

    public function cari(Request $request){
        if (!Gate::allows('dashboard-verifikator')) {
            abort(403);
        }

        $validasi = Validator::make($request->all(), [
            'dosen_nip' => 'required|string|max:20',
        ], [
            'dosen_nip.required' => 'Silahkan cari nama/nip dosen terlebih dahulu',
        ]);

        if ($validasi->fails()) {
            return redirect_metronic('cari_dosen')->with([
                'message'    => 'Ooopps, ' . $validasi->errors()->first(),
                'alert-type' => 'error',
            ]);
        }

        // Pastikan dosen yg dipilih memang di prodi yg di-verifikasi user ini
        // (cegah user manual kirim NIP dosen prodi lain).
        $prodiIds = Prodi::where('verifikator_nip', Auth::user()->pegawai_nip)
            ->pluck('id_prodi')
            ->toArray();

        $dosen = Pegawai::where('nip', $request->dosen_nip)
            ->whereIn('id_prodi_homebase', $prodiIds)
            ->first();

        if (!$dosen) {
            return redirect_metronic('cari_dosen')->with([
                'message'    => 'Ooopps, dosen tidak ditemukan atau bukan di prodi Anda',
                'alert-type' => 'error',
            ]);
        }

        $request->session()->put('nama_dosen', $dosen->nama);
        $request->session()->put('nip_dosen', $dosen->nip);
        $request->session()->put('jurusan', $dosen->jurusan);

        return redirect_metronic('cari_dosen')->with([
            'message'    => 'Berhasil, data dosen berhasil ditemukan',
            'alert-type' => 'success',
        ]);
    }
}
