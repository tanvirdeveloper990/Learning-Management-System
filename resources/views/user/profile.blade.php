@extends('user.layouts.app')
@section('title', 'Profile Settings')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="max-w-3xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Profile Settings</h1>
            <p class="text-sm text-gray-500 mt-1">তোমার ব্যক্তিগত তথ্য এখান থেকে আপডেট করো</p>
        </div>

        {{-- Error Messages --}}
        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-5 text-sm">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- ═══════════ Avatar Card ═══════════ --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-5">
                    <div class="relative flex-shrink-0">
                        <img id="preview-image"
                            src="{{ $user->image ? Storage::url($user->image) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=0891b2&color=fff&size=128' }}"
                            class="w-20 h-20 rounded-full object-cover border-4 border-cyan-50 shadow-sm">
                        <label for="image"
                            class="absolute -bottom-1 -right-1 w-7 h-7 bg-cyan-600 hover:bg-cyan-700 rounded-full flex items-center justify-center cursor-pointer border-2 border-white shadow-sm transition">
                            <i class="fa fa-camera text-white text-xs"></i>
                        </label>
                        <input type="file" name="image" id="image" accept="image/*" class="hidden">
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $user->name }}</h3>
                        <p class="text-sm text-gray-400">প্রোফাইল ছবি পরিবর্তন করতে ক্যামেরা আইকনে ক্লিক করো</p>
                        @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- ═══════════ Basic Info Card ═══════════ --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 rounded-lg bg-cyan-50 flex items-center justify-center">
                        <i class="fa fa-user text-cyan-600 text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 text-sm">মূল তথ্য</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">পুরো নাম</label>
                        <input type="text" name="name" value="{{ $user->name }}" required
                            class="form-input @error('name') border-red-400 @enderror">
                        @error('name') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">মোবাইল নম্বর</label>
                        <input type="text" name="phone" value="{{ $user->phone }}"
                            class="form-input @error('phone') border-red-400 @enderror">
                        @error('phone') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="form-label">ইমেইল ঠিকানা</label>
                        <input type="email" name="email" value="{{ $user->email }}" required
                            class="form-input @error('email') border-red-400 @enderror">
                        @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="form-label">লিঙ্গ <span class="text-gray-300">(ঐচ্ছিক)</span></label>
                        <select name="gender" class="form-input">
                            <option value="">নির্বাচন করো</option>
                            <option value="Male" {{ $user->gender=='Male'?'selected':'' }}>পুরুষ</option>
                            <option value="Female" {{ $user->gender=='Female'?'selected':'' }}>নারী</option>
                            <option value="Other" {{ $user->gender=='Other'?'selected':'' }}>অন্যান্য</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">জন্ম তারিখ <span class="text-gray-300">(ঐচ্ছিক)</span></label>
                        <input type="date" name="dob" value="{{ $user->dob }}" class="form-input">
                    </div>
                </div>
            </div>

            {{-- ═══════════ Address Card ═══════════ --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 rounded-lg bg-cyan-50 flex items-center justify-center">
                        <i class="fa fa-location-dot text-cyan-600 text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 text-sm">ঠিকানা</h3>
                </div>

                <div>
                    <label class="form-label">সম্পূর্ণ ঠিকানা <span class="text-gray-300">(ঐচ্ছিক)</span></label>
                    <input type="text" name="address" value="{{ $user->address }}"
                        placeholder="বাসা/রোড, এলাকা, জেলা"
                        class="form-input @error('address') border-red-400 @enderror">
                    @error('address') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- ═══════════ Save Button ═══════════ --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('user.profile') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-500 hover:bg-gray-100 transition">
                    বাতিল
                </a>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition flex items-center gap-2">
                    <i class="fa fa-check"></i> সংরক্ষণ করো
                </button>
            </div>

        </form>
    </div>
</div>

<style>
    .form-label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #4b5563;
        margin-bottom: 6px;
    }
    .form-input {
        width: 100%;
        border: 1.5px solid #e5e7eb;
        background: #fafbfc;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: 13.5px;
        color: #111827;
        transition: all .15s ease-in-out;
    }
    .form-input:focus {
        border-color: #06b6d4;
        background: #fff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, .12);
    }
    .form-error {
        color: #ef4444;
        font-size: 11.5px;
        margin-top: 4px;
    }
</style>

@section('script')
<script>
document.getElementById('image').addEventListener('change', function (event) {
    const preview = document.getElementById('preview-image');
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection

@endsection