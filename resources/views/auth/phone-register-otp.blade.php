@extends('layouts.app')
@section('title', 'OTP যাচাই করুন')

@section('content')
@include('auth._otp-styles')

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-9">
                <div class="auth-card">

                    <div class="auth-icon-badge">📱</div>
                    <h2 class="auth-title">OTP যাচাই করুন</h2>
                    <p class="auth-subtitle">নিচের নম্বরে পাঠানো ৬ ডিজিটের কোডটি লিখুন</p>
                    <p class="otp-phone-display">{{ $phone }}</p>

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

                    <form action="{{ route('phone.register.verify') }}" method="POST" id="otpForm">
                        @csrf
                        <input type="hidden" name="otp" id="otpHidden">

                        <div class="otp-inputs">
                            <input type="text" maxlength="1" class="otp-box" inputmode="numeric" autofocus>
                            <input type="text" maxlength="1" class="otp-box" inputmode="numeric">
                            <input type="text" maxlength="1" class="otp-box" inputmode="numeric">
                            <input type="text" maxlength="1" class="otp-box" inputmode="numeric">
                            <input type="text" maxlength="1" class="otp-box" inputmode="numeric">
                            <input type="text" maxlength="1" class="otp-box" inputmode="numeric">
                        </div>

                        <button type="submit" class="btn btn-auth w-100 mt-3" id="verifyBtn">
                            <span id="verifyBtnText">যাচাই করো</span>
                        </button>

                        <div class="resend-wrap">
                            <span id="resendCountdownWrap">নতুন OTP পাঠানো যাবে <span id="resendCountdown">60</span> সেকেন্ড পর</span>
                            <button type="button" class="resend-btn d-none" id="resendBtn">আবার OTP পাঠাও</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    // OTP boxes -> auto-advance + hidden field এ জমা
    const boxes = document.querySelectorAll('.otp-box');
    const hidden = document.getElementById('otpHidden');

    function updateHidden() {
        hidden.value = Array.from(boxes).map(b => b.value).join('');
    }

    boxes.forEach((box, i) => {
        box.addEventListener('input', function () {
            this.value = this.value.replace(/\D/, '');
            if (this.value && i < boxes.length - 1) boxes[i + 1].focus();
            updateHidden();
        });
        box.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace' && !this.value && i > 0) boxes[i - 1].focus();
        });
        box.addEventListener('paste', function (e) {
            const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
            if (paste.length === boxes.length) {
                e.preventDefault();
                boxes.forEach((b, idx) => b.value = paste[idx] || '');
                updateHidden();
                boxes[boxes.length - 1].focus();
            }
        });
    });

    document.getElementById('otpForm').addEventListener('submit', function (e) {
        updateHidden();
        if (hidden.value.length !== 6) {
            e.preventDefault();
            alert('পুরো ৬ ডিজিটের OTP লিখুন।');
            return;
        }
        document.getElementById('verifyBtn').disabled = true;
        document.getElementById('verifyBtnText').textContent = 'যাচাই করা হচ্ছে...';
    });

    // Resend countdown
    let seconds = 60;
    const countdownEl = document.getElementById('resendCountdown');
    const countdownWrap = document.getElementById('resendCountdownWrap');
    const resendBtn = document.getElementById('resendBtn');

    const timer = setInterval(() => {
        seconds--;
        countdownEl.textContent = seconds;
        if (seconds <= 0) {
            clearInterval(timer);
            countdownWrap.classList.add('d-none');
            resendBtn.classList.remove('d-none');
        }
    }, 1000);

    resendBtn.addEventListener('click', function () {
        resendBtn.disabled = true;
        fetch("{{ route('phone.otp.resend') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                seconds = 60;
                countdownWrap.classList.remove('d-none');
                resendBtn.classList.add('d-none');
                resendBtn.disabled = false;
                clearInterval(timer);
                const newTimer = setInterval(() => {
                    seconds--;
                    countdownEl.textContent = seconds;
                    if (seconds <= 0) {
                        clearInterval(newTimer);
                        countdownWrap.classList.add('d-none');
                        resendBtn.classList.remove('d-none');
                    }
                }, 1000);
            } else {
                resendBtn.disabled = false;
            }
        });
    });
</script>
@endsection