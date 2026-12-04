<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পেজ পাওয়া যায়নি (৪০৪){{ isset($siteName) && $siteName ? ' - ' . $siteName : '' }}</title>
    <meta name="robots" content="noindex, follow">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: #f7f8fb;
            background-image:
                radial-gradient(circle at 15% 20%, rgba(11,95,216,.06) 0%, transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(11,95,216,.06) 0%, transparent 45%);
            color: #0f1f3d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .wrap {
            max-width: 540px;
            width: 100%;
            text-align: center;
            background: #fff;
            border-radius: 20px;
            padding: 44px 32px 38px;
            box-shadow: 0 20px 50px -20px rgba(15, 31, 61, 0.15);
            border: 1px solid #eef1f7;
        }

        .logo { margin-bottom: 22px; }
        .logo img { max-height: 44px; }
        .logo-fallback {
            font-weight: 800;
            font-size: 20px;
            color: #0b5fd8;
        }

        .code {
            font-size: 96px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -2px;
            background: linear-gradient(135deg, #0b5fd8, #073b91);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .illustration { margin: 6px 0 22px; }
        .illustration svg { width: 130px; height: 130px; }

        h1 {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #0f1f3d;
        }

        p.desc {
            color: #5b6b8c;
            font-size: 14.5px;
            line-height: 1.75;
            margin-bottom: 28px;
        }

        .actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 26px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 26px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all .2s ease;
        }
        .btn-primary { background: #0b5fd8; color: #fff; }
        .btn-primary:hover { background: #073b91; transform: translateY(-1px); }
        .btn-outline { background: #fff; color: #0b5fd8; border: 1.5px solid #d7e3fb; }
        .btn-outline:hover { border-color: #0b5fd8; background: #f5f9ff; }

        .quick-links {
            border-top: 1px solid #eef1f7;
            padding-top: 20px;
            font-size: 13px;
            color: #8b96ab;
        }
        .quick-links a {
            color: #0b5fd8;
            text-decoration: none;
            font-weight: 600;
            margin: 0 6px;
        }
        .quick-links a:hover { text-decoration: underline; }
        .sep { color: #d7dbe6; }

        @media (max-width: 480px) {
            .wrap { padding: 34px 20px 28px; border-radius: 16px; }
            .code { font-size: 74px; }
            .illustration svg { width: 105px; height: 105px; }
        }
    </style>
</head>
<body>

    <div class="wrap">

        @php
            // ✅ Setting model safely load — যদি কোনো কারণে DB/model access fail করে, error page যেন নিজেই ভেঙে না পড়ে
            $footerSetting = null;
            try {
                $footerSetting = \App\Models\Setting::first();
            } catch (\Throwable $e) {
                $footerSetting = null;
            }
        @endphp

        <div class="logo">
            @if($footerSetting && !empty($footerSetting->header_logo))
                <a href="{{ url('/') }}">
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($footerSetting->header_logo) }}"
                         alt="{{ $footerSetting->company_name ?? 'Logo' }}">
                </a>
            @else
                <a href="{{ url('/') }}" class="logo-fallback">{{ $footerSetting->company_name ?? config('app.name') }}</a>
            @endif
        </div>

        <div class="code">৪০৪</div>

        <div class="illustration">
            <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="88" fill="#eef3fd"/>
                <circle cx="72" cy="90" r="8" fill="#0b5fd8"/>
                <circle cx="128" cy="90" r="8" fill="#0b5fd8"/>
                <path d="M62 125 Q100 100 138 125" stroke="#0b5fd8" stroke-width="7" stroke-linecap="round" fill="none"/>
                <path d="M40 60 L52 72 M52 60 L40 72" stroke="#0b5fd8" stroke-width="4" stroke-linecap="round" opacity=".5"/>
                <path d="M148 55 L160 67 M160 55 L148 67" stroke="#0b5fd8" stroke-width="4" stroke-linecap="round" opacity=".5"/>
            </svg>
        </div>

        <h1>দুঃখিত! এই পেজটি খুঁজে পাওয়া যায়নি</h1>
        <p class="desc">
            আপনি যে পেজ বা লিংকটি খুঁজছেন সেটি হয়তো মুছে ফেলা হয়েছে, ঠিকানা পরিবর্তন হয়েছে,
            অথবা সাময়িকভাবে অনুপলব্ধ আছে। চিন্তা নেই — নিচের বাটন থেকে আবার শুরু করতে পারেন।
        </p>

        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9.5 12 3l9 6.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V9.5Z"/>
                </svg>
                হোমপেজে ফিরে যান
            </a>

            @if(\Illuminate\Support\Facades\Route::has('contacts'))
            <a href="{{ route('contacts') }}" class="btn btn-outline">
                যোগাযোগ করুন
            </a>
            @endif
        </div>

        <div class="quick-links">
            @if(\Illuminate\Support\Facades\Route::has('shop'))
                <a href="{{ route('shop') }}">শপ</a><span class="sep">|</span>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('all.courses'))
                <a href="{{ route('all.courses') }}">সকল কোর্স</a><span class="sep">|</span>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('ebook'))
                <a href="{{ route('ebook') }}">ই-বুক</a>
            @endif
        </div>

    </div>

</body>
</html>