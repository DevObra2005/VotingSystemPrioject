@extends('layout.admin')

@section('content')

<div class="container">
  <h3 class="fw-bold">Elections Management</h3>
  <p class="mb-4">This is where you will manage and create elections.</p>

  <!-- Create Election Button -->
  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createElectionModal">
    <i class="bi bi-plus-lg"></i> Create Election
  </button>

  @include('layout.create_election_modal')

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <!-- Elections Table -->
  <div class="table-responsive rounded mt-3">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-primary">
        <tr>
          <th>Title</th>
          <th>Status</th>
          <th>Start Date</th>
          <th>End Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      @foreach($elections as $index => $election)
        <tr>
          <td>{{ $election->title }}</td>
          <td>{{ $election->status }}</td>
          <td>{{ $election->start_date }}</td>
          <td>{{ $election->end_date }}</td>
          <td class="text-center">

            <!-- Edit Button -->
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editElectionModal{{ $election->id }}">
              <i class="bi bi-pencil"></i> Edit
            </button>

            <!-- Delete Form -->
            <form action="{{ route('admin.elections.destroy', $election->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">
                <i class="bi bi-trash"></i> Delete
              </button>
            </form>
          </td>
        </tr>

        <!-- Edit Modal  -->
<div class="modal fade" id="editElectionModal{{ $election->id }}" tabindex="-1" aria-labelledby="editElectionModalLabel{{ $election->id }}" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('admin.elections.update', $election->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Modal Header -->
        <div class="modal-header bg-warning text-dark">
          <h5 class="modal-title" id="editElectionModalLabel{{ $election->id }}">Edit Election</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">
          <!-- Election Title -->
          <div class="mb-3">
            <label for="title{{ $election->id }}" class="form-label">Election Title</label>
            <input type="text" class="form-control" id="title{{ $election->id }}" name="title" value="{{ $election->title }}" required>
          </div>

          <!-- Start Date -->
          <div class="mb-3">
            <label for="startDate{{ $election->id }}" class="form-label">Start Date</label>
            <input type="date" class="form-control" id="startDate{{ $election->id }}" name="start_date" value="{{ $election->start_date }}" required>
          </div>

          <!-- End Date -->
          <div class="mb-3">
            <label for="endDate{{ $election->id }}" class="form-label">End Date</label>
            <input type="date" class="form-control" id="endDate{{ $election->id }}" name="end_date" value="{{ $election->end_date }}" required>
          </div>

          <!-- Status -->
          <div class="mb-3">
            <label for="status{{ $election->id }}" class="form-label">Status</label>
            <select name="status" id="status{{ $election->id }}" class="form-select" required>
              <option value="Upcoming" {{ $election->status === 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
              <option value="Ongoing" {{ $election->status === 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
              <option value="Completed" {{ $election->status === 'Completed' ? 'selected' : '' }}>Completed</option>
            </select>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-warning">Update Election</button>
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
