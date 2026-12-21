<?php

namespace App\Http\Controllers\Dosen;

use App\Models\Prodi;
use App\Models\Pegawai;
use App\Models\Periode;
use App\Models\NilaiEwmp;
use App\Services\Siakad\SiakadClient;
use App\Http\Controllers\Dosen\Concerns\InitRubrikPerkuliahan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\R02PerkuliahanPraktikum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Spatie\Activitylog\Traits\LogsActivity;


class R02DosenPerkuliahanPraktikumController extends Controller
{
    use InitRubrikPerkuliahan;

    public function __construct()
    {
        $this->initRubrikContext('r02_perkuliahan_praktikums');
    }

    public function index(){
        $dataProdis = Prodi::all();
        $pegawais = Pegawai::all();
         $r02perkuliahanpraktikum = R02PerkuliahanPraktikum::where('nip',Auth::user()?->pegawai_nip)
                                                    ->where('periode_id',$this->periode->id)
                                                    ->orderBy('created_at','desc')->get();

                return view('backend/dosen/rubriks/r_02_perkuliahan_praktikums.index',[
                    'pegawais'                =>  $pegawais,
                    'periode'                 =>  $this->periode,
                    'dataProdis'                 =>  $dataProdis,
                    'r02perkuliahanpraktikums'    =>  $r02perkuliahanpraktikum,
                ]);
        }

