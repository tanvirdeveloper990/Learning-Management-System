@extends('admin.layouts.app')

@section('title', 'All Courses')

@section('content')

<div class="container-fluid course-page">

    <!-- Page Header -->
    <div class="page-hero mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="page-hero-icon">
                    <i class="fa fa-book-open"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold text-white">All Courses</h4>
                    <small class="text-white-50">Manage courses, lessons, modules & quizzes</small>
                </div>
            </div>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold">
                <i class="fa fa-plus me-1"></i> Add Course
            </a>
        </div>
    </div>

    <!-- Stat strip -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card stat-indigo">
                <div class="stat-icon"><i class="fa fa-graduation-cap"></i></div>
                <div>
                    <div class="stat-value">{{ $courses->total() }}</div>
                    <div class="stat-label">Total Courses</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card stat-teal">
                <div class="stat-icon"><i class="fa fa-circle-check"></i></div>
                <div>
                    <div class="stat-value">{{ $courses->where('status', 1)->count() }}</div>
                    <div class="stat-label">Active (this page)</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card stat-orange">
                <div class="stat-icon"><i class="fa fa-tags"></i></div>
                <div>
                    <div class="stat-value">{{ $courses->whereNotNull('sale_price')->count() }}</div>
                    <div class="stat-label">On Sale (this page)</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card stat-pink">
                <div class="stat-icon"><i class="fa fa-chalkboard-user"></i></div>
                <div>
                    <div class="stat-value">{{ $courses->pluck('instructor_id')->unique()->count() }}</div>
                    <div class="stat-label">Instructors (this page)</div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-card">
        <div class="section-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 course-table">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Course</th>
                            <th>Class</th>
                            <th>Preparation</th>
                            <th>Instructor</th>
                            <th>Year(s)</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-center pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $loop->iteration + ($courses->currentPage() - 1) * $courses->perPage() }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($course->featured_image_1)
                                            <img src="{{ Storage::url($course->featured_image_1) }}" alt="{{ $course->name }}"
                                                width="52" height="52" class="rounded-3 border" style="object-fit: cover;">
                                        @else
                                            <div class="no-image-box">
                                                <i class="fa fa-image"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $course->name }}</div>
                                            <small class="text-muted">SKU: {{ $course->sku }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="pill-badge pill-blue">{{ $course->category?->name ?? '-' }}</span></td>
                                <td><span class="pill-badge pill-teal">{{ $course->preparationCategory?->name ?? '-' }}</span></td>
                                <td>{{ $course->instructor?->first_name }} {{ $course->instructor?->last_name }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @forelse ($course->years as $year)
                                            <span class="pill-badge pill-purple">{{ $year->name }}</span>
                                        @empty
                                            <span class="text-muted">-</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td>
                                    @if ($course->sale_price)
                                        <div class="text-decoration-line-through text-muted small">৳{{ number_format($course->regular_price, 2) }}</div>
                                        <div class="fw-bold text-success">৳{{ number_format($course->sale_price, 2) }}</div>
                                    @else
                                        <div class="fw-bold text-dark">৳{{ number_format($course->regular_price, 2) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($course->status)
                                        <span class="status-badge status-active">Active</span>
                                    @else
                                        <span class="status-badge status-inactive">Inactive</span>
                                    @endif
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('admin.courses.manage', $course->id) }}" class="action-btn action-manage" title="Manage Lesson & Module">
                                            <i class="fa fa-cogs"></i>
                                        </a>
                                        <a href="{{ route('admin.courses.edit', $course->id) }}" class="action-btn action-edit" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST"
                                            onsubmit="return confirm('This will also delete all lessons, modules and quizzes under this course. Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-delete" title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-5">
                                    <i class="fa fa-book-open fa-2x mb-2 d-block text-secondary"></i>
                                    No courses found. Click "Add Course" to create your first one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $courses->links() }}
    </div>

</div>

@endsection

@section('style')
<style>
    .course-page { padding-bottom: 10px; }

    .page-hero {
        background: linear-gradient(120deg, #7b3fe4 0%, #a855f7 55%, #ec4899 100%);
        border-radius: 18px;
        padding: 22px 26px;
        box-shadow: 0 10px 25px rgba(123,63,228,0.25);
    }
    .page-hero-icon {
        width: 48px; height: 48px; border-radius: 14px;
        background: rgba(255,255,255,0.18);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 20px;
        backdrop-filter: blur(4px);
    }

    /* Stat cards */
    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 4px 14px rgba(17,24,39,0.05);
        border: 1px solid #f0f0f5;
        height: 100%;
    }
    .stat-icon {
        width: 44px; height: 44px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; color: #fff; flex-shrink: 0;
    }
    .stat-indigo .stat-icon { background: linear-gradient(135deg, #6366f1, #4338ca); }
    .stat-teal .stat-icon   { background: linear-gradient(135deg, #2dd4bf, #0f766e); }
    .stat-orange .stat-icon { background: linear-gradient(135deg, #fb923c, #ea580c); }
    .stat-pink .stat-icon   { background: linear-gradient(135deg, #ec4899, #be185d); }
    .stat-value { font-size: 20px; font-weight: 800; color: #111827; line-height: 1.1; }
    .stat-label { font-size: 12.5px; color: #6b7280; font-weight: 600; }

    /* Table card */
    .section-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(17,24,39,0.06);
        overflow: hidden;
        border: 1px solid #f0f0f5;
    }

    .course-table thead {
        background: linear-gradient(90deg, #f7f3ff, #fdf2f8);
    }
    .course-table thead th {
        border: none;
        font-size: 12.5px;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: #6b6b83;
        font-weight: 700;
        padding: 14px 12px;
    }
    .course-table tbody td {
        border-color: #f0f0f5;
        padding: 14px 12px;
        font-size: 14px;
    }
    .course-table tbody tr:hover { background: #faf9ff; }

    .no-image-box {
        width: 52px; height: 52px; border-radius: 10px;
        background: #f1eefc; color: #a889e8;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
    }

    .pill-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }
    .pill-blue   { background: #e8f0ff; color: #2f6fed; }
    .pill-teal   { background: #e6faf5; color: #0ea88a; }
    .pill-purple { background: #f3e8ff; color: #9333ea; }

    .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
    .status-active   { background: #e6f9ed; color: #17a34a; }
    .status-inactive { background: #fdeeee; color: #dc3545; }

    .action-btn {
        width: 34px; height: 34px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 9px; border: none; font-size: 14px;
        transition: all .15s ease-in-out;
        text-decoration: none;
    }
    .action-manage { background: #e8f0ff; color: #2f6fed; }
    .action-manage:hover { background: #2f6fed; color: #fff; }
    .action-edit   { background: #fef4e6; color: #d98c1f; }
    .action-edit:hover { background: #d98c1f; color: #fff; }
    .action-delete { background: #fdeeee; color: #dc3545; }
    .action-delete:hover { background: #dc3545; color: #fff; }
</style>
@endsection