<?php

namespace App\Http\Controllers\Dosen;

use DateTime;
use App\Models\Prodi;
use App\Models\NilaiEwmp;
use App\Models\Pegawai;
use App\Models\Periode;
use App\Models\PerkuliahanTeori;
use App\Services\Siakad\SiakadClient;
use App\Http\Controllers\Dosen\Concerns\InitRubrikPerkuliahan;
use Illuminate\Http\Request;
use App\Models\R01PerkuliahanTeori;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Spatie\Activitylog\Traits\LogsActivity;

class R01DosenPerkuliahanTeoriController extends Controller
{
    use InitRubrikPerkuliahan;

    public function __construct()
    {
        $this->initRubrikContext('r01_perkuliahan_teoris');
    }

    public function index(){
        $nipDosen = Auth::user()?->pegawai_nip;
        $dataProdis = Prodi::all();
        $pegawais = Pegawai::all();

        $r01perkuliahanteoris = R01PerkuliahanTeori::where('nip', $nipDosen)
                                                ->where('periode_id',$this->periode->id)
                                                ->orderBy('created_at','desc')->get();

            return view('backend/dosen/rubriks/r_01_perkuliahan_teoris.index',[
                'pegawais'                =>  $pegawais,
                'periode'                 =>  $this->periode,
                'dataProdis'                 =>  $dataProdis,
                'perkuliahanTeoris'    =>  $r01perkuliahanteoris,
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
            'jumlah_sks.numeric'        => 'Jumlah SKS harus berupa angka',
            'jumlah_sks.min'            => 'Jumlah SKS Tidak boleh kurang dari 0',
            'jumlah_sks.regex'          => 'Format SKS tidak valid',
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

        $simpan = R01PerkuliahanTeori::create([
            'periode_id'        =>  $this->periode->id,
            'nip'               =>  Auth::user()?->pegawai_nip,
            // 'nip'               =>  4022026301,
            'kode_kelas'        =>  $request->kode_kelas,
            'nama_matkul'       =>  $request->nama_matkul,
            'jumlah_sks'        =>  $request->jumlah_sks,
            'jumlah_tatap_muka' =>  $request->jumlah_tatap_muka,
            'jumlah_mahasiswa'  =>  $request->jumlah_mahasiswa,
            'is_bkd'            =>  $request->is_bkd,
            'id_prodi'            =>  $request->id_prodi,
            'is_verified'       =>  0,
            'point'             =>  $point,
            'keterangan'        =>  $request->keterangan,
            'sumber_data'       =>  'manual',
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
            ->log(Auth::user()?->nama_user . ' has created a new R01 Perkuliahan Teori.');

            if($simpan) {
                return response()->json([
                    'text'  =>  'Yeay, R 01 Perkuliahan Teori baru berhasil ditambahkan',
                    'url'   =>  url('/dosen/r_01_perkuliahan_teori/'),
                ]);
            }
            else {
                return response()->json(['text' =>  'Oopps, R 01 Perkuliahan Teori gagal disimpan']);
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
    public function edit($perkuliahanTeori){
        $data = R01PerkuliahanTeori::where('id',$perkuliahanTeori)->first();
        return $data;
    }
    public function update(Request $request, R01PerkuliahanTeori $r01perkuliahanteori){
        $rules = [
            'kode_kelas'            =>  'required',
            'nama_matkul'           =>  'required',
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

        $data =  R01PerkuliahanTeori::where('id',$request->r01perkuliahanteori_id_edit)->first();
        $oldData = $data->toArray();
        $update = $data->update([
            'periode_id'        =>  $this->periode->id,
            'nip'               =>  Auth::user()?->pegawai_nip,
            // 'nip'               =>  4022026301,
            'kode_kelas'       =>  $request->kode_kelas,
            'nama_matkul'       =>  $request->nama_matkul,
            'jumlah_sks'        =>  $request->jumlah_sks,
            'jumlah_tatap_muka' =>  $request->jumlah_tatap_muka,
            'jumlah_mahasiswa'  =>  $request->jumlah_mahasiswa,
            'is_bkd'            =>  $request->is_bkd,
            'id_prodi'            =>  $request->id_prodi,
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
            ->log(Auth::user()?->nama_user . ' has updated the R1 Perkuliahan Teori data.');

            if ($update) {
                return response()->json([
                    'text'  =>  'Yeay, R 01 Perkuliahan Teori berhasil diubah',
                    'url'   =>  url('/dosen/r_01_perkuliahan_teori/'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, R 01 Perkuliahan Teori anda gagal diubah']);
            }
        }else{
            $notification = array(
                'message' => 'Data anda tidak ada di siakad, hubungi admin siakad',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
    public function delete($r01perkuliahanteori){
        $data =  R01PerkuliahanTeori::where('id',$r01perkuliahanteori)->first();
        $oldData = $data->toArray();
        $delete = R01PerkuliahanTeori::where('id',$r01perkuliahanteori)->delete();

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
                    'text'  =>  'Yeay, Rubrik Pengajahan Teori berhasil dihapus',
                    'url'   =>  route('dosen.r_01_perkuliahan_teori'),
                ]);
            }else {
                return response()->json(['text' =>  'Oopps, Rubrik Pengajahan Teori gagal dihapus']);
            }
        }else{
            $notification = array(
                'message' => 'Data anda tidak ada di siakad, hubungi admin siakad',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }

    public function verifikasi(R01PerkuliahanTeori $r01perkuliahanteori){
        $r01perkuliahanteori->update([
            'is_verified'   =>  1,
        ]);

        $notification = array(
            'message' => 'Berhasil, status verifikasi berhasil diubah',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function tolak(R01PerkuliahanTeori $r01perkuliahanteori){
        $r01perkuliahanteori->update([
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
            modelClass: R01PerkuliahanTeori::class,
            sksField:   'teori',
            rubricTag:  'R01',
        );
    }

    public function siakadPost(Request $request, SiakadClient $siakad){
        return $this->siakadStorePerkuliahan(
            request:      $request,
            siakad:       $siakad,
            modelClass:   R01PerkuliahanTeori::class,
            sksField:     'teori',
            rubricTag:    'R01',
            redirectPath: '/dosen/r_01_perkuliahan_teori/',
        );
    }
}
