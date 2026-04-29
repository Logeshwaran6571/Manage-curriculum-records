<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <p class="subtext mb-0 multi-line-subtext">
        <span><strong>Manage</strong> the course catalog with ease.</span>
        <span><strong>Filter departments</strong> and search every field instantly.</span>
        <span>Keep course details <strong>organized</strong> in one smart table.</span>
    </p>
    <div class="d-flex flex-wrap gap-3">
        <a href="<?= base_url('courses/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add Course
        </a>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-light">
            <i class="fas fa-chart-column me-2"></i>Dashboard
        </a>
    </div>
</div>

<div class="table-shell">
    <?php if (empty($courses)): ?>
        <div class="empty-state">
            <h3 class="mb-2" style="font-family: 'Space Grotesk', sans-serif;">No courses yet</h3>
            <p class="subtext mb-4">Start by adding your first course.</p>
            <a href="<?= base_url('courses/create') ?>" class="btn btn-primary">Create Course</a>
        </div>
    <?php else: ?>
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
            <div style="width: min(220px, 100%);">
                <select id="departmentFilter" class="form-select compact-filter-control compact-department-filter" aria-label="Filter by department">
                    <option value="">All departments</option>
                    <?php
                    $departments = array_values(array_unique(array_map(static fn($course) => $course['department'], $courses)));
                    sort($departments);
                    ?>
                    <?php foreach ($departments as $department): ?>
                        <option value="<?= esc($department) ?>"><?= esc($department) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="width: min(280px, 100%);">
                <input
                    type="text"
                    id="courseTableSearch"
                    class="form-control compact-filter-control compact-search-filter"
                    placeholder="Search all fields"
                    aria-label="Search all course fields"
                >
            </div>
        </div>
        <div class="table-responsive">
            <table id="coursesTable" class="table align-middle w-100">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Department</th>
                        <th>Semester</th>
                        <th>Credits</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course): ?>
                        <tr>
                            <td>
                                <div class="course-code mb-2">
                                    <i class="fas fa-hashtag"></i><?= esc($course['course_code']) ?>
                                </div>
                                <div class="course-name"><?= esc($course['course_name']) ?></div>
                            </td>
                            <td>
                                <span class="chip"><i class="fas fa-building-columns"></i><?= esc($course['department']) ?></span>
                            </td>
                            <td><strong>Semester <?= esc((string) $course['semester']) ?></strong></td>
                            <td><strong><?= esc((string) $course['credits']) ?> credits</strong></td>
                            <td>
                                <span class="status-badge <?= $course['status'] === 'Active' ? 'is-active' : 'is-inactive' ?>">
                                    <i class="fas fa-circle" style="font-size: 0.5rem;"></i><?= esc($course['status']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <button
                                        type="button"
                                        class="btn-action btn-preview preview-course-btn"
                                        title="Preview Course"
                                        data-course-code="<?= esc($course['course_code'], 'attr') ?>"
                                        data-course-name="<?= esc($course['course_name'], 'attr') ?>"
                                        data-department="<?= esc($course['department'], 'attr') ?>"
                                        data-semester="<?= esc((string) $course['semester'], 'attr') ?>"
                                        data-credits="<?= esc((string) $course['credits'], 'attr') ?>"
                                        data-status="<?= esc($course['status'], 'attr') ?>"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="<?= base_url('courses/edit/' . $course['id']) ?>" class="btn-action btn-edit" title="Edit Course">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <form
                                        action="<?= base_url('courses/delete/' . $course['id']) ?>"
                                        method="POST"
                                        data-confirm-submit="true"
                                        data-confirm-title="Delete course?"
                                        data-confirm-message="Are you sure you want to delete <?= esc($course['course_name'], 'attr') ?>? This action cannot be undone."
                                        data-confirm-button="Delete course"
                                    >
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-action btn-delete" title="Delete Course">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($courses)): ?>
<div class="preview-backdrop" id="coursePreviewBackdrop" aria-hidden="true">
    <div class="preview-dialog" role="dialog" aria-modal="true" aria-labelledby="coursePreviewTitle">
        <div class="preview-head">
            <div class="preview-head-main">
                <div class="preview-mark">
                    <i class="fas fa-eye"></i>
                </div>
                <div>
                    <h2 class="preview-title" id="coursePreviewTitle">Course Preview</h2>
                    <p class="subtext mb-0">Read-only course details.</p>
                </div>
            </div>
            <button type="button" class="preview-close" id="coursePreviewClose" aria-label="Close preview">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <div class="preview-hero">
            <div>
                <div class="preview-hero-label"><i class="fas fa-book-open"></i> Selected course</div>
                <p class="preview-hero-code" id="previewCourseCode">-</p>
                <p class="preview-hero-name" id="previewCourseName">-</p>
            </div>
            <div class="preview-status-pill" id="previewStatusPill">
                <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                <span id="previewStatus">-</span>
            </div>
        </div>
        <div class="preview-grid">
            <div class="preview-data-card">
                <span>Department</span>
                <strong id="previewDepartment">-</strong>
            </div>
            <div class="preview-data-card">
                <span>Semester</span>
                <strong id="previewSemester">-</strong>
            </div>
            <div class="preview-data-card">
                <span>Credits</span>
                <strong id="previewCredits">-</strong>
            </div>
            <div class="preview-data-card">
                <span>Status</span>
                <strong id="previewStatusCopy">-</strong>
            </div>
            <div class="preview-data-card is-wide">
                <span>Course overview</span>
                <strong id="previewSummary">-</strong>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const courseTable = $('#coursesTable').DataTable({
            pageLength: 8,
            lengthChange: false,
            searching: true,
            language: {
                paginate: {
                    previous: "<i class='fas fa-chevron-left'></i>",
                    next: "<i class='fas fa-chevron-right'></i>"
                }
            },
            columnDefs: [
                { orderable: false, searchable: false, targets: 5 }
            ],
            dom: 'rt<"d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mt-3"ip>'
        });

        $('#courseTableSearch').on('keyup change', function() {
            courseTable.search(this.value).draw();
        });

        $('#departmentFilter').on('change', function() {
            courseTable.column(1).search(this.value).draw();
        });

        const previewBackdrop = document.getElementById('coursePreviewBackdrop');
        const previewClose = document.getElementById('coursePreviewClose');
        const previewStatusPill = document.getElementById('previewStatusPill');

        if (previewBackdrop && previewBackdrop.parentElement !== document.body) {
            document.body.appendChild(previewBackdrop);
        }

        function closePreview() {
            previewBackdrop.classList.remove('show');
            previewBackdrop.setAttribute('aria-hidden', 'true');
        }

        $('.preview-course-btn').on('click', function() {
            const status = $(this).data('status');
            $('#previewCourseCode').text($(this).data('course-code'));
            $('#previewCourseName').text($(this).data('course-name'));
            $('#previewDepartment').text($(this).data('department'));
            $('#previewSemester').text('Semester ' + $(this).data('semester'));
            $('#previewCredits').text($(this).data('credits') + ' credits');
            $('#previewStatus').text(status);
            $('#previewStatusCopy').text(status);
            $('#previewSummary').text(
                $(this).data('course-name') +
                ' belongs to ' +
                $(this).data('department') +
                ', runs in semester ' +
                $(this).data('semester') +
                ', and carries ' +
                $(this).data('credits') +
                ' credits.'
            );

            previewStatusPill.classList.remove('is-active', 'is-inactive');
            previewStatusPill.classList.add(status === 'Active' ? 'is-active' : 'is-inactive');
            previewBackdrop.classList.add('show');
            previewBackdrop.setAttribute('aria-hidden', 'false');
        });

        previewClose.addEventListener('click', closePreview);
        previewBackdrop.addEventListener('click', function(event) {
            if (event.target === previewBackdrop) {
                closePreview();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && previewBackdrop.classList.contains('show')) {
                closePreview();
            }
        });
    });
</script>
<?php endif; ?>

<?= $this->endSection() ?>
