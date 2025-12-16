<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $election->title }} - Election Report</title>
    <style>
        body { 
        font-family: sans-serif; 
        font-size: 12px; 
        line-height: 1.4; 
        color: #333; 
        }
        header { 
        text-align: center; 
        margin-bottom: 20px; 
        }
        header img { 
        max-width: 80px; 
        margin-bottom: 10px; 
    }
        h1 
        { font-size: 18px; 
        margin-bottom: 5px; 
    }
        h2 { 
        font-size: 14px; 
        margin-top: 20px; 
        margin-bottom: 5px; 
        }
        table { 
        width: 100%; 
        border-collapse: collapse; 
        margin-bottom: 15px; 
        }
        th, td { 
        border: 1px solid #333; 
        padding: 6px; 
        text-align: left; 
        }
        th { 
        background-color: #9ac2ffff; 
        }
        .winner { 
        background-color: #d4edda; 
        font-weight: bold;
        }
        .abstain { 
        background-color: #e9ecef;
        }
        footer { 
        margin-top: 50px; 
        text-align: center; 
        font-size: 11px; 
        }
        .signature { display: inline-block; 
        width: 45%; 
        text-align: center; 
        margin-top: 50px; 
        }
    </style>
</head>
<body>

<header>
  
    <img src="{{ public_path('images/PEDRO_ORATA_NHS_LOGO.png') }}" alt="Pedro Orata Logo" class="logo">
    <h1 class="fw-bold">PEDRO T. ORATA NATIONAL HIGHSCHOOL</h1>
    <p><strong>Election Report</strong></p>
</header>

<h2>Election: {{ $election->title }}</h2>
<p>Start Date: {{ \Carbon\Carbon::parse($election->start_datetime)->format('M d, Y h:i A') }} 
    | End Date: {{ \Carbon\Carbon::parse($election->end_datetime)->format('M d, Y h:i A') }}</p>

@foreach($election->positions as $position)
    <h2>Position: {{ $position->name }}</h2>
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
    @endphp

    <table>
        <thead>
            <tr>
                <th>Candidate</th>
                <th>Total Votes</th>
                <th>Percentage</th>
            </tr>
        </thead>
        <tbody>
            @foreach($positionResults as $vote)
                @php
                    $candidate = $vote->candidate;
                    $percent = $totalVotes ? round(($vote->total_votes / $totalVotes) * 100, 2) : 0;
                    $isWinner = $vote->total_votes == $maxVotes && $vote->total_votes > 0;
                @endphp
                <tr class="{{ $isWinner ? 'winner' : '' }}">
                    <td>{{ $candidate->name }}</td>
                    <td>{{ $vote->total_votes }}</td>
                    <td>{{ $percent }}%</td>
                </tr>
            @endforeach

            {{-- Abstain row --}}
            <tr class="abstain">
                <td>Abstain</td>
                <td>{{ $abstainVotes }}</td>
                <td>{{ $totalVotes ? round(($abstainVotes / $totalVotes) * 100, 2) : 0 }}%</td>
            </tr>
        </tbody>
    </table>
@endforeach

<footer>
    <div class="signature">
        ___________________________<br>
        SSLG Adviser
    </div>
    <div class="signature">
        ___________________________<br>
        School Principal
    </div>
</footer>

</body>
</html>
