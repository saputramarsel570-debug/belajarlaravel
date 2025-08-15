@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Product</h3>
    
    <a href="{{ route('product.create') }}" class="btn btn-primary my-3">
        <i class="fa-solid fa-plus me-1"></i> Add New product
    </a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Images</th>
                <th>Stock</th>
                <th>Unit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if ($product->isEmpty())
            <tr>
                <td colspan="5" class="text-center text-muted">Product is Empty</td>
            </tr>
            @endif

            @foreach ($product as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->suppliers_id }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->images }}</td>
                <td>{{ $item->stock }}</td>
                <td>{{ $item->unit }}</td>
                <td>
                    <a href="{{ route('product.show', $item->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-eye"></i> Show
                    </a>
                    
                    <a href="{{ route('product.edit', $item->id) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-pen"></i> Edit
                    </a>
                    
                    <a href="javascript:;" onclick="handleDelete({{ $item->id }})" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash"></i> Hapus
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<form action="" id="form-delete" method="POST">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    function handleDelete(id) {
        Swal.fire({
            title: "Apakah kamu yakin?",
            text: "Data yang dihapus tidak bisa dikembalikan",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#abd5bd",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.getElementById('form-delete');
                form.setAttribute('action','{{ url("/product") }}/' + id);
                form.submit();
            }
        });
    }
</script>
@endpush