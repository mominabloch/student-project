@extends('layouts.app')

@section('title', 'Add New Student - Student Management System')

@section('content')
<!-- Breadcrumb Navigation -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('students.index') }}" class="text-decoration-none" style="color: var(--dark-blue);">Students</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add New Student</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card card-custom">
            <!-- Card Header -->
            <div class="card-header card-header-dark d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-plus-fill fs-5" style="color: #F87171;"></i>
                    <span class="fs-5 fw-bold">Add New Student</span>
                </div>
                <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>
            </div>

            <!-- Card Body with Student Form -->
            <div class="card-body p-4">
                <p class="text-muted small mb-4">
                    Please fill out all the required student information below. Fields marked with <span class="text-danger fw-bold">*</span> are mandatory.
                </p>

                <!-- Student Registration Form -->
                <form method="POST" action="{{ route('students.store') }}" novalidate>
                    {{-- CSRF Token for Form Security (Required by Laravel) --}}
                    @csrf

                    <!-- 1. Automatic Student ID Indicator -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                Student ID <span class="badge bg-secondary ms-1">Automatic</span>
                            </label>
                            <div class="auto-id-box d-flex align-items-center justify-content-between">
                                <span><i class="bi bi-gear-fill me-2 text-muted"></i>Auto-assigned by Database upon save</span>
                                <span class="badge bg-dark">AUTO_INCREMENT</span>
                            </div>
                            <small class="text-muted">Unique ID is generated automatically using MySQL primary key.</small>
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
                                   placeholder="e.g. Johnathan Doe" 
                                   value="{{ old('student_name') }}" 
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
                                   placeholder="e.g. Richard Doe" 
                                   value="{{ old('father_name') }}" 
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
                                       placeholder="e.g. student@school.edu" 
                                       value="{{ old('email') }}" 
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
                                       placeholder="e.g. +1 (555) 019-2834" 
                                       value="{{ old('phone') }}" 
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
                                <option value="" disabled {{ old('gender') ? '' : 'selected' }}>-- Select Gender --</option>
                                <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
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
                                   value="{{ old('dob') }}" 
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
                                   placeholder="e.g. Grade 10 - Section A" 
                                   value="{{ old('class') }}" 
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
                                  placeholder="Enter complete street address, city, state, postal code..." 
                                  required>{{ old('address') }}</textarea>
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
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Form
                            </button>
                            <button type="submit" class="btn btn-crimson px-4 shadow-sm">
                                <i class="bi bi-check-circle me-1"></i> Save Student Record
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
