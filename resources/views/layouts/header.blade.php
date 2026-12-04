@php
 use App\Models\Wishlist;
 $wishlistCount = 0;
 if (auth()->check()) {
 $wishlistCount = Wishlist::where('user_id', auth()->id())->count();
 }
@endphp

@php
    $courses = \App\Models\Category::where('status', 1)->where('type', 'course')->orderBy('serial')->get();
    $preparations = \App\Models\Category::where('status', 1)->where('type', 'preparation')->orderBy('serial')->get();

    // ── Marquee section এর জন্য Setting থেকে data ──
    $marqueeBg        = $setting->marquee_bg_color ?? '#ffffff';
    $marqueeTextColor = $setting->marquee_text_color ?? '#111827';
    $marqueeSepColor  = $setting->marquee_separator_color ?? '#f97316';
    $marqueeSpeed     = $setting->marquee_speed ?? '40s';

    $marqueeText1 = $setting->scrolling_text_1 ?? '২০২৬ শিক্ষাবর্ষের নতুন ব্যাচে ভর্তি চলছে। বিস্তারিত জানতে ভিজিট করুন।';
    $marqueeText2 = $setting->scrolling_text_2 ?? 'নিয়মিত ক্লাস, লাইভ এক্সাম ও শিক্ষক সহায়তায় প্রস্তুতি নিন আরও সহজে।';
    $marqueeText3 = $setting->scrolling_text_3 ?? null;
@endphp

<!-- ================= NOTICE MARQUEE BAR (Dynamic) ================= -->
<div class="notice-bar" style="background-color: {{ $marqueeBg }};">
    <div class="notice-icon"><i class="bi bi-megaphone-fill"></i></div>
    <div class="marquee-wrap">
      <div class="marquee-track" style="animation-duration: {{ $marqueeSpeed }};">

        {{-- ===== মূল সেট ===== --}}
        <span style="color: {{ $marqueeTextColor }};">{{ $marqueeText1 }}</span>

        @if ($marqueeText2)
            <span style="color: {{ $marqueeSepColor }};">✦</span>
            <span style="color: {{ $marqueeTextColor }};">{{ $marqueeText2 }}</span>
        @endif

        @if ($marqueeText3)
            <span style="color: {{ $marqueeSepColor }};">✦</span>
            <span style="color: {{ $marqueeTextColor }};">{{ $marqueeText3 }}</span>
        @endif

        {{-- ===== duplicate সেট (seamless loop এর জন্য) ===== --}}
        <span aria-hidden="true" style="color: {{ $marqueeTextColor }};">{{ $marqueeText1 }}</span>

        @if ($marqueeText2)
            <span aria-hidden="true" style="color: {{ $marqueeSepColor }};">✦</span>
            <span aria-hidden="true" style="color: {{ $marqueeTextColor }};">{{ $marqueeText2 }}</span>
        @endif

        @if ($marqueeText3)
            <span aria-hidden="true" style="color: {{ $marqueeSepColor }};">✦</span>
            <span aria-hidden="true" style="color: {{ $marqueeTextColor }};">{{ $marqueeText3 }}</span>
        @endif

      </div>
    </div>
</div>

