@extends('admin.includes.app')

@section('content')
<div class="container-fluid">

    <a href="{{ route('banners.create') }}" class="btn btn-primary mb-3">Add Banner</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Banner</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($banners as $banner)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ asset('storage/'.$banner->banner) }}" width="120">
                    </td>
                    <td>
                        <span class="badge bg-{{ $banner->is_active ? 'success' : 'danger' }}">
                            {{ $banner->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('banners.edit', $banner) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('banners.destroy', $banner) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Delete this banner?')" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
