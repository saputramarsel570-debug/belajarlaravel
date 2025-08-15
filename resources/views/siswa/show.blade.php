@extends('layouts.app')
@section('content')
    <div class="container">
        <h3>Detail Siswa</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">Nama</th>
                <th width="10px">:</th>
                <td>{{ $siswa->nama }}</td>
            </tr>
            <tr>
                <th width="25%">Umur</th>
                <th width="10px">:</th>
                <td>{{ $siswa->umur }}</td>
            </tr>
            <tr>
                <th width="25%">NIS</th>
                <th width="10px">:</th>
                <td>{{ $siswa->nis }}</td>
            </tr>
            <tr>
                <th width="25%">Jenis Kelamin</th>
                <th width="10px">:</th>
                <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan'}}</td>
            </tr>
            <tr>
                <th width="25%">Tempat Tanggal Lahir</th>
                <th width="10px">:</th>
                <td>{{ $siswa->tempat_lahir }}, {{ Carbon\Carbon::parse( $siswa->tanggal_lahir)->isoFormat('DD MM Y')}}</td>
            </tr>
            <tr>
                <th width="25%">No Telp</th>
                <th width="10px">:</th>
                <td>{{ $siswa->no_telp }}</td>
            </tr>
            <tr>
                <th width="25%">Dibuat pada</th>
                <th width="10px">:</th>
                <td>{{ Carbon\Carbon::parse($siswa->created_at)->isoFormat('DD/MM/Y') }}</td>
            </tr>
            <tr> 
                <th width="25%">Diperbarui pada</th>
                <th width="10px">:</th>
                <td>{{ Carbon\Carbon::parse($siswa->created_at)->isoFormat('DD/MM/Y') }}</td>
            </tr>
        </table>

        <div class="mt-3">
            <a href=" {{ route('siswa.index') }} " class="btn btn-primary btn-sm">Kembali</a>
        </div>
    </div>
@endsection