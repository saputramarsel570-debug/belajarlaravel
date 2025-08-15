@extends('layouts.app')
@section('content')
    <div class="container">
        <h3>Detail Product</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $product->name }}</td>
            </tr>
            <tr>
                <th width="25%">Images</th>
                <th width="10px">:</th>
                <td>{{ $product->images }}</td>
            </tr>
            <tr>
                <th width="25%">Stock</th>
                <th width="10px">:</th>
                <td>{{ $product->stock }}</td>
            </tr>
            <tr>
                <th width="25%">unit</th>
                <th width="10px">:</th>
                <td>{{ $product->unit }}</td>
            </tr>
            <tr>
                <th width="25%">Price</th>
                <th width="10px">:</th>
                <td>{{ $product->price }}</td>
            </tr>
            <tr>
                <th width="25%">Discount</th>
                <th width="10px">:</th>
                <td>{{ $product->discount }}</td>
            </tr>
            <tr>
                <th width="25%">Description</th>
                <th width="10px">:</th>
                <td>{{ $product->descrition }}</td>
            </tr>
        </table>

        <div class="mt-3">
            <a href="{{ route('product.index') }}" class="btn btn-primary btn-sm">Kembali</a>
        </div>
    </div>
@endsection