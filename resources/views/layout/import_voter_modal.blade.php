<div class="modal fade" id="importVoterModal" tabindex="-1" aria-labelledby="importVoterModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="importForm" action="{{ route('admin.voters.import') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="importVoterModalLabel">
            <i class="bi bi-file-earmark-spreadsheet me-2"></i>Import Voters
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <p class="mb-3">Choose an Excel file to import voter data. Accepted formats: <strong>.xlsx</strong>, <strong>.xls</strong>.</p>
          
          <div class="input-group">
            <input type="file" name="file" id="voterFile" class="form-control" accept=".xlsx,.xls,.csv,.ods,.tsv">
            <label class="input-group-text" for="file">Browse</label>
          </div>
          <small class="text-muted mt-2 d-block">Make sure your file follows the correct template to avoid errors.</small>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

          <button type="submit" class="btn btn-success" id="importBtn">
              <span id="importText">Import</span>
              <span class="spinner-border spinner-border-sm d-none ms-2" id="importSpinner"></span>
          </button>
        </div>

      </div>
    </form>
  </div>
</div>

<script>
document.getElementById("importForm").addEventListener("submit", function() {
    const btn = document.getElementById("importBtn");

    document.getElementById("importText").classList.add("d-none");
    document.getElementById("importSpinner").classList.remove("d-none");

    btn.classList.add("btn-loading");
});

document.getElementById("importForm").addEventListener("submit", function(event) {
    const fileInput = document.getElementById("voterFile");
    const btn = document.getElementById("importBtn");
    const btnText = document.getElementById("importText");
    const btnSpinner = document.getElementById("importSpinner");

    // Check if no file is selected
    if (!fileInput.value) {
        event.preventDefault();  // stop form submit

      
        btnSpinner.classList.add("d-none");
        btnText.classList.remove("d-none");
        btn.classList.remove("btn-loading");

        Swal.fire({
            icon: 'error',
            title: 'No File Selected',
            text: 'Please choose an Excel file before importing.',
            confirmButtonColor: '#0d6efd'
        });

        return;
    }

    // ✔ If file is selected → show spinner ONLY here
    btnText.classList.add("d-none");
    btnSpinner.classList.remove("d-none");
    btn.classList.add("btn-loading");
});
</script>
