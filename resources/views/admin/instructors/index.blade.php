@extends('admin.layouts.app')

@section('title', 'All Instructors')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg rounded-3">
                <!-- Card Header -->
                <div class="card-header text-white bg-gradient-purple">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">All Instructors</h5>
                        <a href="{{ route('admin.instructors.create') }}" class="btn btn-light btn-sm">
                            <i class="fa fa-plus me-1"></i> Add Instructor
                        </a>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Professional Title</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($instructors as $instructor)
                                    <tr>
                                        <td>{{ $loop->iteration + ($instructors->currentPage() - 1) * $instructors->perPage() }}</td>
                                        <td>
                                            @if ($instructor->image)
                                                <img src="{{ Storage::url($instructor->image) }}" alt="{{ $instructor->first_name }}"
                                                    width="50" height="50" class="rounded-circle" style="object-fit: cover;">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td>{{ $instructor->first_name }} {{ $instructor->last_name }}</td>
                                        <td>{{ $instructor->email }}</td>
                                        <td>{{ $instructor->professional_title }}</td>
                                        <td>{{ $instructor->phone_number }}</td>
                                        <td>
                                            @if ($instructor->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.instructors.edit', $instructor->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fa fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.instructors.destroy', $instructor->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Are you sure you want to delete this instructor?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No instructors found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        {{ $instructors->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection