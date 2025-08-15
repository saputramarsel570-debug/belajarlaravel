@extends('layouts.app')
@section('content')
    <div class="container">
        <h3>Detail Article</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">ID</th>
                <th width="10px">:</th>
                <td>{{ $articles->id }}</td>
            </tr>
            <tr>
                <th width="25%">Title</th>
                <th width="10px">:</th>
                <td>{{ $articles->title }}</td>
            </tr>
            <tr>
                <th width="25%">Slug</th>
                <th width="10px">:</th>
                <td>{{ $articles->slug }}</td>
            </tr>
            <tr>
                <th width="25%">Content</th>
                <th width="10px">:</th>
                <td>{{ $articles->content }}</td>
            </tr>
            <tr>
                <th width="25%">Author</th>
                <th width="10px">:</th>
                <td>{{ $articles->author }}</td>
            </tr>
            <tr>
                <th width="25%">Create At</th>
                <th width="10px">:</th>
                <td>{{ Carbon\Carbon::parse( $articles->created_at)->isoFormat('DD MM Y')}}</td>
            </tr>
        </table>

        <div class="mt-3">
            <a href="{{ route('articles.index') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
@endsection