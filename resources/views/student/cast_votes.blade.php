@extends('layout.student')
@section('content')

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.candidate-card {
    text-align: center;
    border: 2px solid transparent;
    border-radius: 12px;
    padding: 12px;
    cursor: pointer;
    transition: all 0.25s ease;
    background: #fff;
}
.candidate-card img {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
}
.candidate-card:hover {
    transform: translateY(-3px);
    border-color: #0d6efd;
    box-shadow: 0 4px 14px rgba(13, 110, 253, 0.25);
}
.candidate-card.selected {
    border-color: #0d6efd;
    background-color: #e9f3ff;
    position: relative;
}
.candidate-card.selected::after {
    content: "✔";
    position: absolute;
    top: 6px;
    right: 12px;
    font-size: 1.5rem;
    color: #0d6efd;
    font-weight: bold;
}
</style>

<div class="container py-4">

    <a href="{{ route('student.dashboard') }}" class="btn btn-primary mt-5 mb-3">
        Back to Dashboard
    </a>
    

    <div class="voting-header text-center bg-danger text-white py-2 mb-3 fw-bold fs-4">
        {{ $election->title }}
    </div>

    <div class="voting-subtext text-center mb-4">
        Please select one candidate for each position.<br>
        <em class="text-muted">Vote Wisely!</em>

    </div>

    <form id="voteForm" action="{{ route('student.vote.submit', $election->election_id) }}" method="POST">
        @csrf

        @foreach($positions as $position)
            <div class="position-section mb-4 border rounded shadow-sm">
                <div class="position-header bg-primary text-white px-3 py-2 fw-bold">
                    {{ $position->name }}
                    <span class="d-block fs-6">Select 1 Candidate</span>
                </div>

                <div class="row text-center p-3">

                    @if($position->candidates->isEmpty())
                        <div class="col-12 text-center text-muted">
                            No candidates available for this position.
                        </div>
                    @else
                        @foreach($position->candidates as $candidate)
                            <div class="col-md-4 col-sm-6 col-12 mb-3">
                                <div class="candidate-card"
                                     data-position="{{ $position->position_id }}"
                                     onclick="selectCandidate(this)">

                                    <img src="{{ $candidate->photo ? asset('storage/'.$candidate->photo) : asset('images/default.png') }}"
                                         alt="{{ $candidate->name }}">

                                    <h6 class="mt-2 fw-bold">{{ $candidate->name }}</h6>

                                    <p class="mb-0 text-muted">
                                        {{ $candidate->description ?? 'No Partylist' }}
                                    </p>

                                    <input type="radio"
                                           name="votes[{{ $position->position_id }}]"
                                           value="{{ $candidate->candidate_id }}"
                                           class="d-none">
                                </div>
                            </div>
                        @endforeach
                    @endif

                </div>
            </div>
        @endforeach

        <div class="text-center mt-3">
            <button type="button" class="btn btn-danger px-4 py-2 fw-bold" onclick="confirmClearVotes()">
                Clear Vote
            </button>
        </div>

        <div class="text-center mt-3">
            <button type="button" class="btn btn-primary px-5 py-2 fw-bold"
                id="submitVoteBtn" disabled onclick="confirmSubmitVote()">
                Submit Vote
            </button>
        </div>

    </form>
</div>

<script>
const selectedCandidates = {};

// Select Candidate
function selectCandidate(card) {
    const position = card.dataset.position;

    document.querySelectorAll(`.candidate-card[data-position="${position}"]`)
        .forEach(c => {
            c.classList.remove('selected');
            c.querySelector('input[type=radio]').checked = false;
        });

    card.classList.add('selected');
    card.querySelector('input[type=radio]').checked = true;

    selectedCandidates[position] = true;

   
    document.getElementById('submitVoteBtn').disabled = false;
}

// SweetAlert Clear Votes
function confirmClearVotes() {
    Swal.fire({
        title: "Clear All Votes?",
        text: "This will remove ALL your selected candidates.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, clear all",
        cancelButtonText: "Cancel",
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            clearVotes();
            Swal.fire("Cleared!", "Your selections have been reset.", "success");
        }
    });
}

// Actual clear votes function
function clearVotes() {
    document.querySelectorAll('.candidate-card').forEach(card => {
        card.classList.remove('selected');
        card.querySelector('input[type=radio]').checked = false;
    });

    for (let key in selectedCandidates) {
        delete selectedCandidates[key];
    }

    document.getElementById('submitVoteBtn').disabled = true;
}

// SweetAlert Submit Confirmation
function confirmSubmitVote() {
    Swal.fire({
        title: "Submit Your Vote?",
        text: "You will NOT be able to change your vote afterward.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, submit",
        cancelButtonText: "Cancel",
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById("voteForm").submit();
        }
    });
}
</script>

@endsection
