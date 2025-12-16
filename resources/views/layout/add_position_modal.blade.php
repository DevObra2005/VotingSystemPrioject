<div class="modal fade" id="addPositionModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.positions.store') }}" method="POST">
        @csrf
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Add Position</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="election_id" class="form-label">Select Election</label>
            <select name="election_id" id="election_id" class="form-select" required>
                <option value="" disabled selected>Select election</option>
                @foreach($elections as $election)
                    <option value="{{ $election->election_id }}">{{ $election->title }}</option>
                @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label for="name" class="form-label">Position Name</label>
            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Position</button>
        </div>
      </form>
    </div>
  </div>
</div>
