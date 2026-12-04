{{-- resources/views/auth/_otp-styles.blade.php --}}
<style>
    .auth-section {
        background: linear-gradient(160deg, #eaf1ff 0%, #f3ecff 45%, #fdf1f7 100%);
        padding: 60px 0; min-height: 85vh; display: flex; align-items: center;
        position: relative; overflow: hidden;
    }
    .auth-card {
        background: #fff; border-radius: 28px; box-shadow: 0 20px 50px rgba(79, 70, 229, .12);
        padding: 44px 40px; position: relative; z-index: 2;
    }
    .auth-icon-badge {
        width: 74px; height: 74px; margin: 0 auto 16px; border-radius: 22px;
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
        display: flex; align-items: center; justify-content: center;
        font-size: 2.1rem; box-shadow: 0 10px 24px rgba(37, 99, 235, .3);
    }
    .auth-title {
        font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif; font-weight: 800;
        font-size: 1.5rem; color: #1f2937; text-align: center; margin-bottom: 6px;
    }
    .auth-subtitle {
        font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif; text-align: center;
        color: #6b7280; font-size: .9rem; margin-bottom: 28px;
    }
    .form-label {
        font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif; font-weight: 700;
        font-size: .88rem; color: #374151; margin-bottom: 6px;
    }
    .form-control {
        border: 2px solid #eef0f5; background: #f9fafc; border-radius: 14px;
        padding: 12px 14px; font-size: .92rem; transition: all .2s ease;
    }
    .form-control:focus {
        border-color: #2563eb; background: #fff; box-shadow: 0 0 0 4px rgba(37, 99, 235, .1);
    }
    .input-group-icon { position: relative; }
    .input-group-icon .form-control { padding-left: 44px; }
    .input-group-icon i.field-icon {
        position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
        color: #9ca3af; z-index: 5; font-size: .92rem;
    }
    .toggle-eye {
        position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
        cursor: pointer; color: #9ca3af; z-index: 5; background: none; border: none; padding: 4px;
    }
    .toggle-eye:hover { color: #2563eb; }
    .btn-auth {
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%); color: #fff;
        font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif; font-weight: 700;
        font-size: 1rem; border-radius: 50px; padding: 13px; border: none;
        box-shadow: 0 10px 24px rgba(37, 99, 235, .28); transition: transform .18s ease, box-shadow .18s ease;
        text-align: center; display: flex; align-items: center; justify-content: center;
    }
    .btn-auth:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 14px 30px rgba(37, 99, 235, .36); }
    .btn-auth:disabled { opacity: .7; cursor: not-allowed; transform: none; }
    .auth-link { color: #2563eb; font-weight: 700; text-decoration: none; font-family: 'Hind Siliguri', 'Noto Sans Bengali', sans-serif; }
    .auth-link:hover { color: #7c3aed; text-decoration: underline; }
    .alert-custom-success { background: #ecfdf5; border-left: 4px solid #22c55e; color: #14532d; border-radius: 12px; padding: 14px 16px; font-family: 'Hind Siliguri', sans-serif; }
    .alert-custom-error { background: #fef2f2; border-left: 4px solid #ef4444; color: #7f1d1d; border-radius: 12px; padding: 14px 16px; font-family: 'Hind Siliguri', sans-serif; }

    /* ===== OTP input boxes ===== */
    .otp-inputs { display: flex; gap: 10px; justify-content: center; margin-bottom: 8px; }
    .otp-box {
        width: 48px; height: 56px; text-align: center; font-size: 1.4rem; font-weight: 700;
        border: 2px solid #eef0f5; border-radius: 14px; background: #f9fafc; color: #1f2937;
    }
    .otp-box:focus { border-color: #2563eb; background: #fff; box-shadow: 0 0 0 4px rgba(37, 99, 235, .1); outline: none; }
    .otp-phone-display { text-align: center; font-weight: 700; color: #2563eb; margin-bottom: 20px; font-family: 'Hind Siliguri', sans-serif; }
    .resend-wrap { text-align: center; margin-top: 16px; font-family: 'Hind Siliguri', sans-serif; font-size: .88rem; color: #6b7280; }
    .resend-btn { background: none; border: none; color: #2563eb; font-weight: 700; cursor: pointer; }
    .resend-btn:disabled { color: #9ca3af; cursor: not-allowed; }

    @media (max-width: 480px) {
        .auth-card { padding: 34px 24px; border-radius: 22px; }
        .otp-box { width: 40px; height: 50px; font-size: 1.2rem; }
    }
</style>