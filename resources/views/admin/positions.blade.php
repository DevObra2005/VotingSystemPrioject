@extends('layout.admin')

@section('content')
  <h3 class="fw-bold">Positions</h3>
  <p class="mb-4">This is where you will manage election positions (President, Vice President, etc.).</p>

  <div class="container mt-4">
        <button class="btn btn-primary mb-5" data-bs-toggle="modal" data-bs-target="#addPositionModal">
            <i class="bi bi-plus-circle"></i> Add Position
        </button>
    
    @include('layout.add_position_modal')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="table-responsive rounded">
        <table class="table table-striped table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Position Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($positions as $index => $position)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $position->name }}</td>
                        <td class="d-flex gap-2">
                            <!-- Edit Button -->
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPositionModal{{ $position->id }}">
                                <i class="bi bi-pencil"></i> Edit
                            </button>

                            <!-- Delete Form -->
                            <form action="{{ route('admin.positions.destroy', $position->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editPositionModal{{ $position->id }}" tabindex="-1" aria-labelledby="editPositionModalLabel{{ $position->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.positions.update', $position->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header bg-warning text-dark">
                                        <h5 class="modal-title" id="editPositionModalLabel{{ $position->id }}">Edit Position</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="name{{ $position->id }}" class="form-label">Position Name</label>
                                            <input type="text" class="form-control" id="name{{ $position->id }}" name="name" value="{{ $position->name }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-warning">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
        </table>
    </div>
            
</div>

  
@endsection