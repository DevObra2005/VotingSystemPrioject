@extends('layout.admin')

@section('content')
@include('layout.alert')

<div class="container mt-4">

    <!-- Page Header -->
    <div class="d-flex align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Voters Management</h3>
            <p class="mb-0">Manage and import voters from an Excel file (LRN, Name, Grade, Section).</p>
        </div>
    </div>

    <!-- Voter Statistics -->
    <div class="row mb-4 g-3">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 text-center bg-primary">
                <div class="card-body">
                    <small class="text-light">Total Voters</small>
                    <h4 class="fw-bold mt-2 text-light">{{ $totalVoters }}</h4>
                </div>
            </div>
        </div>
    </div>

    @include('layout.import_voter_modal')

     <button type="button" class="btn btn-success ms-auto" data-bs-toggle="modal" data-bs-target="#importVoterModal">
            <i class="bi bi-upload"></i> Import Voters
      </button>
      <form id="deleteAllVotersForm" action="{{ route('admin.voters.destroyAll') }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="button" class="btn btn-danger" onclick="confirmDeleteAll()">
                <i class="bi bi-trash"></i> Delete All Voters
            </button>
        </form>





    <!-- Search Filter -->
    <div class="my-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Search by Grade or Section...">
    </div>

    <!-- Accordion for Voters -->
    <div class="accordion" id="votersAccordion">

        @forelse($groupedVoters as $grade => $sections)
            
            <!-- Grade Header -->
            <h4 class="fw-bold mt-4 mb-2">Grade {{ $grade }}</h4>

            @foreach($sections as $section => $group)

                @php
                    $collapseId = "collapse_{$grade}_{$section}";
                    $headerClass = $colors[$section] ?? 'bg-light';
                @endphp

                <div class="accordion-item mb-3 shadow-sm border rounded voter-group"
                    data-grade="{{ $grade }}" data-section="{{ $section }}">

                    <h2 class="accordion-header d-flex align-items-center" id="heading_{{ $grade }}_{{ $section }}">
                        <button class="accordion-button collapsed {{ $headerClass }} fw-semibold flex-grow-1" type="button"
                                data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                aria-expanded="false" aria-controls="{{ $collapseId }}">
                            Grade {{ $grade }} - {{ $section }}
                            <span class="badge bg-primary ms-2">{{ $group->count() }} voters</span>
                        </button>

                        <!-- Per-section download button -->
                        <a href="{{ route('admin.voters.downloadSection', [$grade, $section]) }}"
                        class="btn btn-outline-primary btn-sm ms-2">
                            <i class="bi bi-download"></i> Download Credentials
                        </a>
                    </h2>

                    <div id="{{ $collapseId }}" class="accordion-collapse collapse"
                        aria-labelledby="heading_{{ $grade }}_{{ $section }}"
                        data-bs-parent="#votersAccordion">

                        <div class="accordion-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light text-uppercase">
                                        <tr>
                                            <th>LRN</th>
                                            <th>Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach($group as $voter)
                                            <tr>
                                                <td>{{ $voter->lrn }}</td>
                                                <td class="fw-semibold">{{ $voter->name }}</td>
                                                <td>
                                                    <form id="deleteForm{{ $voter->voter_id }}"
                                                        action="{{ route('admin.voters.destroy', $voter) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                                onclick="confirmDelete({{ $voter->voter_id }})"
                                                                class="btn btn-danger btn-sm">
                                                            <i class="bi bi-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>

            @endforeach

        @empty
            <div class="alert alert-warning text-center">
                No voters found. Upload an Excel file to add new voters.
            </div>
        @endforelse

    </div>


<!-- Search Script -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const query = this.value.toLowerCase();
    const groups = document.querySelectorAll('.voter-group');

    groups.forEach(group => {
        const grade = group.getAttribute('data-grade').toLowerCase();
        const section = group.getAttribute('data-section').toLowerCase();

        // Show group if either grade or section matches the query
        if (grade.includes(query) || section.includes(query)) {
            group.style.display = '';
        } else {
            group.style.display = 'none';
        }
    });

    // Optional: hide the grade header if none of its sections are visible
    const gradeHeaders = document.querySelectorAll('h4.fw-bold');
    gradeHeaders.forEach(header => {
        // The next siblings until next h4 are the sections
        let next = header.nextElementSibling;
        let anyVisible = false;

        while (next && next.tagName !== 'H4') {
            if (next.style.display !== 'none') {
                anyVisible = true;
                break;
            }
            next = next.nextElementSibling;
        }

        // Hide header if no sections visible
        header.style.display = anyVisible ? '' : 'none';
    });
});
</script>


<!-- SweetAlert2 Delete Confirmation -->
<script>
function confirmDelete(id) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm' + id).submit();
        }
    });
}

function confirmDeleteAll() {
    // Pass the count of voters from backend
    let votersCount = {{ $voters->count() }}; 

    if (votersCount === 0) {
        // Show error if no voters
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: 'There are no voters to delete.',
            confirmButtonColor: '#d33',
        });
    } else {
        // Show confirmation modal
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete all voters permanently!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete all!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form
                document.getElementById('deleteAllVotersForm').submit();
            }
        });
    }
}




</script>

@endsection
