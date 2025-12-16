@extends('layout.admin')
@section('content')
@include('layout.alert')
    <h3 class="fw-bold">Dashboard</h3>
    <h3 class="lead mb-4">Welcome, {{ Auth::user()->name }}</h3>

    <div class="d-flex gap-3 mb-4">
      <div class="card-blue p-3 flex-fill">
        <small>Total Voters</small>
        <div class="metric-number">{{ $totalVoters }}</div>
      </div>
      <div class="card-green p-3 flex-fill">
        <small>Active Election</small>
        <div class="metric-number">{{ $activeElections }}</div>
      </div>
      <div class="card-red p-3 flex-fill">
        <small>Completed Election</small>
        <div class="metric-number">{{ $totalElections }}</div>
      </div>
    </div>

    <div class="mt-4">
    <h6 class="fw-bold mb-3">Upcoming Elections</h6>

    <div class="table-responsive rounded">
        <table class="table table-hover align-middle table-bordered">
            <thead class="table-primary text-uppercase">
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Status</th>
                    <th scope="col">Start Date</th>
                    <th scope="col">End Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingElections as $election)
                    <tr>
                        <td class="fw-medium">{{ $election->title }}</td>
                        <td>
                            <span class="badge bg-info text-dark">Upcoming</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($election->start_date)->format('M d, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($election->end_date)->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-3">No upcoming elections.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
