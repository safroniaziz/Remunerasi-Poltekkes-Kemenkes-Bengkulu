{{--
    Partial baris kelas dari SIAKAD untuk modal pilih kelas (R01/R02).

    Props:
    - $kelasList: array hasil SiakadClient::getKelasPerkuliahan()
    - $existing:  array keyed by id_kls (dari R01/R02::whereIn(...)->pluck()->flip())
                  untuk mark kelas yg sudah tersimpan
    - $sksField:  'teori' atau 'praktikum' — key di sks_mk_info[...]
--}}
@forelse ($kelasList as $value)
    @php $alreadySaved = isset($existing[$value['id_kls']]); @endphp
    <tr @class(['bg-success' => $alreadySaved])>
        <td>
            <input type="checkbox" name="id_kelas[]"
                   value="{{ $value['id_kls'] }}" @disabled($alreadySaved)>
        </td>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $value['nama_mk'] }}</td>
        <td>{{ $value['jml_peserta'] }}</td>
        <td>{{ $value['kdpst'] }}</td>
        <td>{{ $value['kdjen'] }}</td>
        <td>{{ $value['semester'] }}</td>
        <td>{{ $value['sks_mk_info'][$sksField] ?? '-' }}</td>
    </tr>
@empty
    <tr><td colspan="8" class="text-danger text-center">Data Kosong</td></tr>
@endforelse
