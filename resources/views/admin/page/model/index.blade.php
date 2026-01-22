@extends('admin.includes.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">

                        <h3 class="card-title">Model Management</h3>
                        <div class="card-tools">

                            <a href="{{ route('vehicles.create') }}" type="button" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add New Model
                            </a>
                        </div>
                    </div>
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card-body">
                        <table id="modelTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Body Type</th>
                                    <th>Price Range</th>
                                    <th>Featured</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $index => $item)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        {{-- Image --}}
                                        <td>
                                            @if ($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}" width="60">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>

                                        {{-- Name --}}
                                        <td>{{ $item->name }}</td>

                                        {{-- Vehicle Type Status --}}
                                        <td>
                                            <span class="badge badge-info text-capitalize">
                                                {{ $item->status ?? 'N/A' }}
                                            </span>
                                        </td>

                                        {{-- Body Type --}}
                                        <td>{{ $item->body_type ?? '-' }}</td>

                                        {{-- Price Range --}}
                                        <td>
                                            @if ($item->min_price && $item->max_price)
                                                ₹{{ number_format($item->min_price) }} -
                                                ₹{{ number_format($item->max_price) }}
                                            @else
                                                <span class="text-muted">Not Set</span>
                                            @endif
                                        </td>

                                        {{-- Featured --}}
                                        <td>
                                            @if ($item->is_featured)
                                                <span class="badge badge-success">Yes</span>
                                            @else
                                                <span class="badge badge-secondary">No</span>
                                            @endif
                                        </td>

                                        {{-- Active Status --}}
                                        <td>
                                            @if ($item->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td>
                                            <a href="{{ route('vehicles.edit', $item->id) }}"
                                                class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('vehicles.destroy', $item->id) }}" method="POST"
                                                style="display:inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">
                                            No vehicle models found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
