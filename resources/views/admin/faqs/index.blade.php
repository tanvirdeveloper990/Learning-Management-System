@extends('admin.layouts.app')

@section('title', 'FAQs List')

@section('content')
<div class="container-fluid py-4">
    {{-- Card Wrapper --}}
    <div class="card shadow-lg rounded-3">
        {{-- Card Header --}}
        <div class="card-header d-flex justify-content-between align-items-center bg-gradient-purple text-white">
            <h5 class="mb-0">FAQs List</h5>
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-light btn-sm">
                <i class="fa fa-plus me-1"></i> Add FAQ
            </a>
        </div>

        {{-- Card Body --}}
        <div class="card-body p-0">
            <p class="text-muted small px-3 pt-3 mb-0">
                <i class="fa fa-arrows-alt me-1"></i> সারির পাশের <i class="fa fa-grip-vertical"></i> ধরে টেনে ক্রম (order) বদলাতে পারবে
            </p>

            {{-- Responsive Table --}}
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase small">
                        <tr>
                            <th scope="col" style="width:40px;"></th>
                            <th scope="col">Sl</th>
                            <th scope="col">Image</th>
                            <th scope="col">Question</th>
                            <th scope="col">Answer</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="faqSortableBody">
                        @forelse($faqs as $faq)
                        <tr data-id="{{ $faq->id }}">
                            <td class="text-center">
                                <i class="fa fa-grip-vertical text-muted drag-handle" style="cursor: grab;"></i>
                            </td>
                            <td class="serial-number">{{ $loop->iteration }}</td>
                            <td>
                                @if ($faq->image)
                                    <img src="{{ asset('storage/' . $faq->image) }}" width="44" height="44"
                                        class="rounded-circle border" style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center text-muted"
                                        style="width:44px;height:44px;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $faq->title }}</td>
                            <td class="text-muted">{{ \Illuminate\Support\Str::limit($faq->description, 70) }}</td>
                            <td>
                                <span class="badge {{ $faq->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $faq->status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    {{-- Delete --}}
                                    <form id="delete-form-{{ $faq->id }}" action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" data-id="{{ $faq->id }}" class="btn btn-danger btn-sm delete-btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-2">No FAQs found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination (যদি controller-এ paginate() ব্যবহার করা থাকে) --}}
            @if (method_exists($faqs, 'links'))
                <div class="p-3">
                    {{ $faqs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>

<script>
    // ================= DELETE =================
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('Are you sure you want to delete this FAQ?')) {
                document.getElementById('delete-form-' + id)?.submit();
            }
        });
    });

    // ================= DRAG & DROP REORDER =================
    const faqBody = document.getElementById('faqSortableBody');

    if (faqBody) {
        new Sortable(faqBody, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function () {
                // Sl নম্বর গুলো নতুন ক্রম অনুযায়ী re-number করা
                faqBody.querySelectorAll('tr').forEach((row, index) => {
                    const serialCell = row.querySelector('.serial-number');
                    if (serialCell) serialCell.innerText = index + 1;
                });

                // নতুন order backend-এ পাঠানো
                const order = Array.from(faqBody.querySelectorAll('tr[data-id]')).map(row => row.dataset.id);

                fetch("{{ route('admin.faqs.updateOrder') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ order }),
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        alert('Order update failed, please refresh and try again.');
                    }
                })
                .catch(() => alert('Something went wrong while saving the new order.'));
            },
        });
    }
</script>
@endsection