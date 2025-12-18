@extends('layouts.app')

@section('title', 'Teacher Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">
                        <i class="fas fa-user"></i> Teacher Details
                    </h3>
                    <a href="{{ route('teachers.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-hashtag"></i> ID:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->id }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-user"></i> Full Name:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->full_name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-venus-mars"></i> Gender:</strong>
                    </div>
                    <div class="col-md-8">
                        <span class="badge bg-{{ $teacher->gender == 'male' ? 'primary' : ($teacher->gender == 'female' ? 'danger' : 'secondary') }}">
                            {{ ucfirst($teacher->gender) }}
                        </span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-graduation-cap"></i> Degree:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->degree }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-phone"></i> Telephone:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->tel }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-calendar-plus"></i> Created At:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->created_at->format('F d, Y h:i A') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <strong><i class="fas fa-calendar-check"></i> Updated At:</strong>
                    </div>
                    <div class="col-md-8">
                        {{ $teacher->updated_at->format('F d, Y h:i A') }}
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Are you sure you want to delete this teacher?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection