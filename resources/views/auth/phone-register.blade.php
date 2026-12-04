@extends('layouts.app')
@section('title', 'রেজিস্ট্রেশন')

@section('content')
@include('auth._otp-styles')

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-8 col-sm-9">
                <div class="auth-card">

                    <div class="auth-icon-badge">📝</div>
                    <h2 class="auth-title">অ্যাকাউন্ট তৈরি করো</h2>
                    <p class="auth-subtitle">তোমার ফোন নম্বর দিয়ে রেজিস্ট্রেশন করো — OTP আসবে SMS এ</p>

                    @if ($errors->any())
                    <div class="alert alert-custom-error alert-dismissible fade show mb-4" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li class="small">{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <form action="{{ route('phone.register.send-otp') }}" method="POST" id="registerForm">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">পুরো নাম</label>
                            <div class="input-group-icon">
                                <i class="fas fa-user field-icon"></i>
                                <input type="text" name="name" class="form-control" placeholder="তোমার পুরো নাম লিখো" value="{{ old('name') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">মোবাইল নম্বর</label>
                            <div class="input-group-icon">
                                <i class="fas fa-mobile-screen field-icon"></i>
                                <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" value="{{ old('phone') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">পাসওয়ার্ড</label>
                            <div class="input-group-icon position-relative">
                                <i class="fas fa-lock field-icon"></i>
                                <input type="password" name="password" class="form-control" id="password" placeholder="একটি পাসওয়ার্ড দাও" required style="padding-right:42px;">
                                <button type="button" class="toggle-eye" id="togglePassword"><i class="fas fa-eye" id="eyeIcon"></i></button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">পাসওয়ার্ড নিশ্চিত করো</label>
                            <div class="input-group-icon position-relative">
                                <i class="fas fa-lock field-icon"></i>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="আবার পাসওয়ার্ড লিখো" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-auth w-100" id="registerBtn">
                            <span id="registerBtnText">OTP পাঠাও</span>
                        </button>

                        <p class="text-center mt-4 text-muted small mb-0" style="font-family:'Hind Siliguri',sans-serif;">
                            আগে থেকেই অ্যাকাউন্ট আছে? <a href="{{ route('login') }}" class="auth-link">লগ ইন করো</a>
                        </p>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        document.getElementById('eyeIcon').classList.toggle('fa-eye');
        document.getElementById('eyeIcon').classList.toggle('fa-eye-slash');
    });

    const registerForm = document.getElementById('registerForm');
    registerForm?.addEventListener('submit', function () {
        document.getElementById('registerBtn').disabled = true;
        document.getElementById('registerBtnText').textContent = 'OTP পাঠানো হচ্ছে...';
    });
</script>
@endsection