<!-- ================= HEADER ================= -->
<header class="site-header">
    <div class="container">
      <div class="header-inner">

        <!-- mobile hamburger -->
        <button class="menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"
          aria-label="মেনু খুলুন">
          <i class="bi bi-list"></i>
        </button>

        <!-- logo -->
        <a href="/" class="logo">
          <img src="{{Storage::url($setting->header_logo)}}" alt="{{$setting->company_name}}">
        </a>

        <!-- desktop nav -->
        <nav class="main-nav d-none d-lg-flex">
          <ul>
            <li><a href="/">হোম</a></li>
            <li><a href="{{route('about')}}" class="{{ request()->is('about*') ? 'active' : '' }}">আমাদের সম্পর্কে</a></li>
           <li><a href="{{ route('free.courses') }}" class="{{ request()->routeIs('free.courses') ? 'active' : '' }}">ফ্রি কোর্স</a></li>

            <li><a href="{{ route('all.courses') }}" class="{{ request()->routeIs('all.courses') ? 'active' : '' }}">সকল কোর্স</a></li>
            <li class="has-dropdown">
              <a href="{{ route('all.courses') }}" class="{{ request()->routeIs('courses.by-class', 'courses.by-preparation') ? 'active' : '' }}">
                ক্যাটাগরিসমূহ<i class="bi bi-chevron-down"></i>
              </a>
              <ul class="dropdown-panel">

                <li class="has-submenu">
                  <a href="#">শ্রেণিভিত্তিক কোর্স <i class="bi bi-chevron-right submenu-arrow"></i></a>
                  <ul class="submenu-panel">
                    @foreach($courses as $course)
                    <li><a href="{{ route('courses.by-class', $course->slug) }}">{{$course->name}}</a></li>
                    @endforeach
                  </ul>
                </li>

                <li class="has-submenu">
                  <a href="#">পরীক্ষা প্রস্তুতি <i class="bi bi-chevron-right submenu-arrow"></i></a>
                  <ul class="submenu-panel">
                    @foreach($preparations as $preparation)
                    <li><a href="{{ route('courses.by-preparation', $preparation->slug) }}">{{$preparation->name}}</a></li>
                    @endforeach
                  </ul>
                </li>

              </ul>
            </li>
            <li><a href="{{route('ebook')}}" class="{{ request()->routeIs('ebook') ? 'active' : '' }}">ই-বুক</a></li>
            <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">শপ</a></li>
            <li><a href="{{ route('notices.index') }}" class="{{ request()->routeIs('notices.*') ? 'active' : '' }}">নোটিশ</a></li>
          </ul>
        </nav>

      <!-- login/register (desktop) -->
    <div class="header-actions d-none d-lg-flex">
        @auth
            <div class="dropdown user-dropdown">
                <a href="#" class="btn-auth dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> ড্যাশবোর্ড
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="bi bi-box-arrow-right"></i> লগ আউট
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @else
            <a href="{{ route('login') }}" class="btn-auth {{ request()->routeIs('login') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> লগ ইন / রেজিস্ট্রেশন
            </a>
        @endauth
    </div>

        <!-- spacer to keep logo centered on mobile -->
        <div class="header-spacer d-lg-none" aria-hidden="true"></div>

      </div>
    </div>
</header>

<!-- ================= MOBILE OFFCANVAS SIDEBAR ================= -->
<div class="offcanvas offcanvas-start mobile-sidebar" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
      <a href="/"><img src="{{Storage::url($setting->header_logo)}}" alt="{{$setting->company_name}}" class="sidebar-logo"></a>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="বন্ধ করুন"></button>
    </div>
    <div class="offcanvas-body">
      <ul class="sidebar-nav">
        <li><a href="/">হোম</a></li>
        <li><a href="{{route('about')}}" class="{{ request()->is('about*') ? 'active' : '' }}">আমাদের সম্পর্কে</a></li>
        <li><a href="{{ route('free.courses') }}" class="{{ request()->routeIs('free.courses') ? 'active' : '' }}">ফ্রি কোর্স</a></li>

        <li><a href="{{ route('all.courses') }}" class="{{ request()->routeIs('all.courses') ? 'active' : '' }}">সকল কোর্স</a></li>

        <li class="has-dropdown">
          <button type="button" class="dropdown-trigger">ক্যাটাগরিসমূহ <i class="bi bi-chevron-down"></i></button>
          <ul class="dropdown-panel-mobile">

            <li class="has-submenu-mobile">
              <button type="button" class="submenu-trigger">শ্রেণিভিত্তিক কোর্স <i
                  class="bi bi-chevron-down submenu-arrow-mobile"></i></button>
              <ul class="submenu-panel-mobile">
                @foreach($courses as $course)
                 <li><a href="{{ route('courses.by-class', $course->slug) }}">{{$course->name}}</a></li>
                @endforeach
              </ul>
            </li>

            <li class="has-submenu-mobile">
              <button type="button" class="submenu-trigger">পরীক্ষা প্রস্তুতি <i
                  class="bi bi-chevron-down submenu-arrow-mobile"></i></button>
              <ul class="submenu-panel-mobile">
                  @foreach($preparations as $preparation)
                    <li><a href="{{ route('courses.by-preparation', $preparation->slug) }}">{{$preparation->name}}</a></li>
                  @endforeach
              </ul>
            </li>

          </ul>
        </li>

        <li><a href="{{route('ebook')}}" class="{{ request()->routeIs('ebook') ? 'active' : '' }}">ই-বুক</a></li>
        <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">শপ</a></li>
            <li><a href="{{ route('notices.index') }}" class="{{ request()->routeIs('notices.*') ? 'active' : '' }}">নোটিশ</a></li>
      </ul>
      @auth
        <a href="{{ route('dashboard') }}" class="btn-auth btn-auth-mobile">
            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="btn-auth btn-auth-mobile w-100 text-start">
                <i class="bi bi-box-arrow-right"></i> লগ আউট
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="btn-auth btn-auth-mobile {{ request()->routeIs('login') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> লগ ইন / রেজিস্ট্রেশন
        </a>
    @endauth
    </div>
</div>