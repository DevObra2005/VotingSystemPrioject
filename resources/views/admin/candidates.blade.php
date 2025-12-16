@extends('layout.admin')
@section('content')
@include('layout.alert')

<div class="container">
  <h3 class="fw-bold">Candidates Management</h3>
  <p class="mb-4">Manage candidates for elections.</p>

  <!-- Create Candidate Button -->
  <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createCandidateModal">
    <i class="bi bi-plus-lg"></i> Add Candidate
  </button>

  @include('layout.add_candidate_modal')

  <!-- Candidates Table -->
  <div class="table-responsive rounded mt-3">
    <table class="table table-hover align-middle table-bordered">
      <thead class="table-primary">
        <tr>
          <th>Photo</th>
          <th>Name</th>
          <th>Election</th>
          <th>Position</th>
          <th>Description</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($candidates as $candidate)
          <tr>
            <td>
              @if($candidate->photo)
                <img src="{{ asset('storage/' . $candidate->photo) }}" width="50" height="50" class="rounded">
              @else
                <span class="text-muted">N/A</span>
              @endif
            </td>
            <td>{{ $candidate->name }}</td>
            <td>{{ $candidate->election->title}}</td>
            <td>{{ $candidate->position->name}}</td>
            <td>{{ $candidate->description ?? 'No Partylist' }}</td>
            <td class="text-center">

              <!-- Edit Button -->
              <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editCandidateModal{{ $candidate->candidate_id }}">
                <i class="bi bi-pencil"></i> Edit
              </button>

              <!-- Delete Form -->
              <form id="deleteForm{{ $candidate->candidate_id }}" action="{{ route('admin.candidates.destroy', $candidate->candidate_id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-danger btn-sm"onclick="confirmDelete({{ $candidate->candidate_id }})">
                  <i class="bi bi-trash"></i> Delete
                </button>
              </form>
            </td>
          </tr>

          <!-- Edit Candidate Modal -->
          @include('layout.edit_candidate_modal', ['candidate' => $candidate])
          
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted">No candidates found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
