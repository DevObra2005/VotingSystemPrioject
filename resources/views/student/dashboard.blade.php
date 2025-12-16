@extends('layout.student')
@section('content')
@include('layout.alert')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <div class="text-center my-4">
                <h4 class="fw-bold text-primary mb-1">Welcome, {{ Auth::user()->name }}</h4>
                <h3 class="fw-semibold text-dark">Active Elections</h3>
            </div>

            <!-- Ongoing Elections Section -->
            @if($ongoingElections->count() > 0)
                @foreach($ongoingElections as $election)
                    <div class="card shadow-lg mb-4 border-0">
                        <div class="card-header bg-danger text-center text-light fw-bold fs-4">
                            {{ $election->title }}
                        </div>
                        <div class="card-body text-center">
                            <p class="lead mb-1">
                                Your vote is your voice — make it count! Support leaders who reflect your values 
                                and vision for a better school community.
                            </p>

                            <p class="text-muted mb-2">
                                <strong>Start:</strong> {{ \Carbon\Carbon::parse($election->start_datetime)->format('M d, Y h:i A') }} <br>
                                <strong>End:</strong> {{ \Carbon\Carbon::parse($election->end_datetime)->format('M d, Y h:i A') }}
                            </p>

                            <!-- Countdown Timer -->
                            <div class="alert alert-danger my-5">
                                <span class="fw-bold">Time Remaining: </span>
                                <span id="timer-{{ $election->election_id }}" class="fs-5 text-danger fw-bold"></span>
                            </div>
                            
                            <a href="{{ route('student.cast_votes', $election->election_id) }}" class="btn btn-primary btn-lg mt-3">
                                Vote Now
                            </a>
                        </div>
                    </div>

                    <!-- Timer Script -->
                    <script>
                        (function() {
                            const countdownDate{{ $election->election_id }} = new Date("{{ \Carbon\Carbon::parse($election->end_datetime)->format('Y-m-d H:i:s') }}").getTime();
                            const timerElement{{ $election->election_id }} = document.getElementById("timer-{{ $election->election_id }}");

                            const interval{{ $election->election_id }} = setInterval(function() {
                                const now = new Date().getTime();
                                const distance = countdownDate{{ $election->election_id }} - now;

                                if(distance < 0) {
                                    clearInterval(interval{{ $election->election_id }});
                                    timerElement{{ $election->election_id }}.innerHTML = "Election ended";
                                    return;
                                }

                                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                                timerElement{{ $election->election_id }}.innerHTML = days + "Day " + hours + "Hour "
                                    + minutes + "Minutes " + seconds + "Seconds ";
                            }, 1000);
                        })();
                    </script>

                @endforeach
            @else
                <div class="alert alert-secondary text-center">
                    No ongoing elections at the moment.
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
