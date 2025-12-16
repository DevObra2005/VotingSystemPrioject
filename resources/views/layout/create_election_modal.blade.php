<!-- Create Election Modal -->
<div class="modal fade" id="createElectionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('admin.elections.store') }}" method="POST">
        @csrf

        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Create Election</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="alert alert-warning m-3">
            <strong>Guide:</strong> 
            <ul class="mb-0">
                <li>Start Date/Time must be in the future.</li>
                <li>End Date/Time must be after the Start Date/Time.</li>
                <li>Ensure the election duration is correct before saving.</li>
            </ul>
        </div>


        <div class="modal-body">
          <!-- Election Title -->
          <div class="mb-3">
            <label class="form-label text-">Election Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
          </div>

          <!-- Start Date & Time -->
          <div class="row mb-3">
            <div class="col">
              <label class="form-label">Start Date</label>
              <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
            </div>
            <div class="col">
              <label class="form-label">Start Time</label>
              <input type="time" name="start_time" class="form-control" value="{{ old('start_time') }}" required>
            </div>
          </div>

          <!-- End Date & Time -->
          <div class="row mb-3">
            <div class="col">
              <label class="form-label">End Date</label>
              <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
            </div>
            <div class="col">
              <label class="form-label">End Time</label>
              <input type="time" name="end_time" class="form-control" value="{{ old('end_time') }}" required>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Create Election</button>
        </div>

      </form>
    </div>
  </div>
</div>
