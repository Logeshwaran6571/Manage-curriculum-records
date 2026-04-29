<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$errors = session('errors') ?? [];
$departmentOptions = [
    'CSE' => 'Computer Science',
    'IT' => 'Information Technology',
    'ECE' => 'Electronics & Communication',
    'MECH' => 'Mechanical Engineering',
    'CIVIL' => 'Civil Engineering',
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <p class="subtext mb-0">Fill in the required course details and save.</p>
    <a href="<?= base_url('courses') ?>" class="btn btn-light">Back to List</a>
</div>

<div class="form-shell">
    <div class="form-panel">
        <div class="section-title mb-4">
            <div>
                <h2>Course details</h2>
            </div>
        </div>

        <form action="<?= base_url('courses/store') ?>" method="POST" id="courseForm" novalidate>
            <?= csrf_field() ?>

            <div class="field-grid">
                <div class="field-card">
                    <div class="field-label">
                        <label for="department">Department</label>
                        <span class="field-hint">Required</span>
                    </div>
                    <select name="department" id="department" class="form-select validate-field <?= isset($errors['department']) ? 'is-invalid' : '' ?>" required>
                        <option value="">Select department</option>
                        <?php foreach ($departmentOptions as $value => $label): ?>
                            <option value="<?= esc($value) ?>" <?= old('department') === $value ? 'selected' : '' ?>>
                                <?= esc($label) ?> (<?= esc($value) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">Please select a department.</div>
                </div>

                <div class="field-card">
                    <div class="field-label">
                        <label for="course_name">Course name</label>
                        <span class="field-hint">Generated from department</span>
                    </div>
                    <select name="course_name" id="course_name" class="form-select validate-field <?= isset($errors['course_name']) ? 'is-invalid' : '' ?>" required disabled>
                        <option value="">Select department first</option>
                    </select>
                    <div class="invalid-feedback">Please select a course.</div>
                </div>

                <div class="field-card">
                    <div class="field-label">
                        <label for="course_code_display">Course code</label>
                        <span class="field-hint">Auto-generated</span>
                    </div>
                    <input type="text" id="course_code_display" class="form-control" value="<?= esc(old('course_code')) ?>" readonly>
                    <input type="hidden" name="course_code" id="course_code_hidden" value="<?= esc(old('course_code')) ?>">
                    <div class="subtext mt-2">A code appears once department and course name are selected.</div>
                </div>

                <div class="field-card">
                    <div class="field-label">
                        <label for="status">Status</label>
                        <span class="field-hint">Required</span>
                    </div>
                    <select name="status" id="status" class="form-select validate-field <?= isset($errors['status']) ? 'is-invalid' : '' ?>" required>
                        <option value="Active" <?= old('status', 'Active') === 'Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Inactive" <?= old('status') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                    <div class="invalid-feedback">Please choose a status.</div>
                </div>

                <div class="field-card">
                    <div class="field-label">
                        <label for="semester">Semester</label>
                        <span class="field-hint">1 to 8</span>
                    </div>
                    <select name="semester" id="semester" class="form-select validate-field <?= isset($errors['semester']) ? 'is-invalid' : '' ?>" required>
                        <option value="">Select semester</option>
                        <?php for ($i = 1; $i <= 8; $i++): ?>
                            <option value="<?= $i ?>" <?= old('semester') == $i ? 'selected' : '' ?>>Semester <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                    <div class="invalid-feedback">Please select a semester.</div>
                </div>

                <div class="field-card">
                    <div class="field-label">
                        <label for="credits">Credits</label>
                        <span class="field-hint">1 to 5</span>
                    </div>
                    <select name="credits" id="credits" class="form-select validate-field <?= isset($errors['credits']) ? 'is-invalid' : '' ?>" required>
                        <option value="">Select credits</option>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <option value="<?= $i ?>" <?= old('credits') == $i ? 'selected' : '' ?>><?= $i ?> credit<?= $i > 1 ? 's' : '' ?></option>
                        <?php endfor; ?>
                    </select>
                    <div class="invalid-feedback">Please select credits.</div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-3 mt-4">
                <button type="submit" id="saveBtn" class="btn btn-primary" disabled>
                    <i class="fas fa-floppy-disk me-2"></i>Save Course
                </button>
                <a href="<?= base_url('courses') ?>" class="btn btn-light">Back to List</a>
            </div>
        </form>
    </div>

    <div class="side-panel d-flex flex-column gap-4">
        <div class="preview-card">
            <div class="eyebrow"><i class="fas fa-eye"></i> Live preview</div>
            <div class="preview-code" id="previewCode"><i class="fas fa-hashtag"></i><?= old('course_code') ? esc(old('course_code')) : 'Awaiting code' ?></div>
            <div class="preview-meta">
                <div class="preview-meta-item">
                    <span>Department</span>
                    <strong id="previewDepartment"><?= old('department') ? esc(old('department')) : 'Not selected' ?></strong>
                </div>
                <div class="preview-meta-item">
                    <span>Course</span>
                    <strong id="previewName"><?= old('course_name') ? esc(old('course_name')) : 'Not selected' ?></strong>
                </div>
                <div class="preview-meta-item">
                    <span>Semester</span>
                    <strong id="previewSemester"><?= old('semester') ? 'Semester ' . esc(old('semester')) : 'Not selected' ?></strong>
                </div>
                <div class="preview-meta-item">
                    <span>Credits</span>
                    <strong id="previewCredits"><?= old('credits') ? esc(old('credits')) . ' credits' : 'Not selected' ?></strong>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
const courseMap = {
    CSE: ['Python Programming', 'Data Structures', 'Artificial Intelligence', 'Computer Networks', 'Operating Systems', 'Software Engineering', 'Database Systems'],
    IT: ['Web Development', 'Cloud Computing', 'Cyber Security', 'Information Security', 'Digital Marketing', 'Human-Computer Interaction'],
    ECE: ['Digital Logic Design', 'Signals & Systems', 'Microprocessors', 'Satellite Communication', 'VLSI Design', 'Embedded Systems'],
    MECH: ['Thermodynamics', 'Fluid Mechanics', 'Strength of Materials', 'Manufacturing Processes', 'Robotics', 'Machine Design'],
    CIVIL: ['Surveying', 'Structural Analysis', 'Concrete Technology', 'Transportation Engineering', 'Environmental Engineering', 'Geotechnical Engineering']
};

const form = document.getElementById('courseForm');
const saveBtn = document.getElementById('saveBtn');
const departmentField = document.getElementById('department');
const courseField = document.getElementById('course_name');
const semesterField = document.getElementById('semester');
const creditsField = document.getElementById('credits');
const codeDisplay = document.getElementById('course_code_display');
const codeHidden = document.getElementById('course_code_hidden');
const fields = document.querySelectorAll('.validate-field');
const initialCourseName = <?= json_encode(old('course_name')) ?>;

function validateField(field) {
    const isValid = !field.hasAttribute('required') || Boolean(field.value);
    field.classList.toggle('is-invalid', !isValid);
    return isValid;
}

function updatePreview() {
    document.getElementById('previewCode').innerHTML = `<i class="fas fa-hashtag"></i>${codeHidden.value || 'Awaiting code'}`;
    document.getElementById('previewDepartment').textContent = departmentField.value || 'Not selected';
    document.getElementById('previewName').textContent = courseField.value || 'Not selected';
    document.getElementById('previewSemester').textContent = semesterField.value ? `Semester ${semesterField.value}` : 'Not selected';
    document.getElementById('previewCredits').textContent = creditsField.value ? `${creditsField.value} credits` : 'Not selected';
}

function checkFormValidity() {
    const valid = Array.from(fields).every((field) => field.disabled || validateField(field)) && Boolean(codeHidden.value);
    saveBtn.disabled = !valid;
}

function generateCode() {
    const department = departmentField.value;
    const course = courseField.value;

    if (department && course) {
        const initials = course.split(' ').map((word) => word.charAt(0)).join('').toUpperCase();
        const fallbackCode = `${department}-${initials}${Math.floor(100 + Math.random() * 900)}`;
        const existing = codeHidden.value && codeHidden.value.startsWith(`${department}-`) ? codeHidden.value : fallbackCode;
        codeDisplay.value = existing;
        codeHidden.value = existing;
    } else {
        codeDisplay.value = '';
        codeHidden.value = '';
    }

    updatePreview();
}

function populateCourses(selectedCourse = '') {
    const department = departmentField.value;
    const courses = courseMap[department] || [];

    courseField.innerHTML = courses.length ? '<option value="">Select course</option>' : '<option value="">Select department first</option>';
    courseField.disabled = !courses.length;

    courses.forEach((course) => {
        const option = document.createElement('option');
        option.value = course;
        option.textContent = course;
        if (course === selectedCourse) {
            option.selected = true;
        }
        courseField.appendChild(option);
    });
}

departmentField.addEventListener('change', () => {
    populateCourses();
    generateCode();
    checkFormValidity();
});

courseField.addEventListener('change', () => {
    generateCode();
    checkFormValidity();
});

[semesterField, creditsField].forEach((field) => {
    field.addEventListener('change', () => {
        updatePreview();
        checkFormValidity();
    });
});

fields.forEach((field) => {
    field.addEventListener('blur', () => validateField(field));
    field.addEventListener('change', () => checkFormValidity());
});

window.addEventListener('load', () => {
    populateCourses(initialCourseName || '');
    generateCode();
    updatePreview();
    checkFormValidity();
});
</script>

<?= $this->endSection() ?>
