@extends('layout.admin')

@section('content')
@include('layout.alert')
<h3 class="fw-bold">Positions</h3>
<p class="mb-4">Manage election positions (President, Vice President, etc.) grouped by election.</p>

<div class="container mt-4">
    <button class="btn btn-primary mb-5" data-bs-toggle="modal" data-bs-target="#addPositionModal">
        <i class="bi bi-plus-lg"></i> Add Position
    </button>

    @include('layout.add_position_modal')
    <div class="table-responsive rounded shadow-sm">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>Election</th>
                    <th>Positions</th>
                </tr>
            </thead>
            <tbody>
                @if($elections->isEmpty())
                    <tr>
                        <td colspan="3" class="text-center">No elections available.</td>
                    </tr>
                @endif
                @foreach($elections as $election)
                <tr>
                    <td class="fw-bold">{{ $election->title }}</td>
                    <td>
                        @php
                            $relatedPositions = $positions->where('election_id', $election->election_id);
                        @endphp

                        @if($relatedPositions->isNotEmpty())
                            <ul class="list-unstyled mb-0 text-start">
                                @foreach($relatedPositions as $position)
                                    <li class="d-flex justify-content-between align-items-center border-bottom pb-1">
                                        <span>{{ $position->name }}</span>
                                        <div class="d-flex gap-2">
                                            <!-- Edit Button -->
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPositionModal{{ $position->position_id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <!-- Delete Form -->
                                            <form id="deleteForm{{$position->position_id}}" action="{{ route('admin.positions.destroy', $position->position_id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete({{ $position->position_id }})" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </li>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editPositionModal{{ $position->position_id }}" tabindex="-1" aria-labelledby="editPositionModalLabel{{ $position->position_id}}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.positions.update', $position->position_id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header bg-warning text-dark">
                                                        <h5 class="modal-title" id="editPositionModalLabel{{ $position->position_id }}">Edit Position</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Election</label>
                                                            <select name="election_id" class="form-select" required>
                                                                <option value="" disabled>Select election</option>
                                                                @foreach($elections as $el)
                                                                    <option value="{{ $el->election_id }}" {{ $position->election_id == $el->election_id ? 'selected' : '' }}>
                                                                        {{ $el->title }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="name{{ $position->position_id }}" class="form-label">Position Name</label>
                                                            <input type="text" class="form-control" id="name{{ $position->position_id }}" name="name" value="{{ old('name', $position->name) }}" required>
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
                            </ul>
                        @else
                            <span class="text-muted fst-italic">No positions added yet.</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
