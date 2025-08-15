@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Mobil</h3>
    <a href="{{ route('mobil.index') }}" class="btn btn-primary my-3">Kembali</a>
    

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('mobil.update', $mobil->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                   <div class="form-group mb-3">
                       <label for="merek">Merek</label>
                       <input type="text" name="merek" id="merek" class="form-control" value="{{ $mobil->merek }}">
                       @error('merek')
                           <span class="text-danger"> {{ $message }} </span>
                       @enderror
                   </div>

                   <div class="form-group mb-3">
                    <label for="tipe">Tipe</label>
                    <input type="text" name="tipe" id="tipe" class="form-control" value="{{ $mobil->tipe }}">
                    @error('tipe')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="warna">Warna</label>
                    <input type="text" name="warna" id="warna" class="form-control" value="{{ $mobil->warna }}">
                </div>

                <div class="form-group mb-3">
                    <label for="jumlah_roda">Jumlah Roda</label>
                    <input type="number" name="jumlah_roda" id="jumlah_roda" class="form-control" value="{{ $mobil->jumlah_roda }}">
                    @error('alamat')
                       <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                               
                <div class="form-group mb-3">
                    <label for="nomor_mesin">Nomor Mesin</label>
                    <input type="text" name="nomor_mesin" id="nomor_mesin" class="form-control" value="{{ $mobil->nomor_mesin }}">
                </div>
                <div class="form-group mb-3">
                    <label for="gambar">Gambar</label>
                    <input type="url" name="gambar" id="gambar" class="form-control" value="{{ $mobil->gambar }}">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                </form>
           </div> 
        </div>
    </div>
</div>
@endsection