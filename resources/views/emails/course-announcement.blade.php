<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteName }}</title>
</head>
<body style="margin:0; padding:0; background:#f4f2ff; font-family:'Segoe UI', 'Hind Siliguri', Arial, sans-serif; color:#1f2333;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f2ff; padding:28px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:620px; background:#ffffff; border-radius:16px; overflow:hidden; box-shadow:0 6px 24px rgba(30,27,75,.08);">

                {{-- Header --}}
                <tr>
                    <td style="background:linear-gradient(120deg,#1e3a8a 0%,#2563eb 55%,#7c3aed 100%); background-color:#4338ca; padding:24px 28px;">
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $siteName }}" style="max-height:40px; display:block; margin-bottom:10px;">
                        @else
                            <div style="color:#ffffff; font-size:20px; font-weight:700; margin-bottom:6px;">{{ $siteName }}</div>
                        @endif
                        <div style="color:rgba(255,255,255,.85); font-size:13px;">📘 {{ $courseName }}</div>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td style="padding:28px; font-size:15px; line-height:1.7; color:#334155;">
                        {!! $bodyHtml !!}
                    </td>
                </tr>

                {{-- CTA --}}
                <tr>
                    <td style="padding:0 28px 28px;">
                        <a href="{{ $courseUrl }}" style="display:inline-block; background:#4f46e5; color:#ffffff; text-decoration:none; font-weight:700; font-size:14px; padding:12px 22px; border-radius:10px;">
                            কোর্সে যাও →
                        </a>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="background:#faf8ff; border-top:1px solid #eeeaf9; padding:16px 28px; font-size:12px; color:#8b8aa6;">
                        তুমি <b>{{ $courseName }}</b> কোর্সে ভর্তি আছ বলে এই ইমেইলটা পেয়েছ।<br>
                        © {{ date('Y') }} {{ $siteName }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
