<!-- Create Candidate Modal -->
<div class="modal fade" id="createCandidateModal" tabindex="-1" aria-labelledby="createCandidateModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('admin.candidates.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Modal Header -->
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="createCandidateModalLabel">Add Candidate</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <!-- Modal Body -->
        <div class="modal-body">

          <!-- Election -->
          <div class="mb-3">
            <label for="election_id" class="form-label">Election</label>
            <select name="election_id" id="election_id" class="form-select" required>
              <option value="">-- Select Election --</option>
              @foreach($elections as $election)
                <option value="{{ $election->election_id }}" {{ old('election_id') == $election->election_id ? 'selected' : '' }}>
                  {{ $election->title }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Position -->
          <div class="mb-3">
            <label for="position_id" class="form-label">Position</label>
            <select name="position_id" id="position_id" class="form-select" required>
              <option value="">-- Select Position --</option>
              @foreach($positions as $pos)
                <option value="{{ $pos->position_id }}" data-election="{{ $pos->election_id }}" {{ old('position_id') == $pos->position_id ? 'selected' : '' }}>
                  {{ $pos->name }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Student Filters -->
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <select id="studentGrade" class="form-select">
                <option value="">All Grades</option>
                @foreach($students->pluck('grade')->unique() as $g)
                  <option value="{{ $g }}">{{ $g }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <select id="studentSection" class="form-select">
                <option value="">All Sections</option>
                @foreach($students->pluck('section')->unique() as $s)
                  <option value="{{ $s }}">{{ $s }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <!-- Candidate / Student -->
          <div class="mb-3">
            <label for="voter_id" class="form-label">Candidate Name (Registered Students)</label>
            <select name="voter_id" id="voter_id" class="form-select" required>
              <option value="">-- Select Student --</option>
              @foreach($students as $student)
                <option value="{{ $student->voter_id }}" 
                        data-grade="{{ $student->grade }}" 
                        data-section="{{ $student->section }}">
                  {{ $student->name }} ({{ $student->lrn }})
                </option>
              @endforeach
            </select>
          </div>

          <!-- Description -->
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Name of Partylist">{{ old('description') }}</textarea>
          </div>

          <!-- Photo -->
          <div class="mb-3">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" name="photo" id="photo" class="form-control" accept="image/*">
          </div>

        </div>

        <!-- Modal Footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Add Candidate</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  // ---------------- POSITION FILTER ----------------
  const electionSelect = document.getElementById("election_id");
  const positionSelect = document.getElementById("position_id");
  const allPositions = Array.from(positionSelect.querySelectorAll("option")).filter(opt => opt.value !== "");
  const oldPosition = "{{ old('position_id') }}";

  function filterPositions() {
      const selectedElection = electionSelect.value;
      positionSelect.innerHTML = '<option value="">-- Select Position --</option>';
      allPositions.forEach(opt => {
          if (opt.dataset.election === selectedElection) {
              positionSelect.appendChild(opt);
          }
      });
      if (oldPosition) positionSelect.value = oldPosition;
  }
  filterPositions();
  electionSelect.addEventListener('change', () => {
      filterPositions();
      filterStudents(); // refresh students on election change
  });

  // ---------------- STUDENT FILTER ----------------
  const voterSelect = document.getElementById("voter_id");
  const allStudents = Array.from(voterSelect.querySelectorAll("option")).filter(opt => opt.value !== "");
  const gradeDropdown = document.getElementById("studentGrade");
  const sectionDropdown = document.getElementById("studentSection");
  sectionDropdown.disabled = true;

  // Prepare assigned candidates grouped by election from backend
  const assignedCandidates = @json($candidates->groupBy('election_id')->map(fn($group) => $group->pluck('voter_id')));

  function updateSectionsByGrade(selectedGrade) {
      sectionDropdown.innerHTML = '<option value="">Select Section</option>';
      if (!selectedGrade) {
          sectionDropdown.disabled = true;
          return;
      }
      sectionDropdown.disabled = false;
      const sections = [...new Set(allStudents.filter(s => s.dataset.grade === selectedGrade).map(s => s.dataset.section))];
      sections.forEach(sec => sectionDropdown.innerHTML += `<option value="${sec}">${sec}</option>`);
  }

  function filterStudents() {
      const grade = gradeDropdown.value;
      const section = sectionDropdown.value;
      const selectedElection = electionSelect.value;

      voterSelect.innerHTML = '<option value="">-- Select Student --</option>';

      allStudents.forEach(opt => {
          const gradeMatch = !grade || opt.dataset.grade === grade;
          const sectionMatch = !section || opt.dataset.section === section;
          const notAssigned = !selectedElection || !(assignedCandidates[selectedElection] ?? []).includes(opt.value);

          if (gradeMatch && sectionMatch && notAssigned) {
              voterSelect.appendChild(opt);
          }
      });
  }

  gradeDropdown.addEventListener("change", () => {
      updateSectionsByGrade(gradeDropdown.value);
      sectionDropdown.value = "";
      filterStudents();
  });
  sectionDropdown.addEventListener("change", filterStudents);

  // Initial filter
  filterStudents();
</script>
