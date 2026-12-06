@extends('layouts.app')

@section('title', 'Student Details: ' . $student->student_name . ' - Student Management System')

@section('content')
<!-- Breadcrumb Navigation -->
<nav aria-label="breadcrumb" class="mb-3 no-print">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('students.index') }}" class="text-decoration-none" style="color: var(--dark-blue);">Students</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $student->student_name }}</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-10">

        <!-- Student Profile Card -->
        <div class="card card-custom">
            
            <!-- Profile Header Banner -->
            <div class="profile-header-banner">
                <div class="d-flex flex-column flex-md-row align-items-center gap-4 text-center text-md-start">
                    <!-- Student Initials Avatar -->
                    <div class="student-avatar flex-shrink-0">
                        {{ strtoupper(substr($student->student_name, 0, 1)) }}
                    </div>

                    <!-- Name and Main Badges -->
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-1 flex-wrap">
                            <h2 class="fw-bold mb-0 text-white">{{ $student->student_name }}</h2>
                            <span class="badge bg-danger rounded-pill px-3 py-2 fs-6">ID #{{ $student->id }}</span>
                        </div>
                        <p class="mb-2 text-light opacity-75">
                            <i class="bi bi-person-fill me-1"></i>Son / Daughter of <strong>{{ $student->father_name }}</strong>
                        </p>
                        <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 flex-wrap">
                            <span class="badge bg-light text-dark px-3 py-2">
                                <i class="bi bi-bookmark-fill me-1" style="color: var(--crimson-red);"></i>Class: {{ $student->class }}
                            </span>
                            @if($student->gender === 'Male')
                                <span class="badge badge-gender-male px-3 py-2">
                                    <i class="bi bi-gender-male me-1"></i>Male
                                </span>
                            @elseif($student->gender === 'Female')
                                <span class="badge badge-gender-female px-3 py-2">
                                    <i class="bi bi-gender-female me-1"></i>Female
                                </span>
                            @else
                                <span class="badge badge-gender-other px-3 py-2">
                                    <i class="bi bi-gender-ambiguous me-1"></i>Other
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons on Header (Screen Only) -->
                    <div class="no-print d-flex flex-md-column gap-2 mt-3 mt-md-0">
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-light fw-semibold text-dark shadow-sm">
                            <i class="bi bi-pencil-square me-1"></i> Edit Student
                        </a>
                        <button type="button" 
                                class="btn btn-sm btn-outline-light" 
                                onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Print Profile
                        </button>
                    </div>
                </div>
            </div>

            <!-- Profile Details Body -->
            <div class="card-body p-4 p-md-5">

                <!-- 1. Personal & Demographic Details -->
                <h5 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--dark-blue);">
                    <i class="bi bi-person-lines-fill me-2" style="color: var(--crimson-red);"></i>Student Identity & Demographics
                </h5>

                <div class="row g-4 mb-4">
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Student ID (Automatic)</div>
                        <div class="profile-field-value text-primary">#{{ $student->id }}</div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Full Name</div>
                        <div class="profile-field-value">{{ $student->student_name }}</div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Father's Name</div>
                        <div class="profile-field-value">{{ $student->father_name }}</div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Gender</div>
                        <div class="profile-field-value">{{ $student->gender }}</div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Date of Birth</div>
                        <div class="profile-field-value">{{ $student->formatted_dob }}</div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Calculated Age</div>
                        <div class="profile-field-value">{{ $student->age }} Years Old</div>
                    </div>
                </div>

                <!-- 2. Academic & Contact Information -->
                <h5 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--dark-blue);">
                    <i class="bi bi-geo-alt-fill me-2" style="color: var(--crimson-red);"></i>Academic & Contact Details
                </h5>

                <div class="row g-4 mb-4">
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Assigned Class / Grade</div>
                        <div class="profile-field-value">
                            <span class="badge badge-class fs-6">{{ $student->class }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Email Address</div>
                        <div class="profile-field-value">
                            <a href="mailto:{{ $student->email }}" class="text-decoration-none" style="color: var(--crimson-red);">
                                <i class="bi bi-envelope-at me-1"></i>{{ $student->email }}
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="profile-field-label">Contact Phone</div>
                        <div class="profile-field-value">
                            <a href="tel:{{ $student->phone }}" class="text-decoration-none text-dark">
                                <i class="bi bi-telephone-outbound me-1 text-muted"></i>{{ $student->phone }}
                            </a>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="profile-field-label">Residential Address</div>
                        <div class="profile-field-value bg-light p-3 rounded border">
                            <i class="bi bi-house-door me-2 text-muted"></i>{{ $student->address }}
                        </div>
                    </div>
                </div>

                <!-- 3. System Record Timestamps -->
                <h5 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--dark-blue);">
                    <i class="bi bi-clock-history me-2" style="color: var(--crimson-red);"></i>Record Timestamps
                </h5>

                <div class="row g-4 mb-4">
                    <div class="col-sm-6">
                        <div class="profile-field-label">Registered On</div>
                        <div class="profile-field-value text-muted small">
                            <i class="bi bi-calendar-check me-1"></i>{{ $student->created_at->format('M d, Y - h:i A') }}
                            ({{ $student->created_at->diffForHumans() }})
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="profile-field-label">Last Updated</div>
                        <div class="profile-field-value text-muted small">
                            <i class="bi bi-pencil me-1"></i>{{ $student->updated_at->format('M d, Y - h:i A') }}
                            ({{ $student->updated_at->diffForHumans() }})
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons (Hidden when printing) -->
                <div class="d-flex justify-content-between align-items-center pt-4 border-top no-print flex-wrap gap-2">
                    <a href="{{ route('students.index') }}" class="btn btn-outline-dark-blue">
                        <i class="bi bi-arrow-left me-1"></i> Back to Student List
                    </a>

                    <div class="d-flex gap-2">
                        <!-- Edit Button -->
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-dark-blue">
                            <i class="bi bi-pencil-square me-1"></i> Edit Student
                        </a>

                        <!-- Delete Button (Triggers modal) -->
                        <button type="button" 
                                class="btn btn-crimson" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteConfirmModal"
                                data-student-id="{{ $student->id }}"
                                data-student-name="{{ $student->student_name }}"
                                data-delete-url="{{ route('students.destroy', $student->id) }}">
                            <i class="bi bi-trash3-fill me-1"></i> Delete Student
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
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
                <h5 class="fw-bold mb-2">Delete {{ $student->student_name }}?</h5>
                <p class="text-muted mb-0">
                    Are you sure you want to permanently delete student <strong>{{ $student->student_name }}</strong> 
                    (<span class="badge bg-secondary">#{{ $student->id }}</span>)?
                    This action is irreversible.
                </p>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Cancel
                </button>
                <form id="deleteStudentForm" method="POST" action="{{ route('students.destroy', $student->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-crimson">
                        <i class="bi bi-trash3-fill me-1"></i> Confirm Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
