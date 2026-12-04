@extends('admin.layouts.app')

@section('title', 'Edit Instructor')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-11">
            <div class="card shadow-lg rounded-3">
                <!-- Card Header -->
                <div class="card-header text-white bg-gradient-purple">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Instructor</h5>
                        <a href="{{ route('admin.instructors.index') }}" class="btn btn-light btn-sm">
                            <i class="fa fa-angle-left me-1"></i> Back
                        </a>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    <form action="{{ route('admin.instructors.update', $instructor->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" value="{{ old('first_name', $instructor->first_name) }}"
                                    class="form-control @error('first_name') is-invalid @enderror" placeholder="First Name">
                                @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" value="{{ old('last_name', $instructor->last_name) }}"
                                    class="form-control @error('last_name') is-invalid @enderror" placeholder="Last Name">
                                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{ old('email', $instructor->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" placeholder="Email">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <small class="text-muted">(leave blank to keep current)</small></label>
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Password">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Professional Title <span class="text-danger">*</span></label>
                                <input type="text" name="professional_title" value="{{ old('professional_title', $instructor->professional_title) }}"
                                    class="form-control @error('professional_title') is-invalid @enderror" placeholder="Professional Title">
                                @error('professional_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Area Code</label>
                                <input type="text" name="area_code" value="{{ old('area_code', $instructor->area_code) }}"
                                    class="form-control @error('area_code') is-invalid @enderror" placeholder="Area Code">
                                @error('area_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $instructor->phone_number) }}"
                                    class="form-control @error('phone_number') is-invalid @enderror" placeholder="Phone Number">
                                @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" name="address" value="{{ old('address', $instructor->address) }}"
                                    class="form-control @error('address') is-invalid @enderror" placeholder="Address">
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Postal Code <span class="text-danger">*</span></label>
                                <input type="text" name="postal_code" value="{{ old('postal_code', $instructor->postal_code) }}"
                                    class="form-control @error('postal_code') is-invalid @enderror" placeholder="Postal Code">
                                @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" value="{{ old('country', $instructor->country) }}"
                                    class="form-control @error('country') is-invalid @enderror" placeholder="Select Country">
                                @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" name="state" value="{{ old('state', $instructor->state) }}"
                                    class="form-control @error('state') is-invalid @enderror" placeholder="Select State">
                                @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" value="{{ old('city', $instructor->city) }}"
                                    class="form-control @error('city') is-invalid @enderror" placeholder="Select City">
                                @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                    <option value="" disabled>Select Option</option>
                                    <option value="male" {{ old('gender', $instructor->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $instructor->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $instructor->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Facebook <span class="text-danger">*</span></label>
                                <input type="url" name="facebook" value="{{ old('facebook', $instructor->facebook) }}"
                                    class="form-control @error('facebook') is-invalid @enderror" placeholder="https://facebook.com">
                                @error('facebook') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Twitter</label>
                                <input type="url" name="twitter" value="{{ old('twitter', $instructor->twitter) }}"
                                    class="form-control @error('twitter') is-invalid @enderror" placeholder="https://twitter.com">
                                @error('twitter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">LinkedIn</label>
                                <input type="url" name="linkedin" value="{{ old('linkedin', $instructor->linkedin) }}"
                                    class="form-control @error('linkedin') is-invalid @enderror" placeholder="https://linkedin.com">
                                @error('linkedin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pinterest</label>
                                <input type="url" name="pinterest" value="{{ old('pinterest', $instructor->pinterest) }}"
                                    class="form-control @error('pinterest') is-invalid @enderror" placeholder="https://pinterest.com">
                                @error('pinterest') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">About Instructor <span class="text-danger">*</span></label>
                                <textarea name="about" rows="4"
                                    class="form-control @error('about') is-invalid @enderror">{{ old('about', $instructor->about) }}</textarea>
                                @error('about') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image <small class="text-muted">(leave blank to keep current)</small></label>
                                <input type="file" name="image"
                                    class="form-control @error('image') is-invalid @enderror">
                                <small class="text-muted d-block mt-1">Accepted Image Files: JPEG, JPG, PNG</small>
                                <small class="text-muted d-block">Accepted Size: 300 × 300 (1MB)</small>
                                @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                @if ($instructor->image)
                                    <label class="form-label d-block">Current Image</label>
                                    <img src="{{ Storage::url($instructor->image) }}" alt="{{ $instructor->first_name }}"
                                        width="100" height="100" class="rounded" style="object-fit: cover;">
                                @endif
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="1" {{ old('status', $instructor->status) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $instructor->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end mt-3">
                            <button type="submit" class="btn text-white bg-gradient-purple px-4 py-2">
                                <i class="fa fa-save me-1"></i> Update Instructor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection