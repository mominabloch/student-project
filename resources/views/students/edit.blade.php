@extends('layouts.app')

@section('title', 'Edit Student: ' . $student->student_name . ' - Student Management System')

@section('content')
<!-- Breadcrumb Navigation -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('students.index') }}" class="text-decoration-none" style="color: var(--dark-blue);">Students</a></li>
        <li class="breadcrumb-item"><a href="{{ route('students.show', $student->id) }}" class="text-decoration-none" style="color: var(--dark-blue);">{{ $student->student_name }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit Record</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom">
            <!-- Card Header -->
            <div class="card-header card-header-dark d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square fs-5" style="color: #F87171;"></i>
                    <span class="fs-5 fw-bold">Edit Student Information</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-eye me-1"></i> View Profile
                    </a>
                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>
            </div>

            <!-- Card Body with Edit Form -->
            <div class="card-body p-4">
                <p class="text-muted small mb-4">
                    Update the student details below. Fields marked with <span class="text-danger fw-bold">*</span> are mandatory.
                </p>

                <!-- Student Update Form -->
                <form method="POST" action="{{ route('students.update', $student->id) }}" novalidate>
                    {{-- CSRF Protection Token --}}
                    @csrf
                    {{-- HTTP Method Spoofing for RESTful PUT update --}}
                    @method('PUT')

                    <!-- 1. Student ID Display (Automatic / Readonly) -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                Student ID <span class="badge bg-secondary ms-1">Auto-assigned Primary Key</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-hash"></i></span>
                                <input type="text" class="form-control bg-light fw-bold text-dark" value="{{ $student->id }}" readonly disabled>
                            </div>
                            <small class="text-muted">The system student ID is permanent and cannot be modified.</small>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <!-- Personal Information Section -->
                    <h5 class="fw-bold mb-3" style="color: var(--dark-blue);">
                        <i class="bi bi-person-badge me-2" style="color: var(--crimson-red);"></i>Personal Information
                    </h5>

                    <div class="row g-3 mb-3">
                        <!-- 2. Student Full Name -->
                        <div class="col-md-6">
                            <label for="student_name" class="form-label">
                                Student Name <span class="required-star">*</span>
                            </label>
                            <input type="text" 
                                   name="student_name" 
                                   id="student_name" 
                                   class="form-control @error('student_name') is-invalid @enderror" 
                                   value="{{ old('student_name', $student->student_name) }}" 
                                   required>
                            @error('student_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 3. Father Name -->
                        <div class="col-md-6">
                            <label for="father_name" class="form-label">
                                Father Name <span class="required-star">*</span>
                            </label>
                            <input type="text" 
                                   name="father_name" 
                                   id="father_name" 
                                   class="form-control @error('father_name') is-invalid @enderror" 
                                   value="{{ old('father_name', $student->father_name) }}" 
                                   required>
                            @error('father_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <!-- 4. Email Address -->
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                Email Address <span class="required-star">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $student->email) }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- 5. Phone Number -->
                        <div class="col-md-6">
                            <label for="phone" class="form-label">
                                Phone Number <span class="required-star">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-telephone"></i></span>
                                <input type="text" 
                                       name="phone" 
                                       id="phone" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $student->phone) }}" 
                                       required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <!-- 6. Gender Selection -->
                        <div class="col-md-4">
                            <label for="gender" class="form-label">
                                Gender <span class="required-star">*</span>
                            </label>
                            <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                <option value="Male" {{ old('gender', $student->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $student->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $student->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 7. Date of Birth -->
                        <div class="col-md-4">
                            <label for="dob" class="form-label">
                                Date of Birth <span class="required-star">*</span>
                            </label>
                            <input type="date" 
                                   name="dob" 
                                   id="dob" 
                                   class="form-control @error('dob') is-invalid @enderror" 
                                   value="{{ old('dob', $student->dob ? $student->dob->format('Y-m-d') : '') }}" 
                                   required>
                            @error('dob')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 8. Class / Grade -->
                        <div class="col-md-4">
                            <label for="class" class="form-label">
                                Class / Grade <span class="required-star">*</span>
                            </label>
                            <input type="text" 
                                   name="class" 
                                   id="class" 
                                   class="form-control @error('class') is-invalid @enderror" 
                                   value="{{ old('class', $student->class) }}" 
                                   required>
                            @error('class')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- 9. Residential Address -->
                    <div class="mb-4">
                        <label for="address" class="form-label">
                            Residential Address <span class="required-star">*</span>
                        </label>
                        <textarea name="address" 
                                  id="address" 
                                  rows="3" 
                                  class="form-control @error('address') is-invalid @enderror" 
                                  required>{{ old('address', $student->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="{{ route('students.index') }}" class="btn btn-outline-dark-blue">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </a>
                        <div class="d-flex gap-2">
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-eye me-1"></i> Discard & View
                            </a>
                            <button type="submit" class="btn btn-crimson px-4 shadow-sm">
                                <i class="bi bi-check2-circle me-1"></i> Update Student Record
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