    public function store(Request $request){
        $rules = [
            'kode_kelas'            =>  'required',
            'nama_matkul'            =>  'required',
            'jumlah_sks'            =>  'required|regex:/^[0-9]+$/|min:0',
            'jumlah_mahasiswa'      =>  'required|regex:/^[0-9]+$/|min:0',
            'jumlah_tatap_muka'     =>  'required|regex:/^[0-9]+$/|min:0',
            'is_bkd'                =>  'required',
            'id_prodi'                =>  'required',
        ];
        $text = [
            'jumlah_sks.required'       => 'Jumlah SKS harus diisi',
            'jumlah_sks.numeric'        => 'jumlah SKS harus berupa angka',
            'jumlah_mahasiswa.required' => 'Jumlah Mahasiswa harus diisi',
            'jumlah_mahasiswa.numeric'  => 'Jumlah Mahasiswa harus berupa angka',
            'jumlah_tatap_muka.required'=> 'Jumlah Tatap Muka harus diisi',
            'jumlah_tatap_muka.numeric' => 'Jumlah Tatap Muka harus berupa angka',
            'is_bkd.required'           => 'Status rubrik harus dipilih',
            'kode_kelas.required'           => 'Kode Kelas harus diisi',
            'nama_matkul.required'           => 'Nama Mata Kuliah harus dipilih',
            'id_prodi.required'           => 'Prodi mengajar harus dipilih',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $point = $this->hitungPointPerkuliahan(
            (int) $request->jumlah_tatap_muka,
            (int) $request->jumlah_mahasiswa,
            (float) $request->jumlah_sks,
        );
        $simpan = R02PerkuliahanPraktikum::create([
            'periode_id'        =>  $this->periode->id,
            // 'nip'               =>  Auth::user()?->pegawai_nip,
            'nip'=>Auth::user()?->pegawai_nip,	// optional by dosen
            'kode_kelas'       =>  $request->kode_kelas,
            'nama_matkul'       =>  $request->nama_matkul,
            'jumlah_sks'        =>  $request->jumlah_sks,
            'jumlah_tatap_muka' =>  $request->jumlah_tatap_muka,
            'jumlah_mahasiswa'  =>  $request->jumlah_mahasiswa,
            'id_prodi'  =>  $request->id_prodi,
            'is_bkd'            =>  $request->is_bkd,
            'is_verified'       =>  0,
            'point'             =>  $point,
            'keterangan'        =>  $request->keterangan,

        ]);

        $dosen = Pegawai::where('nip',Auth::user()?->pegawai_nip)->first();

        if (!empty($dosen)) {
            activity()
            ->causedBy($dosen)
            ->performedOn($simpan)
            ->event('dosen_created')
            ->withProperties([
                'created_fields' => $simpan, // Contoh informasi tambahan
            ])
            ->log(Auth::user()?->nama_user . ' has created a new R2 Perkuliahan Praktikum.');

            if ($simpan) {
                return response()->json([
                    'text'  =>  'Yeay, Rubrik Perkuliahan Praktikum baru berhasil ditambahkan',
                    'url'   =>  url('/dosen/r_02_perkuliahan_praktikum/'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, Rubrik Perkuliahan Praktikum gagal disimpan']);
            }
        }
        else{
            $notification = array(
                'message' => 'Data anda tidak ada di siakad, hubungi admin siakad',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
    public function edit($r02perkuliahanpraktikum){
        $data = R02PerkuliahanPraktikum::where('id',$r02perkuliahanpraktikum)->first();
        return $data;
    }

    public function update(Request $request, R02PerkuliahanPraktikum $r02perkuliahanpraktikum){
        $rules = [
            'kode_kelas'            =>  'required',
            'nama_matkul'           =>  'required',
            'jumlah_sks'            =>  'required|regex:/^[0-9]+$/|min:0',
            'jumlah_tatap_muka'     =>  'required|regex:/^[0-9]+$/|min:0',
            'jumlah_mahasiswa'      =>  'required|regex:/^[0-9]+$/|min:0',
            'is_bkd'                =>  'required',
            'id_prodi'                =>  'required',
        ];
        $text = [
            'jumlah_sks.required'       => 'Jumlah SKS harus diisi',
            'jumlah_sks.numeric'        => 'jumlah SKS harus berupa angka',
            'jumlah_mahasiswa.required' => 'Jumlah Mahasiswa harus diisi',
            'jumlah_mahasiswa.numeric'  => 'Jumlah Mahasiswa harus berupa angka',
            'jumlah_tatap_muka.required'=> 'Jumlah Tatap Muka harus diisi',
            'jumlah_tatap_muka.numeric' => 'Jumlah Tatap Muka harus berupa angka',
            'is_bkd.required'           => 'Status rubrik harus dipilih',
            'kode_kelas.required'           => 'Kode Kelas harus diisi',
            'nama_matkul.required'           => 'Nama Mata Kuliah harus dipilih',
            'id_prodi.required'           => 'Prodi mengajar harus dipilih',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $point = $this->hitungPointPerkuliahan(
            (int) $request->jumlah_tatap_muka,
            (int) $request->jumlah_mahasiswa,
            (float) $request->jumlah_sks,
        );

        $data =  R02PerkuliahanPraktikum::where('id',$request->r02perkuliahanpraktikum_id_edit)->first();
        $oldData = $data->toArray();

        $update = $data->update([
            'periode_id'        =>  $this->periode->id,
            // 'nip'               =>  Auth::user()?->pegawai_nip,
            'nip'=>Auth::user()?->pegawai_nip,	// optional by dosen
            'kode_kelas'       =>  $request->kode_kelas,
            'nama_matkul'       =>  $request->nama_matkul,
            'jumlah_sks'        =>  $request->jumlah_sks,
            'jumlah_tatap_muka' =>  $request->jumlah_tatap_muka,
            'jumlah_mahasiswa'  =>  $request->jumlah_mahasiswa,
            'id_prodi'  =>  $request->id_prodi,
            'is_bkd'            =>  $request->is_bkd,
            'is_verified'       =>  0,
            'point'             =>  $point,
            'keterangan'        =>  $request->keterangan,
        ]);

        $newData = $data->toArray();

        $dosen = Pegawai::where('nip',Auth::user()?->pegawai_nip)->first();
        if (!empty($dosen)) {
        activity()
            ->causedBy($dosen)
            ->performedOn($data)
            ->event('dosen_updated')
            ->withProperties([
                'old_data' => $oldData, // Data lama
                'new_data' => $newData, // Data baru
            ])
            ->log(Auth::user()?->nama_user . ' has updated the R2 Perkuliahan Praktikum data.');

            if ($update) {
                return response()->json([
                    'text'  =>  'Yeay, Rubrik Perkuliahan Praktikum berhasil diubah',
                    'url'   =>  url('/dosen/r_02_perkuliahan_praktikum/'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, Rubrik Perkuliahan Praktikum anda gagal diubah']);
            }
        }else{
            $notification = array(
                'message' => 'Data anda tidak ada di siakad, hubungi admin siakad',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
    public function delete($r02perkuliahanpraktikum){
        $data =  R02PerkuliahanPraktikum::where('id',$r02perkuliahanpraktikum)->first();
        $oldData = $data->toArray();
        $delete = R02PerkuliahanPraktikum::where('id',$r02perkuliahanpraktikum)->delete();

        $dosen = Pegawai::where('nip',Auth::user()?->pegawai_nip)->first();

        if (!empty($dosen)) {
            activity()
            ->causedBy($dosen)
            ->performedOn($data)
            ->event('dosen_deleted')
            ->withProperties([
                'old_data' => $oldData, // Data lama
            ])
            ->log(Auth::user()?->nama_user . ' has deleted the R01 Perkuliahan Teori data.');

            if ($delete) {
                return response()->json([
                    'text'  =>  'Yeay, Rubrik Perkuliahan Praktikum berhasil dihapus',
                    'url'   =>  route('dosen.r_02_perkuliahan_praktikum'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, Rubrik Perkuliahan Praktikum gagal dihapus']);
            }
        }else{
            $notification = array(
                'message' => 'Data anda tidak ada di siakad, hubungi admin siakad',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
    public function verifikasi(R02PerkuliahanPraktikum $r02perkuliahanpraktikum){
        $r02perkuliahanpraktikum->update([
            'is_verified'   =>  1,
        ]);

        $notification = array(
            'message' => 'Berhasil, status verifikasi berhasil diubah',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function tolak(R02PerkuliahanPraktikum $r02perkuliahanpraktikum){
        $r02perkuliahanpraktikum->update([
            'is_verified'   =>  0,
        ]);

        $notification = array(
            'message' => 'Berhasil, status verifikasi berhasil diubah',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function siakad(Request $request, SiakadClient $siakad){
        return $this->siakadFetchKelas(
            request:    $request,
            siakad:     $siakad,
            modelClass: R02PerkuliahanPraktikum::class,
            sksField:   'praktikum',
            rubricTag:  'R02',
        );
    }

    public function siakadPost(Request $request, SiakadClient $siakad){
        return $this->siakadStorePerkuliahan(
            request:      $request,
            siakad:       $siakad,
            modelClass:   R02PerkuliahanPraktikum::class,
            sksField:     'praktikum',
            rubricTag:    'R02',
            redirectPath: '/dosen/r_02_perkuliahan_praktikum/',
        );
    }
}
