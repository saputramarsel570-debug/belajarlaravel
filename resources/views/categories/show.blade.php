@extends('layouts.app')
@section('content')
    <div class="container">
        <h3>Detail Category</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">ID</th>
                <th width="10px">:</th>
                <td>{{ $category->id }}</td>
            </tr>
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $category->name }}</td>
            </tr>
            <tr>
                <th width="25%">Slug</th>
                <th width="10px">:</th>
                <td>{{ $category->slug }}</td>
            </tr>
            <tr>
                <th width="25%">Create At</th>
                <th width="10px">:</th>
                <td>{{ Carbon\Carbon::parse( $category->created_at)->isoFormat('DD MM Y')}}</td>
            </tr>
            <tr>
                <th width="25%">Update At</th>
                <th width="10px">:</th>
                <td>{{ Carbon\Carbon::parse( $category->created_at)->isoFormat('DD MM Y')}}</td>
            </tr>
        </table>

        <div class="mt-3">
            <a href="{{ route('category.index') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
@endsection