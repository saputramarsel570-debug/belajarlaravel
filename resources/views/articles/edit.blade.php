@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Article</h3>
    <a href="{{ route('articles.index') }}" class="btn btn-primary my-3">Kembali</a>
    

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('articles.update', $articles->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                   <div class="form-group mb-3">
                       <label for="title">Title</label>
                       <input type="text" name="title" id="title" class="form-control" value=" {{$articles->title}}">
                       @error('title')
                           <span class="text-danger"> {{ $message }} </span>
                       @enderror
                   </div>

                   <div class="form-group mb-3">
                    <label for="slug">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control" value=" {{ $articles->slug }} ">
                    @error('slug')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="content">Content</label>
                    <input type="text" name="content" id="content" class="form-control" value=" {{ $articles->content }}">
                    @error('content')
                    <span class="text-danger"> {{ $message }} </span>
                @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="author">Author</label>
                    <input type="text" name="author" id="author" class="form-control" value=" {{$articles->author}}">
                    @error('title')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="categor_id">Category ID</label>
                    <input type="text" name="category_id" id="category_id" class="form-control" value=" {{$articles->category_id}}">
                    @error('category_id')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                </form>
           </div> 
        </div>
    </div>
</div>
@endsection
