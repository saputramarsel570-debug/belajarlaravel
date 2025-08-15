@extends('layouts.app')
@section('content')
    <div class="container">
        <h3>Detail Suppliers</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->name }}</td>
            </tr>
            <tr>
                <th width="25%">Address</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->Address }}</td>
            </tr>
            <tr>
                <th width="25%">Province</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->province }}</td>
            </tr>
            <tr>
                <th width="25%">City</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->city }}</td>
            </tr>
            <tr>
                <th width="25%">Postcode</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->postcode }}</td>
            </tr>
            <tr>
                <th width="25%">Phone</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->phone }}</td>
            </tr>
            <tr>
                <th width="25%">fax</th>
                <th width="10px">:</th>
                <td>{{ $suppliers->fax }}</td>
            </tr>
      
        </table>

        <div class="mt-3">
            <a href="{{ route('suppliers.index') }}" class="btn btn-primary btn-sm">Kembali</a>
        </div>
    </div>
@endsection