@extends('layouts.app')
@section('content')
    <div class="container">
        <h3>Detail Customers</h3>

        <table class="table table-bordered table-striped">
            <tr>
                <th width="25%">ID</th>
                <th width="10px">:</th>
                <td>{{ $customers->id }}</td>
            </tr>
            <tr>
                <th width="25%">Name</th>
                <th width="10px">:</th>
                <td>{{ $customers->name }}</td>
            </tr>
            <tr>
                <th width="25%">Address</th>
                <th width="10px">:</th>
                <td>{{ $customers->address }}</td>
            </tr>
            <tr>
                <th width="25%">Province</th>
                <th width="10px">:</th>
                <td>{{ $customers->province }}</td>
            </tr>
            <tr>
                <th width="25%">Create At</th>
                <th width="10px">:</th>
                <td>{{ Carbon\Carbon::parse( $customers->created_at)->isoFormat('DD MM Y')}}</td>
            </tr>
            <tr>
                <th width="25%">Update At</th>
                <th width="10px">:</th>
                <td>{{ Carbon\Carbon::parse( $customers->created_at)->isoFormat('DD MM Y')}}</td>
            </tr>
        </table>

        <div class="mt-3">
            <a href="{{ route('customers.index') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
@endsection