@extends('layout.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">Election Results</h3>
    </div>
    <p class="mb-4">Monitor vote counts for all elections.</p>

    <div class="accordion" id="electionsAccordion">
        @forelse($elections as $electionIndex => $election)
            <div class="accordion-item mb-3 shadow-sm rounded">
                <h2 class="accordion-header" id="heading{{ $electionIndex }}">
                    <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $electionIndex }}" aria-expanded="false" aria-controls="collapse{{ $electionIndex }}">
                        {{ $election->title }}
                    </button>
                </h2>

                <div id="collapse{{ $electionIndex }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $electionIndex }}" data-bs-parent="#electionsAccordion">
                    <div class="accordion-body">
                         <a href="{{ route('admin.reports.download', $election->election_id) }}" class="btn btn-danger mb-4">
                            <i class="bi bi-file-earmark-pdf"></i> Generate PDF Report
                        </a>
                        @foreach($election->positions as $position)
                            <div class="mb-5">
                                <h5 class="fw-bold">{{ $position->name }}</h5>
                                

                                @php
                                    $positionResults = $position->candidates->map(function($candidate) use ($election) {
                                        $votesCount = $candidate->votes->where('election_id', $election->election_id)->count();
                                        return (object)[
                                            'candidate' => $candidate,
                                            'total_votes' => $votesCount
                                        ];
                                    });

                                    $abstainVotes = \App\Models\Vote::where('position_id', $position->position_id)
                                        ->where('election_id', $election->election_id)
                                        ->whereNull('candidate_id')
                                        ->count();

                                    $totalVotes = $positionResults->sum('total_votes') + $abstainVotes;
                                    $maxVotes = $positionResults->max('total_votes');
                                    $colors = ['#0d6efd', '#20c997'];
                                @endphp

                                @if($positionResults->isEmpty() && $abstainVotes == 0)
                                    <p class="text-muted">No votes yet for this position.</p>
                                @else
                                    <table class="table table-hover table-bordered align-middle">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Candidate</th>
                                                <th>Total Votes</th>
                                                <th>Percentage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($positionResults as $index => $vote)
                                                @php
                                                    $candidate = $vote->candidate;
                                                    $percent = $totalVotes ? round(($vote->total_votes / $totalVotes) * 100, 2) : 0;
                                                    $isWinner = $vote->total_votes == $maxVotes && $vote->total_votes > 0;
                                                    $color = $isWinner ? '#198754' : $colors[$index % count($colors)];
                                                @endphp
                                                <tr @if($isWinner) class="table-success" @endif>
                                                    <td class="d-flex align-items-center">
                                                        <img src="{{ $candidate->photo ? asset('storage/'.$candidate->photo) : asset('images/default.png') }}" 
                                                             alt="{{ $candidate->name }}" 
                                                             class="rounded-circle me-2" 
                                                             style="width:40px; height:40px; object-fit:cover;">
                                                        {{ $candidate->name }}
                                                    </td>
                                                    <td>{{ $vote->total_votes }}</td>
                                                    <td style="width: 50%;">
                                                        <div class="progress" style="height: 25px; border-radius: 12px; background-color: #e9ecef;">
                                                            <div class="progress-bar" role="progressbar"
                                                                 style="width: {{ $percent }}%; background-color: {{ $color }}; border-radius: 12px;"
                                                                 aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                                                {{ $percent }}%
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach

                                            {{-- Abstain row --}}
                                            <tr class="table-secondary">
                                                <td class="fw-bold">Abstain</td>
                                                <td>{{ $abstainVotes }}</td>
                                                <td style="width: 50%;">
                                                    @php
                                                        $abstainPercent = $totalVotes ? round(($abstainVotes / $totalVotes) * 100, 2) : 0;
                                                    @endphp
                                                    <div class="progress" style="height: 25px; border-radius: 12px; background-color: #e9ecef;">
                                                        <div class="progress-bar bg-secondary" role="progressbar"
                                                             style="width: {{ $abstainPercent }}%; border-radius: 12px;"
                                                             aria-valuenow="{{ $abstainPercent }}" aria-valuemin="0" aria-valuemax="100">
                                                            {{ $abstainPercent }}%
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        @empty
            <p class="">No elections available.</p>
        @endforelse
    </div>
</div>
@endsection
