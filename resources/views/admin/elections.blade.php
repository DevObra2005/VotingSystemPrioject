@extends('layout.admin')
@section('content')
@include('layout.alert')

<div class="container">
    <h3 class="fw-bold">Elections Management</h3>
    <p class="mb-4">Manage and create elections below.</p>

    <!-- Create Election Button -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createElectionModal">
        <i class="bi bi-plus-lg"></i> Create Election
    </button>

    @include('layout.create_election_modal')

    <!-- Elections Table -->
    <div class="table-responsive rounded mt-3">
        <table class="table table-hover align-middle table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($elections as $election)
                <tr>
                    <td>{{ $election->title }}</td>
                    <td>
                        @if($election->status === 'Upcoming')
                            <span class="badge bg-info text-dark">Upcoming</span>
                        @elseif($election->status === 'Ongoing')
                            <span class="badge bg-success">Ongoing</span>
                        @elseif($election->status === 'Completed')
                            <span class="badge bg-secondary">Completed</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($election->start_datetime)->format('M d, Y h:i A') }}</td>
                    <td>{{ \Carbon\Carbon::parse($election->end_datetime)->format('M d, Y h:i A') }}</td>
                    <td class="text-center">
                        <!-- Edit Button -->
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editElectionModal{{ $election->election_id }}">
                            <i class="bi bi-pencil"></i> Edit
                        </button>

                        <!-- Delete Form -->
                        <form id="deleteForm{{ $election->election_id }}" action="{{ route('admin.elections.destroy', $election->election_id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDelete({{ $election->election_id }})" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editElectionModal{{ $election->election_id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form action="{{ route('admin.elections.update', $election->election_id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-header bg-warning text-dark">
                                    <h5 class="modal-title">Edit Election</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="alert alert-warning m-3">
                                    <strong>Important:</strong> When editing this election, make sure the 
                                    Start Date and Time are set to a current date/time. Also, ensure the 
                                    End Date and Time are after the Start Date/Time to avoid conflicts and errors.
                                </div>


                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Election Title</label>
                                        <input type="text" name="title" class="form-control" value="{{ old('title', $election->title) }}" required>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col">
                                            <label class="form-label">Start Date</label>
                                            <input type="date" name="start_date" class="form-control" value="{{ old('start_date', \Carbon\Carbon::parse($election->start_datetime)->format('Y-m-d')) }}" required>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Start Time</label>
                                            <input type="time" name="start_time" class="form-control" value="{{ old('start_time', \Carbon\Carbon::parse($election->start_datetime)->format('H:i')) }}" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col">
                                            <label class="form-label">End Date</label>
                                            <input type="date" name="end_date" class="form-control" value="{{ old('end_date', \Carbon\Carbon::parse($election->end_datetime)->format('Y-m-d')) }}" required>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">End Time</label>
                                            <input type="time" name="end_time" class="form-control" value="{{ old('end_time', \Carbon\Carbon::parse($election->end_datetime)->format('H:i')) }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-warning">Update Election</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @empty
                <tr>
                    <td colspan="5" class="text-center">No elections found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if ($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        html: `
            <ul style="text-align:left;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        `,
        confirmButtonText: 'OK',
    });
</script>
@endif


<script>
document.addEventListener("DOMContentLoaded", function () {

    // --- APPLY MIN DATE TO ALL DATE FIELDS ---
    const today = new Date().toISOString().split("T")[0];
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.min = today;
    });

    // --- VALIDATION FOR ALL FORMS (CREATE + EDIT) ---
    document.querySelectorAll("form").forEach(form => {
        form.addEventListener("submit", function (e) {

            let startDate = form.querySelector('input[name="start_date"]');
            let startTime = form.querySelector('input[name="start_time"]');
            let endDate   = form.querySelector('input[name="end_date"]');
            let endTime   = form.querySelector('input[name="end_time"]');

            if (!startDate || !startTime || !endDate || !endTime) return; // skip forms without datetime fields

            let startDT = new Date(startDate.value + "T" + startTime.value);
            let endDT   = new Date(endDate.value + "T" + endTime.value);
            let now     = new Date();

            // --- START DATETIME CANNOT BE IN THE PAST ---
         if (startDT < now) {
            e.preventDefault(); // stop form submission
            Swal.fire({
                icon: 'error',
                title: 'Invalid Date & Time',
                text: 'Start date & time cannot be in the past.',
                confirmButtonColor: '#d33'
            });
            return;
        }


            // --- END MUST BE AFTER START ---
            if (endDT <= startDT) {
                e.preventDefault();
                alert("End date & time must be AFTER start date & time.");
                return;
            }
        });
    });

});
</script>


@endsection
