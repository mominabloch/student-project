@extends('layouts.app')

@section('title', 'All Students - Student Management System')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-2 mb-md-0">
        <h2 class="fw-bold mb-1" style="color: var(--dark-blue);">
            <i class="bi bi-people-fill me-2" style="color: var(--crimson-red);"></i>Student Directory
        </h2>
        <p class="text-muted mb-0">Manage, view, edit, and organize all registered student records.</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="{{ route('students.create') }}" class="btn btn-crimson px-3 py-2 shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Add New Student
        </a>
    </div>
</div>

<!-- ========================================================================= -->
<!-- Summary Metric Cards                                                      -->
<!-- ========================================================================= -->
<div class="row g-3 mb-4">
    <!-- Total Students -->
    <div class="col-6 col-lg-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-title">Total Students</div>
                <div class="stat-value">{{ $totalStudents }}</div>
            </div>
            <div class="stat-icon" style="background-color: var(--dark-blue-light); color: var(--dark-blue);">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
        </div>
    </div>

    <!-- Male Students -->
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-blue d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-title">Male Students</div>
                <div class="stat-value">{{ $maleStudents }}</div>
            </div>
            <div class="stat-icon" style="background-color: #E0F2FE; color: #0284C7;">
                <i class="bi bi-gender-male"></i>
            </div>
        </div>
    </div>

    <!-- Female Students -->
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-crimson d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-title">Female Students</div>
                <div class="stat-value">{{ $femaleStudents }}</div>
            </div>
            <div class="stat-icon" style="background-color: #FEE2E2; color: var(--crimson-red);">
                <i class="bi bi-gender-female"></i>
            </div>
        </div>
    </div>

    <!-- Registered Classes -->
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-teal d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-title">Active Classes</div>
                <div class="stat-value">{{ $totalClasses }}</div>
            </div>
            <div class="stat-icon" style="background-color: #CCFBF1; color: #0D9488;">
                <i class="bi bi-bookmark-star-fill"></i>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- Search and Filter Bar                                                     -->
<!-- ========================================================================= -->
<div class="card card-custom mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-center">
            <!-- Server-side Search Input -->
            <div class="col-md-6 col-lg-7">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" 
                           name="search" 
                           class="form-control border-start-0" 
                           placeholder="Search by student name, father name, email, phone, class, or ID..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-dark-blue" type="submit">Search</button>
                    @if(request('search'))
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary" title="Reset Search">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Client-side Fast Instant Filter -->
            <div class="col-md-6 col-lg-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-funnel"></i>
                    </span>
                    <input type="text" 
                           id="tableQuickFilter" 
                           class="form-control border-start-0" 
                           placeholder="Quick filter on current page...">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ========================================================================= -->
<!-- Students Table Card                                                       -->
<!-- ========================================================================= -->
<div class="card card-custom">
    <div class="card-header card-header-dark d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-table fs-5 text-danger"></i>
            <span>All Registered Students ({{ $students->total() }} records)</span>
        </div>
        @if(request('search'))
            <span class="badge bg-warning text-dark">
                Filtered by: "{{ request('search') }}"
            </span>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-custom table-hover align-middle mb-0" id="studentsTable">
            <thead>
                <tr>
                    <th scope="col" style="width: 90px;">ID</th>
                    <th scope="col">Student Name</th>
                    <th scope="col">Father Name</th>
                    <th scope="col">Class</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col" class="text-center" style="width: 170px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <!-- Automatic Student ID -->
                        <td>
                            <span class="badge badge-id rounded-pill">#{{ $student->id }}</span>
                        </td>

                        <!-- Student Name -->
                        <td>
                            <div class="fw-bold text-dark">{{ $student->student_name }}</div>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>DOB: {{ $student->formatted_dob }}</small>
                        </td>

                        <!-- Father Name -->
                        <td>{{ $student->father_name }}</td>

                        <!-- Class -->
                        <td>
                            <span class="badge badge-class">{{ $student->class }}</span>
                        </td>

                        <!-- Gender Badge -->
                        <td>
                            @if($student->gender === 'Male')
                                <span class="badge badge-gender-male rounded-pill px-2 py-1">
                                    <i class="bi bi-gender-male me-1"></i>Male
                                </span>
                            @elseif($student->gender === 'Female')
                                <span class="badge badge-gender-female rounded-pill px-2 py-1">
                                    <i class="bi bi-gender-female me-1"></i>Female
                                </span>
                            @else
                                <span class="badge badge-gender-other rounded-pill px-2 py-1">
                                    <i class="bi bi-gender-ambiguous me-1"></i>Other
                                </span>
                            @endif
                        </td>

                        <!-- Email -->
                        <td>
                            <a href="mailto:{{ $student->email }}" class="text-decoration-none text-secondary">
                                <i class="bi bi-envelope me-1"></i>{{ $student->email }}
                            </a>
                        </td>

                        <!-- Phone -->
                        <td>
                            <span class="text-nowrap">
                                <i class="bi bi-telephone me-1 text-muted"></i>{{ $student->phone }}
                            </span>
                        </td>

                        <!-- Actions (View, Edit, Delete) -->
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Student Actions">
                                <!-- View Details Button -->
                                <a href="{{ route('students.show', $student->id) }}" 
                                   class="btn btn-outline-dark-blue" 
                                   title="View Details">
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                                <!-- Edit Button -->
                                <a href="{{ route('students.edit', $student->id) }}" 
                                   class="btn btn-outline-secondary" 
                                   title="Edit Student">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <!-- Delete Button (Triggers Bootstrap Modal) -->
                                <button type="button" 
                                        class="btn btn-outline-crimson" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteConfirmModal"
                                        data-student-id="{{ $student->id }}"
                                        data-student-name="{{ $student->student_name }}"
                                        data-delete-url="{{ route('students.destroy', $student->id) }}"
                                        title="Delete Student">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="no-records-row">
                        <td colspan="8" class="text-center py-5">
                            <div class="py-4">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                <h5 class="fw-bold text-secondary">No Student Records Found</h5>
                                <p class="text-muted mb-3">
                                    @if(request('search'))
                                        No student matched your search query "{{ request('search') }}".
                                    @else
                                        Start managing your school by adding the very first student.
                                    @endif
                                </p>
                                @if(request('search'))
                                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary me-2">Clear Search</a>
                                @endif
                                <a href="{{ route('students.create') }}" class="btn btn-crimson">
                                    <i class="bi bi-person-plus-fill me-1"></i> Add Student
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Card Footer with Pagination -->
    @if($students->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="text-muted small">
                Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students
            </div>
            <div>
                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

<!-- ========================================================================= -->
<!-- Delete Confirmation Modal                                                 -->
<!-- ========================================================================= -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header text-white" style="background-color: var(--crimson-red);">
                <h5 class="modal-title fw-bold" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Confirm Student Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="bi bi-trash3 text-danger" style="font-size: 3rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Are you sure you want to delete this student?</h5>
                <p class="text-muted mb-3">
                    You are about to delete <strong id="modalStudentName" class="text-dark">Student Name</strong> 
                    (<span id="modalStudentId" class="badge bg-secondary">#ID</span>).
                    This action cannot be undone and will permanently remove this record from the database.
                </p>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Cancel
                </button>

                <!-- Actual Delete Form -->
                <form id="deleteStudentForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-crimson">
                        <i class="bi bi-trash3-fill me-1"></i> Yes, Delete Record
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
