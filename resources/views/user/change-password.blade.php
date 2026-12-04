@extends('user.layouts.app')
@section('title', 'Change Password')

@section('content')
<div class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="max-w-xl mx-auto">

        {{-- Page Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Change Password</h1>
            <p class="text-sm text-gray-500 mt-1">অ্যাকাউন্ট সুরক্ষিত রাখতে নিয়মিত পাসওয়ার্ড আপডেট করো</p>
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

        <form action="{{ route('user.password.update') }}" method="POST">
            @csrf

            {{-- ═══════════ Password Card ═══════════ --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-5">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-8 h-8 rounded-lg bg-cyan-50 flex items-center justify-center">
                        <i class="fa fa-shield-halved text-cyan-600 text-sm"></i>
                    </div>
                    <h3 class="font-semibold text-gray-800 text-sm">পাসওয়ার্ড পরিবর্তন</h3>
                </div>

                <div class="space-y-4">

                    {{-- Current Password --}}
                    <div>
                        <label for="current_password" class="form-label">বর্তমান পাসওয়ার্ড</label>
                        <div class="pw-field">
                            <input type="password" name="current_password" id="current_password" required
                                placeholder="বর্তমান পাসওয়ার্ড লিখো"
                                class="form-input @error('current_password') border-red-400 @enderror">
                            <button type="button" class="pw-toggle" onclick="togglePassword('current_password', this)">
                                <i class="fa fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="border-t border-dashed border-gray-200 pt-4">
                        {{-- New Password --}}
                        <div class="mb-4">
                            <label for="new_password" class="form-label">নতুন পাসওয়ার্ড</label>
                            <div class="pw-field">
                                <input type="password" name="new_password" id="new_password" required
                                    placeholder="নতুন পাসওয়ার্ড দাও (কমপক্ষে ৬ ডিজিট)"
                                    class="form-input @error('new_password') border-red-400 @enderror">
                                <button type="button" class="pw-toggle" onclick="togglePassword('new_password', this)">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            @error('new_password') <p class="form-error">{{ $message }}</p> @enderror
                        </div>

                        {{-- Confirm New Password --}}
                        <div>
                            <label for="new_password_confirmation" class="form-label">নতুন পাসওয়ার্ড নিশ্চিত করো</label>
                            <div class="pw-field">
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation" required
                                    placeholder="আবার নতুন পাসওয়ার্ড লিখো"
                                    class="form-input @error('new_password_confirmation') border-red-400 @enderror">
                                <button type="button" class="pw-toggle" onclick="togglePassword('new_password_confirmation', this)">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            @error('new_password_confirmation') <p class="form-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                </div>

                {{-- Security tip --}}
                <div class="flex items-start gap-2 mt-5 px-3 py-2.5 rounded-lg bg-amber-50 border border-amber-100">
                    <i class="fa fa-circle-info text-amber-500 text-xs mt-0.5"></i>
                    <p class="text-xs text-amber-700">শক্তিশালী পাসওয়ার্ডের জন্য অক্ষর, সংখ্যা এবং চিহ্ন মিলিয়ে ব্যবহার করো। কারো সাথে পাসওয়ার্ড শেয়ার করো না।</p>
                </div>
            </div>

            {{-- ═══════════ Save Button ═══════════ --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('user.profile') }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-500 hover:bg-gray-100 transition">
                    বাতিল
                </a>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-700 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition flex items-center gap-2">
                    <i class="fa fa-check"></i> পাসওয়ার্ড আপডেট করো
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
        padding: 10px 42px 10px 14px;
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
    .pw-field { position: relative; }
    .pw-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #9ca3af;
        font-size: 13px;
        cursor: pointer;
        transition: color .15s ease-in-out;
    }
    .pw-toggle:hover { color: #06b6d4; }
</style>

@section('scripts')
<script>
    function togglePassword(fieldId, btn) {
        const input = document.getElementById(fieldId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection

@endsection