<?php

namespace App\Http\Controllers;

use App\Models\JabatanDs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

use Spatie\Activitylog\Traits\LogsActivity;



class JabatanDsController extends Controller
{
    public function index(Request $request){
        if (!Gate::allows('read-jabatan-ds')) {
            abort(403);
        }
            $jabatands = JabatanDs::orderBy('created_at','desc')->get();

        return view('backend/jabatan_ds.index',[
            'jabatands'         =>  $jabatands,
        ]);
    }

    public function create(){
        if (!Gate::allows('create-jabatan-ds')) {
            abort(403);
        }
        return view('backend/jabatan_ds.create');
    }

    public function store(Request $request){
        if (!Gate::allows('store-jabatan-ds')) {
            abort(403);
        }
        $rules = [
            'nama_jabatan_ds'         =>  'required',
            'grade'                   =>  'required|numeric',
            'harga_point_ds'          =>  'required|numeric',
            'gaji_blu'                =>  'required|numeric',
            'pir'                     =>  'required|numeric',
            'maksimum_kelebihan_poin' =>  'nullable|numeric',
            'job_value'               =>  'nullable|numeric',
        ];
        $text = [
            'nama_jabatan_ds.required'          => 'nama jabatan ds harus diisi',
            'grade.required'                    => 'grade harus diisi',
            'grade.numeric'                     => 'grade harus berupa angka',
            'harga_point_ds.required'           => 'harga point ds harus diisi',
            'harga_point_ds.numeric'            => 'harga point ds harus berupa angka',
            'gaji_blu.required'                 => 'gaji blu harus diisi',
            'gaji_blu.numeric'                  => 'gaji blu harus berupa angka',
            'pir.required'                      => 'pir harus diisi',
            'pir.numeric'                       => 'pir harus berupa angka',
            'maksimum_kelebihan_poin.numeric'   => 'maksimum kelebihan poin harus berupa angka',
            'job_value.numeric'                 => 'job value harus berupa angka',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $simpan = JabatanDs::create([
            'nama_jabatan_ds'         =>  $request->nama_jabatan_ds,
            'slug'                    =>  Str::slug($request->nama_jabatan_ds),
            'grade'                   =>  $request->grade,
            'harga_point_ds'          =>  $request->harga_point_ds,
            'gaji_blu'                =>  $request->gaji_blu,
            'pir'                     =>  $request->pir,
            'maksimum_kelebihan_poin' =>  $request->maksimum_kelebihan_poin,
            'job_value'               =>  $request->job_value,
        ]);
        activity()
        ->causedBy(auth()->user()->id)
        ->performedOn($simpan)
        ->event('created')
        ->withProperties([
            'created_fields' => $simpan, // Contoh informasi tambahan
        ])
        ->log(auth()->user()->nama_user . ' has created a new Jabatan Fungsional.');
        if ($simpan) {
            return response()->json([
                'text'  =>  'Yeay, Jabatan Ds baru berhasil ditambahkan',
                'url'   =>  url_metronic('manajemen_jabatan_ds/'),
            ]);
        }else {
            return response()->json(['text' =>  'Oopps, Jabatan Ds gagal disimpan']);
        }
    }
    public function edit(Jabatands $jabatands){
        if (!Gate::allows('edit-jabatan-ds')) {
            abort(403);
        }
        return view('backend.jabatan_ds.edit',[
            'jabatands'   =>  $jabatands,
        ]);
    }

    public function update(Request $request, Jabatands $jabatands){
        if (!Gate::allows('update-jabatan-ds')) {
            abort(403);
        }
        $rules = [
            'nama_jabatan_ds'         =>  'required',
            'grade'                   =>  'required|numeric',
            'harga_point_ds'          =>  'required|numeric',
            'gaji_blu'                =>  'required|numeric',
            'pir'                     =>  'required|numeric',
            'maksimum_kelebihan_poin' =>  'nullable|numeric',
            'job_value'               =>  'nullable|numeric',
        ];
        $text = [
            'nama_jabatan_ds.required'          => 'nama jabatan ds harus diisi',
            'grade.required'                    => 'grade harus diisi',
            'grade.numeric'                     => 'grade harus berupa angka',
            'harga_jabatan.required'            => 'harga jabatan  harus diisi',
            'harga_jabatan.numeric'             => 'harga jabatan harus berupa angka',
            'gaji_blu.required'                 => 'gaji blu harus diisi',
            'gaji_blu.numeric'                  => 'gaji blu harus berupa angka',
            'pir.required'                      => 'pir harus diisi',
            'pir.numeric'                       => 'pir harus berupa angka',
            'maksimum_kelebihan_poin.numeric'   => 'maksimum kelebihan poin harus berupa angka',
            'job_value.numeric'                 => 'job value harus berupa angka',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error'  =>  0, 'text'   =>  $validasi->errors()->first()],422);
        }

        $data = $jabatands->first();
        $oldData = $jabatands->toArray();

        $update = $jabatands->update([
            'nama_jabatan_ds'         =>  $request->nama_jabatan_ds,
            'slug'                    =>  Str::slug($request->nama_jabatan_ds),
            'grade'                   =>  $request->grade,
            'harga_point_ds'          =>  $request->harga_point_ds,
            'gaji_blu'                =>  $request->gaji_blu,
            'pir'                     =>  $request->pir,
            'maksimum_kelebihan_poin' =>  $request->maksimum_kelebihan_poin,
            'job_value'               =>  $request->job_value,
        ]);

        $newData = $jabatands->toArray();

        activity()
        ->causedBy(auth()->user()->id)
        ->performedOn($jabatands)
        ->event('updated')
        ->withProperties([
            'old_data' => $oldData, // Data lama
            'new_data' => $newData, // Data baru
        ])
        ->log(auth()->user()->nama_user . ' has updated the Jabatan Fungsional data.');

        if ($update) {
            return response()->json([
                'text'  =>  'Yeay, jabatan ds berhasil diubah',
                'url'   =>  url_metronic('manajemen_jabatan_ds/'),
            ]);
        }else {
            return response()->json(['text' =>  'Oopps, jabatan ds anda gagal diubah']);
        }
    }

    public function updateAllPir(Request $request){
        if (!Gate::allows('update-jabatan-ds')) {
            abort(403);
        }
        $rules = [
            'pir' => 'required|numeric',
        ];
        $text = [
            'pir.required' => 'pir harus diisi',
            'pir.numeric' => 'pir harus berupa angka',
        ];

        $validasi = Validator::make($request->all(), $rules, $text);
        if ($validasi->fails()) {
            return response()->json(['error' => 0, 'text' => $validasi->errors()->first()], 422);
        }

        // Simpan PIR sekaligus hitung ulang Gaji BLU & Harga Point tiap jabatan
        // berdasarkan PIR x Job Value.
        foreach (JabatanDs::all() as $jabatan) {
            $hitung = \App\Services\RemunerasiService::hitungJabatan($request->pir, $jabatan->job_value);
            $jabatan->update([
                'pir'            => $request->pir,
                'gaji_blu'       => $hitung['gaji_blu'],
                'harga_point_ds' => $hitung['harga_per_poin'],
            ]);
        }

        activity()
            ->causedBy(auth()->user()->id)
            ->event('updated')
            ->withProperties([
                'new_pir' => $request->pir,
            ])
            ->log(auth()->user()->nama_user . ' has updated PIR for all Jabatan DS records.');

        return response()->json([
            'text' => 'Yeay, PIR semua Jabatan DS berhasil diubah',
            'url'   =>  url_metronic('manajemen_jabatan_ds/'),
        ]);
    }

    public function delete(Jabatands $jabatands){
        if (!Gate::allows('delete-jabatan-ds')) {
            abort(403);
        }
            $oldData = $jabatands->toArray();
            $delete = $jabatands->delete();
            activity()
                ->causedBy(auth()->user()->id)
                ->performedOn($jabatands)
                ->event('deleted')
                ->withProperties([
                    'old_data' => $oldData, // Data lama
                ])
                ->log(auth()->user()->nama_user . ' has deleted the Jabatan Fungsional data.');
                if ($delete) {
                    $notification = array(
                        'message' => 'Yeay, jabatan ds remunerasi berhasil dihapus',
                        'alert-type' => 'success'
                    );
                    return redirect_metronic('jabatan_ds')->with($notification);
                }else {
                    $notification = array(
                        'message' => 'Ooopps, jabatan ds remunerasi gagal dihapus',
                        'alert-type' => 'error'
                    );
                return redirect()->back()->with($notification);
                }
        }
    }

