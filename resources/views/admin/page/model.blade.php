@extends('admin.includes.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Vehicle Models</h3>
                        <button class="btn btn-primary" data-toggle="modal" data-target="#createVehicleModal">
                            <i class="fas fa-plus"></i> Add New Vehicle
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped" id="vehicles-table">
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
                                                <img src="{{ asset('uploads/vehicles/' . $item->image) }}"
                                                    alt="{{ $item->name }}" width="60">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>

                                        {{-- Name --}}
                                        <td>{{ $item->name }}</td>

                                        {{-- Vehicle Status (popular/latest/upcoming) --}}
                                        <td>
                                            <span class="badge bg-info text-capitalize">
                                                {{ $item->status ?? 'N/A' }}
                                            </span>
                                        </td>

                                        {{-- Body Type --}}
                                        <td>{{ $item->body_type ?? '-' }}</td>

                                        {{-- Price Range --}}
                                        <td>
                                            @if ($item->min_price && $item->max_price)
                                                ₹{{ number_format($item->min_price) }}
                                                -
                                                ₹{{ number_format($item->max_price) }}
                                            @else
                                                <span class="text-muted">Not Set</span>
                                            @endif
                                        </td>

                                        {{-- Featured --}}
                                        <td>
                                            @if ($item->is_featured)
                                                <span class="badge bg-success">Yes</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>

                                        {{-- Active Status --}}
                                        <td>
                                            @if ($item->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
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
                                            No vehicles found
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

    <!-- Create/Edit Modal -->
    <div class="modal fade" id="vehicleModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Vehicle Details</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="vehicleForm">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                    <input type="hidden" name="id">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">Select Status</option>
                                        <option value="upcoming">Upcoming</option>
                                        <option value="latest">Latest</option>
                                        <option value="popular">Popular</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Body Type</label>
                                    <input type="text" name="body_type" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Launch Year</label>
                                    <input type="number" name="launch_year" class="form-control" min="1900"
                                        max="{{ date('Y') + 5 }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Minimum Price (₹)</label>
                                    <input type="number" name="min_price" class="form-control" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Maximum Price (₹)</label>
                                    <input type="number" name="max_price" class="form-control" step="0.01">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Meta Title</label>
                                    <input type="text" name="meta_title" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Meta Keywords</label>
                                    <input type="text" name="meta_keywords" class="form-control"
                                        placeholder="Separate with commas">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="2"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control-file" accept="image/*">
                            <small class="form-text text-muted">Max size: 2MB, Format: jpg, png, gif, svg</small>
                            <div id="imagePreview" class="mt-2"></div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" name="is_featured" class="form-check-input" value="1">
                                    <label class="form-check-label">Mark as Featured</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" name="is_active" class="form-check-input" value="1"
                                        checked>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this vehicle? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#vehicles-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('vehicles.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'image_preview',
                        name: 'image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'status_badge',
                        name: 'status'
                    },
                    {
                        data: 'body_type',
                        name: 'body_type'
                    },
                    {
                        data: 'price_range',
                        name: 'min_price'
                    },
                    {
                        data: 'featured_badge',
                        name: 'is_featured'
                    },
                    {
                        data: 'active_badge',
                        name: 'is_active'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [
                    [2, 'asc']
                ]
            });

            // Handle form submission
            $('#vehicleForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var id = $('input[name="id"]').val();
                var url = id ? '/admin/vehicles/' + id : '/admin/vehicles';
                var method = id ? 'PUT' : 'POST';

                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        if (response.success) {
                            $('#vehicleModal').modal('hide');
                            table.ajax.reload();
                            toastr.success(response.message);
                            $('#vehicleForm')[0].reset();
                            $('#imagePreview').empty();
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            var errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                toastr.error(value[0]);
                            });
                        } else {
                            toastr.error('An error occurred. Please try again.');
                        }
                    }
                });
            });

            // Edit button click
            $(document).on('click', '.edit-btn', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: 'vehicles/' + id + '/edit',
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            var vehicle = response.data;
                            $.each(vehicle, function(key, value) {
                                if (key === 'is_featured' || key === 'is_active') {
                                    $('[name="' + key + '"]').prop('checked', value ==
                                        1);
                                } else {
                                    $('[name="' + key + '"]').val(value);
                                }
                            });

                            // Show image preview
                            if (vehicle.image) {
                                $('#imagePreview').html(
                                    '<img src="/storage/' + vehicle.image +
                                    '" width="100" class="img-thumbnail">'
                                );
                            }

                            $('#vehicleModal .modal-title').text('Edit Vehicle');
                            $('#vehicleModal').modal('show');
                        }
                    }
                });
            });

            // View button click
            $(document).on('click', '.view-btn', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: 'vehicles/' + id,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            var vehicle = response.data;
                            // You can implement a view modal here
                            alert('Name: ' + vehicle.name + '\n' +
                                'Status: ' + (vehicle.status || 'N/A') + '\n' +
                                'Price: ₹' + (vehicle.min_price || '0') + ' - ₹' + (vehicle
                                    .max_price || '0'));
                        }
                    }
                });
            });

            // Delete button click
            var deleteId;
            $(document).on('click', '.delete-btn', function() {
                deleteId = $(this).data('id');
                $('#deleteModal').modal('show');
            });

            // Confirm delete
            $('#confirmDelete').click(function() {
                $.ajax({
                    url: '/vehicles/' + deleteId,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#deleteModal').modal('hide');
                            table.ajax.reload();
                            toastr.success(response.message);
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Failed to delete vehicle.');
                    }
                });
            });

            // Image preview
            $('input[name="image"]').change(function(e) {
                var file = e.target.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imagePreview').html(
                            '<img src="' + e.target.result + '" width="100" class="img-thumbnail">'
                        );
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Reset form when modal is closed
            $('#vehicleModal').on('hidden.bs.modal', function() {
                $('#vehicleForm')[0].reset();
                $('#imagePreview').empty();
                $('input[name="id"]').val('');
                $('#vehicleModal .modal-title').text('Add New Vehicle');
            });
        });
    </script>
@endpush
