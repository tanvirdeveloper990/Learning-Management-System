@extends('layouts.app')
@section('title', 'পাসওয়ার্ড ভুলে গেছেন?')

@section('content')
@include('auth._otp-styles')

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-9">
                <div class="auth-card">

                    <div class="auth-icon-badge">🔑</div>
                    <h2 class="auth-title">পাসওয়ার্ড ভুলে গেছেন?</h2>
                    <p class="auth-subtitle">তোমার রেজিস্টার্ড ফোন নম্বর দাও, OTP পাঠানো হবে</p>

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

                    <form action="{{ route('phone.forgot.send-otp') }}" method="POST" id="forgotForm">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label">মোবাইল নম্বর</label>
                            <div class="input-group-icon">
                                <i class="fas fa-mobile-screen field-icon"></i>
                                <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" value="{{ old('phone') }}" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-auth w-100" id="forgotBtn">
                            <span id="forgotBtnText">OTP পাঠাও</span>
                        </button>

                        <p class="text-center mt-4 text-muted small mb-0" style="font-family:'Hind Siliguri',sans-serif;">
                            মনে পড়ে গেছে? <a href="{{ route('login') }}" class="auth-link">লগ ইন করো</a>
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
    document.getElementById('forgotForm').addEventListener('submit', function () {
        document.getElementById('forgotBtn').disabled = true;
        document.getElementById('forgotBtnText').textContent = 'OTP পাঠানো হচ্ছে...';
    });
</script>
@endsection