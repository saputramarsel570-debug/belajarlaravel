@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Add New Mobil</h3>

        <div class="row">
            <div class="col-md-6">
                <form action="{{ route('mobil.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card card-body">
                        <div class="form-group mb-3">
                            <label for="merek" class="form-label">Merek</label>
                            <input type="text" name="merek" id="merek" class="form-control" />
                            @error('merek')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="tipe" class="form-label">Tipe</label>
                            <input type="text" name="tipe" id="tipe" class="form-control" />
                            @error('tipe')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="warna" class="form-label">Warna</label>
                            <input type="text" name="warna" id="warna" class="form-control" />
                            @error('warna')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="jumlah_roda" class="form-label">Jumlah Roda</label>
                            <input type="number" name="jumlah_roda" id="jumlah_roda" class="form-control" />
                            @error('jumlah_roda')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="nomor_mesin" class="form-label">Nomor Mesin</label>
                            <input type="text" name="nomor_mesin" id="nomor_mesin" class="form-control" />
                            @error('nomor_mesin')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="gambar" class="form-label">Gambar</label>
                            <input type="url" name="gambar" id="gambar" class="form-control" />
                            @error('gambar')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{ route('mobil.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection