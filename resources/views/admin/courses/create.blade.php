@extends('admin.layouts.app')

@section('title', 'Add Course')

@section('content')

<div class="container-fluid course-page">
    <div class="row justify-content-center">
        <div class="col-xl-10">

            <!-- Page Header -->
            <div class="page-hero mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="page-hero-icon">
                            <i class="fa fa-graduation-cap"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">Add New Course</h4>
                            <small class="text-white-50">Create a new course with lessons, modules & pricing</small>
                        </div>
                    </div>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold">
                        <i class="fa fa-angle-left me-1"></i> Back to Courses
                    </a>
                </div>
            </div>

            <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- ========== Basic Info ========== -->
                <div class="section-card mb-4">
                    <div class="section-head">
                        <span class="section-badge badge-indigo"><i class="fa fa-info-circle"></i></span>
                        <div>
                            <h6 class="mb-0 fw-bold">Basic Information</h6>
                            <small class="text-muted">Course name and cover image</small>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="row g-3">
                            <div class="col-md-7">
                                <label class="form-label">Course Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="form-control custom-field @error('name') is-invalid @enderror"
                                    placeholder="e.g. Complete Physics Course">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-5">
                                <label class="form-label">Course Image <span class="text-danger">*</span></label>
                                <input type="file" name="featured_image_1" id="courseImageInput" accept="image/*"
                                    class="form-control custom-field @error('featured_image_1') is-invalid @enderror">
                                <small class="text-muted">JPEG, JPG, PNG — Max 2MB</small>
                                @error('featured_image_1') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                <img id="imagePreview" class="mt-2 rounded-3 border d-none" width="86" height="86" style="object-fit:cover;">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========== Categorization ========== -->
                <div class="section-card mb-4">
                    <div class="section-head">
                        <span class="section-badge badge-pink"><i class="fa fa-layer-group"></i></span>
                        <div>
                            <h6 class="mb-0 fw-bold">Categorization</h6>
                            <small class="text-muted">Class, preparation, instructor & year</small>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Class <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select custom-field @error('category_id') is-invalid @enderror">
                                    <option value="">Select Class</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}" {{ old('category_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Preparation <span class="text-danger">*</span></label>
                                <select name="preparation_category_id" class="form-select custom-field @error('preparation_category_id') is-invalid @enderror">
                                    <option value="">Select Preparation</option>
                                    @foreach ($preparations as $preparation)
                                        <option value="{{ $preparation->id }}" {{ old('preparation_category_id') == $preparation->id ? 'selected' : '' }}>
                                            {{ $preparation->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('preparation_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Instructor <span class="text-danger">*</span></label>
                                <select name="instructor_id" class="form-select custom-field @error('instructor_id') is-invalid @enderror">
                                    <option value="">Select Instructor</option>
                                    @foreach ($instructors as $instructor)
                                        <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                            {{ $instructor->first_name }} {{ $instructor->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('instructor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <!-- Year tag input -->
                            <div class="col-md-12">
                                <label class="form-label">Year <span class="text-danger">*</span></label>
                                <div class="tag-input-box @error('year_ids') is-invalid @enderror" id="yearTagBox">
                                    <div class="tag-chips-wrapper" id="yearTagChips"></div>
                                    <input type="text" id="yearSearchInput" class="tag-search-input"
                                        placeholder="Type to search year (e.g. HSC 26)...">
                                    <div class="tag-suggestions" id="yearSuggestions"></div>
                                </div>
                                <div id="yearHiddenInputs"></div>
                                <small class="text-muted">একাধিক Year add করা যাবে — টাইপ করে সাজেশন থেকে সিলেক্ট করো</small>
                                @error('year_ids') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========== Pricing & Status ========== -->
                <div class="section-card mb-4">
                    <div class="section-head">
                        <span class="section-badge badge-orange"><i class="fa fa-tag"></i></span>
                        <div>
                            <h6 class="mb-0 fw-bold">Pricing & Status</h6>
                            <small class="text-muted">Set course price and visibility</small>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label">Pricing Type <span class="text-danger">*</span></label>
                                <select name="pricing_type" id="pricingTypeSelect" class="form-select custom-field @error('pricing_type') is-invalid @enderror">
                                    <option value="paid" {{ old('pricing_type', 'paid') == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="free" {{ old('pricing_type') == 'free' ? 'selected' : '' }}>Free</option>
                                </select>
                                @error('pricing_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4" id="regularPriceWrap">
                                <label class="form-label">Regular Price <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text price-addon">৳</span>
                                    <input type="number" step="0.01" name="regular_price" id="regularPriceInput" value="{{ old('regular_price') }}"
                                        class="form-control custom-field @error('regular_price') is-invalid @enderror" placeholder="0.00">
                                </div>
                                @error('regular_price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4" id="salePriceWrap">
                                <label class="form-label">Sale Price</label>
                                <div class="input-group">
                                    <span class="input-group-text price-addon">৳</span>
                                    <input type="number" step="0.01" name="sale_price" id="salePriceInput" value="{{ old('sale_price') }}"
                                        class="form-control custom-field @error('sale_price') is-invalid @enderror" placeholder="0.00">
                                </div>
                                @error('sale_price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select custom-field">
                                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

              <!-- ========== Course Content ========== -->
                <div class="section-card mb-4">
                    <div class="section-head">
                        <span class="section-badge badge-teal"><i class="fa fa-align-left"></i></span>
                        <div>
                            <h6 class="mb-0 fw-bold">Course Content</h6>
                            <small class="text-muted">Overview and detailed information</small>
                        </div>
                    </div>
                    <div class="section-body">
                        <div class="mb-4">
                            <label class="form-label">Course Overview <span class="text-danger">*</span></label>
                            <textarea name="short_description" class="summernote @error('short_description') is-invalid @enderror" rows="4">{{ old('short_description') }}</textarea>
                            @error('short_description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="form-label">Course Details <span class="text-danger">*</span></label>
                            <textarea name="description" class="summernote @error('description') is-invalid @enderror" rows="6">{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- ========== Submit ========== -->
                <div class="d-flex justify-content-end gap-2 mb-5">
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Cancel</a>
                    <button type="submit" class="btn btn-gradient-submit rounded-pill px-4">
                        <i class="fa fa-save me-1"></i> Save Course
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@section('style')
<style>
    .course-page { padding-bottom: 10px; }

    /* ===== Hero header ===== */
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

    /* ===== Section Card ===== */
    .section-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(17,24,39,0.06);
        overflow: hidden;
        border: 1px solid #f0f0f5;
    }
    .section-head {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 22px;
        border-bottom: 1px solid #f2f2f8;
        background: linear-gradient(90deg, #fbfaff, #ffffff);
    }
    .section-body {
        padding: 22px;
    }
    .section-badge {
        width: 42px; height: 42px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 17px; flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }
    .badge-indigo { background: linear-gradient(135deg, #6366f1, #4338ca); }
    .badge-pink   { background: linear-gradient(135deg, #ec4899, #be185d); }
    .badge-orange { background: linear-gradient(135deg, #fb923c, #ea580c); }
    .badge-teal   { background: linear-gradient(135deg, #2dd4bf, #0f766e); }

    /* ===== Inputs ===== */
    .form-label {
        font-weight: 600;
        font-size: 13.5px;
        color: #374151;
        margin-bottom: 6px;
    }
    .custom-field {
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14.5px;
        background: #fafafc;
        transition: all .15s ease-in-out;
    }
    .custom-field:focus {
        border-color: #a855f7;
        box-shadow: 0 0 0 3px rgba(168,85,247,0.15);
        background: #fff;
    }
    .price-addon {
        border-radius: 10px 0 0 10px;
        background: linear-gradient(135deg, #f3e8ff, #fce7f3);
        border: 1.5px solid #e5e7eb;
        border-right: none;
        color: #9333ea;
        font-weight: 700;
    }

    /* ===== Buttons ===== */
    .btn-gradient-submit {
        background: linear-gradient(135deg, #7b3fe4, #ec4899);
        color: #fff;
        border: none;
        font-weight: 600;
        box-shadow: 0 6px 16px rgba(123,63,228,0.3);
        transition: all .15s ease-in-out;
    }
    .btn-gradient-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(123,63,228,0.4);
        color: #fff;
    }

    /* ===== Year Tag Input ===== */
    .tag-input-box {
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        padding: 10px 12px;
        background: #fafafc;
        position: relative;
        min-height: 50px;
    }
    .tag-input-box:focus-within {
        border-color: #a855f7;
        box-shadow: 0 0 0 3px rgba(168,85,247,0.15);
        background: #fff;
    }
    .tag-input-box.is-invalid { border-color: #dc3545; }
    .tag-chips-wrapper { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 6px; }
    .tag-chips-wrapper:empty { margin-bottom: 0; }
    .tag-chip {
        display: inline-flex; align-items: center; gap: 6px;
        background: linear-gradient(135deg, #7b3fe4, #ec4899);
        color: #fff;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(123,63,228,0.25);
    }
    .tag-chip .remove-tag { cursor: pointer; font-weight: bold; opacity: .85; line-height: 1; }
    .tag-chip .remove-tag:hover { opacity: 1; }
    .tag-search-input { border: none; outline: none; width: 100%; font-size: 14.5px; background: transparent; padding: 4px 2px; }
    .tag-suggestions {
        display: none; position: absolute; left: 0; right: 0; top: 100%; margin-top: 6px;
        background: #fff; border: 1px solid #e5e7eb; border-radius: 12px;
        box-shadow: 0 10px 24px rgba(0,0,0,0.1); max-height: 220px; overflow-y: auto; z-index: 50;
    }
    .tag-suggestions.show { display: block; }
    .tag-suggestion-item { padding: 10px 14px; cursor: pointer; font-size: 14px; }
    .tag-suggestion-item:hover { background: linear-gradient(90deg, #f5f0ff, #fdf0f7); color: #9333ea; }
    .tag-suggestion-empty { padding: 10px 14px; color: #999; font-size: 13px; }

    .note-editor.note-frame { border-radius: 10px; border-color: #e5e7eb; }
</style>
@endsection

@section('script')
<script>
    // Image preview
    document.getElementById('courseImageInput')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });

    // Year Tag Input
    (function () {
        const allYears = @json($years->map(fn($y) => ['id' => $y->id, 'name' => $y->name]));
        const preSelectedIds = @json(old('year_ids', []));

        let selectedYears = [];
        const box = document.getElementById('yearTagBox');
        const chipsWrapper = document.getElementById('yearTagChips');
        const searchInput = document.getElementById('yearSearchInput');
        const suggestionBox = document.getElementById('yearSuggestions');
        const hiddenWrapper = document.getElementById('yearHiddenInputs');

        function renderChips() {
            chipsWrapper.innerHTML = '';
            hiddenWrapper.innerHTML = '';
            selectedYears.forEach(year => {
                const chip = document.createElement('span');
                chip.className = 'tag-chip';
                chip.innerHTML = `${year.name} <span class="remove-tag" data-id="${year.id}">&times;</span>`;
                chipsWrapper.appendChild(chip);

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'year_ids[]';
                hidden.value = year.id;
                hiddenWrapper.appendChild(hidden);
            });
        }

        function addYear(id) {
            const year = allYears.find(y => y.id == id);
            if (!year || selectedYears.some(y => y.id == id)) return;
            selectedYears.push(year);
            renderChips();
            searchInput.value = '';
            hideSuggestions();
        }

        function removeYear(id) {
            selectedYears = selectedYears.filter(y => y.id != id);
            renderChips();
        }

        function showSuggestions(query = '') {
            const available = allYears.filter(y =>
                !selectedYears.some(sel => sel.id == y.id) &&
                y.name.toLowerCase().includes(query.toLowerCase())
            );
            suggestionBox.innerHTML = '';
            if (available.length === 0) {
                suggestionBox.innerHTML = `<div class="tag-suggestion-empty">No matching year found</div>`;
            } else {
                available.forEach(year => {
                    const item = document.createElement('div');
                    item.className = 'tag-suggestion-item';
                    item.textContent = year.name;
                    item.addEventListener('click', () => addYear(year.id));
                    suggestionBox.appendChild(item);
                });
            }
            suggestionBox.classList.add('show');
        }

        function hideSuggestions() {
            suggestionBox.classList.remove('show');
        }

        searchInput.addEventListener('focus', () => showSuggestions(searchInput.value));
        searchInput.addEventListener('input', () => showSuggestions(searchInput.value));
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const query = searchInput.value.trim().toLowerCase();
                const exactMatch = allYears.find(y => y.name.toLowerCase() === query);
                if (exactMatch) addYear(exactMatch.id);
            }
        });
        chipsWrapper.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-tag')) removeYear(e.target.dataset.id);
        });
        document.addEventListener('click', function (e) {
            if (!box.contains(e.target)) hideSuggestions();
        });

        if (preSelectedIds && preSelectedIds.length) {
            preSelectedIds.forEach(id => addYear(id));
        }
    })();



    // Pricing Type toggle (Free হলে price field গুলো লুকিয়ে 0 বসিয়ে দেওয়া হবে)
    (function () {
        const pricingSelect = document.getElementById('pricingTypeSelect');
        const regularWrap = document.getElementById('regularPriceWrap');
        const saleWrap = document.getElementById('salePriceWrap');
        const regularInput = document.getElementById('regularPriceInput');
        const saleInput = document.getElementById('salePriceInput');

        function togglePriceFields() {
            if (pricingSelect.value === 'free') {
                regularWrap.style.display = 'none';
                saleWrap.style.display = 'none';
                regularInput.value = 0;
                saleInput.value = 0;
                regularInput.removeAttribute('required');
            } else {
                regularWrap.style.display = '';
                saleWrap.style.display = '';
            }
        }

        pricingSelect.addEventListener('change', togglePriceFields);
        togglePriceFields(); // page load এ initial state set
    })();
</script>



@endsection