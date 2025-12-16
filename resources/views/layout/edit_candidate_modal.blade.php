<!-- Edit Candidate Modal -->
<div class="modal fade" id="editCandidateModal{{ $candidate->candidate_id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('admin.candidates.update', $candidate->candidate_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-header bg-warning text-dark">
          <h5 class="modal-title">Edit Candidate</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          <!-- Election -->
          <div class="mb-3">
            <label class="form-label">Election</label>
            <select name="election_id" id="edit_election_{{ $candidate->candidate_id }}" class="form-select" required>
              <option value="">-- Select Election --</option>
              @foreach($elections as $e)
                <option value="{{ $e->election_id }}" {{ $candidate->election_id == $e->election_id ? 'selected' : '' }}>
                  {{ $e->title }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Position -->
          <div class="mb-3">
            <label class="form-label">Position</label>
            <select name="position_id" id="edit_position_{{ $candidate->candidate_id }}" class="form-select" required>
              <option value="">-- Select Position --</option>
              @foreach($positions as $pos)
                <option value="{{ $pos->position_id }}" data-election="{{ $pos->election_id }}" {{ $candidate->position_id == $pos->position_id ? 'selected' : '' }}>
                  {{ $pos->name }}
                </option>
              @endforeach
            </select>
          </div>

          <!-- Student Filters -->
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <select id="edit_grade_{{ $candidate->candidate_id }}" class="form-select">
                <option value="">All Grades</option>
                @foreach($students->pluck('grade')->unique() as $grade)
                  <option value="{{ $grade }}">{{ $grade }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <select id="edit_section_{{ $candidate->candidate_id }}" class="form-select" disabled>
                <option value="">All Sections</option>
              </select>
            </div>
          </div>

          <!-- Candidate -->
          <div class="mb-3">
            <label class="form-label">Candidate Name</label>
            <select name="voter_id" id="edit_student_{{ $candidate->candidate_id }}" class="form-select" required>
              <option value="">-- Select Student --</option>
              @foreach($students as $s)
                <option value="{{ $s->voter_id }}" data-grade="{{ $s->grade }}" data-section="{{ $s->section }}" {{ $candidate->voter_id == $s->voter_id ? 'selected' : '' }}>
                  {{ $s->name }} ({{ $s->lrn }})
                </option>
              @endforeach
            </select>
          </div>

          <!-- Description -->
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ $candidate->description }}</textarea>
          </div>

          <!-- Photo -->
          <div class="mb-3">
            <label class="form-label">Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Update Candidate</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const candidateId = "{{ $candidate->candidate_id }}";

    const electionSelect = document.getElementById(`edit_election_${candidateId}`);
    const positionSelect = document.getElementById(`edit_position_${candidateId}`);
    const gradeSelect = document.getElementById(`edit_grade_${candidateId}`);
    const sectionSelect = document.getElementById(`edit_section_${candidateId}`);
    const studentList = document.getElementById(`edit_student_${candidateId}`);

    const allStudents = Array.from(studentList.querySelectorAll('option')).filter(o => o.value !== "");

    // Filter positions based on selected election
    function filterPositions() {
        const electionId = electionSelect.value;
        Array.from(positionSelect.options).forEach(opt => {
            if (opt.value === "") return;
            opt.hidden = opt.dataset.election !== electionId;
        });
        if (positionSelect.value && positionSelect.selectedOptions[0].hidden) {
            positionSelect.value = "";
        }
    }
    electionSelect.addEventListener("change", filterPositions);

    // Student section filter
    function updateSections() {
        sectionSelect.innerHTML = `<option value="">All Sections</option>`;
        const selectedGrade = gradeSelect.value;
        if (!selectedGrade) {
            sectionSelect.disabled = true;
            filterStudents();
            return;
        }
        sectionSelect.disabled = false;
        const sections = [...new Set(allStudents.filter(s => s.dataset.grade === selectedGrade).map(s => s.dataset.section))];
        sections.forEach(sec => sectionSelect.innerHTML += `<option value="${sec}">${sec}</option>`);
    }

    function filterStudents() {
        const g = gradeSelect.value;
        const s = sectionSelect.value;

        studentList.innerHTML = `<option value="">-- Select Student --</option>`;
        allStudents.forEach(opt => {
            const matchGrade = !g || opt.dataset.grade === g;
            const matchSection = !s || opt.dataset.section === s;
            if (matchGrade && matchSection) studentList.appendChild(opt);
        });
    }

    gradeSelect.addEventListener("change", () => { updateSections(); sectionSelect.value = ""; filterStudents(); });
    sectionSelect.addEventListener("change", filterStudents);

    // Initial setup
    filterPositions();
    updateSections();
    filterStudents();
});
</script>
