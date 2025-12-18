@extends('layouts.app')

@section('title', 'Teachers List')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="mb-0">
                <i class="fas fa-users"></i> Teachers List
            </h3>
            <a href="{{ route('teachers.create') }}" class="btn btn-light">
                <i class="fas fa-plus"></i> Add New Teacher
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Degree</th>
                        <th>Telephone</th>
                        <th>Created At</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                    <tr>
                        <td><strong>#{{ $teacher->id }}</strong></td>
                        <td>{{ $teacher->full_name }}</td>
                        <td>
                            <span class="badge bg-{{ $teacher->gender == 'male' ? 'primary' : ($teacher->gender == 'female' ? 'danger' : 'secondary') }}">
                                {{ ucfirst($teacher->gender) }}
                            </span>
                        </td>
                        <td>{{ $teacher->degree }}</td>
                        <td><i class="fas fa-phone"></i> {{ $teacher->tel }}</td>
                        <td>{{ $teacher->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete" 
                                            onclick="return confirm('Are you sure you want to delete this teacher?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No teachers found. <a href="{{ route('teachers.create') }}">Add your first teacher</a></p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                Showing {{ $teachers->firstItem() ?? 0 }} to {{ $teachers->lastItem() ?? 0 }} of {{ $teachers->total() }} teachers
            </div>
            <div>
                {{ $teachers->links() }}
            </div>
        </div>
    </div>
</div>
@endsection