@extends('layouts.app')

@section('title', 'Create Teacher')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="fas fa-user-plus"></i> Create New Teacher
                </h3>
            </div>
            <div class="card-body">
                <form action="{{ route('teachers.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label">
                            <i class="fas fa-user"></i> Full Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="full_name" 
                               id="full_name" 
                               class="form-control @error('full_name') is-invalid @enderror" 
                               value="{{ old('full_name') }}" 
                               placeholder="Enter full name"
                               required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label">
                            <i class="fas fa-venus-mars"></i> Gender <span class="text-danger">*</span>
                        </label>
                        <select name="gender" 
                                id="gender" 
                                class="form-select @error('gender') is-invalid @enderror" 
                                required>
                            <option value="">Select Gender</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="degree" class="form-label">
                            <i class="fas fa-graduation-cap"></i> Degree <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="degree" 
                               id="degree" 
                               class="form-control @error('degree') is-invalid @enderror" 
                               value="{{ old('degree') }}" 
                               placeholder="e.g., Bachelor of Education"
                               required>
                        @error('degree')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tel" class="form-label">
                            <i class="fas fa-phone"></i> Telephone <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="tel" 
                               id="tel" 
                               class="form-control @error('tel') is-invalid @enderror" 
                               value="{{ old('tel') }}" 
                               placeholder="Enter phone number"
                               required>
                        @error('tel')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Teacher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection