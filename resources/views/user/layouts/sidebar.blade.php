<aside id="sidebar"
    class="bg-gradient-to-b from-slate-900 to-slate-800 text-white flex flex-col fixed h-full w-64 sidebar-transition z-40
           -translate-x-full md:translate-x-0 border-r border-slate-700/50">

    <!-- Logo / Brand -->
    <div class="px-5 py-5 flex items-center justify-between border-b border-slate-700/50">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-900/30">
                <i class="fas fa-graduation-cap text-white text-sm"></i>
            </div>
            <span class="text-base font-bold tracking-tight text-white">Student Panel</span>
        </div>
        <button id="closeSidebar" class="md:hidden text-slate-400 hover:text-white transition">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Mini Profile Card -->
    <div class="px-5 py-4 border-b border-slate-700/50">
        <div class="flex items-center gap-3">
            @if(Auth::guard('web')->user()->image)
                <img class="w-10 h-10 rounded-full object-cover border-2 border-slate-600" src="{{ Storage::url(Auth::guard('web')->user()->image) }}" alt="Profile">
            @else
                <img class="w-10 h-10 rounded-full object-cover border-2 border-slate-600" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('web')->user()->name ?? 'User') }}&background=0891b2&color=fff" alt="Profile">
            @endif
            <div class="min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::guard('web')->user()->name ?? 'Guest' }}</p>
                <p class="text-xs text-slate-400 truncate">{{ Auth::guard('web')->user()->email ?? Auth::guard('web')->user()->phone ?? '' }}</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">

        <p class="px-3 mb-2 text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Menu</p>

        <a href="{{ route('dashboard') }}"
            class="nav-link {{ request()->is('dashboard') ? 'nav-link-active' : '' }}">
            <span class="nav-icon"><i class="fas fa-house"></i></span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('user.courses.index') }}"
            class="nav-link {{ request()->routeIs('user.courses.*') ? 'nav-link-active' : '' }}">
            <span class="nav-icon"><i class="fas fa-graduation-cap"></i></span>
            <span>My Courses</span>
        </a>

        <a href="{{ route('user.ebooks.index') }}"
            class="nav-link {{ request()->routeIs('user.ebooks.*') ? 'nav-link-active' : '' }}">
            <span class="nav-icon"><i class="fas fa-book"></i></span>
            <span>My Ebooks</span>
        </a>

        <a href="{{ route('user.shop-orders.index') }}"
            class="nav-link {{ request()->routeIs('user.shop-orders.*') ? 'nav-link-active' : '' }}">
            <span class="nav-icon"><i class="fas fa-store"></i></span>
            <span>My Shop Orders</span>
        </a>

        {{--<a href="{{ route('wishlist.index') }}"
        class="nav-link {{ request()->is('wishlist.index') ? 'nav-link-active' : '' }}">
        <span class="nav-icon"><i class="fas fa-heart"></i></span>
        <span>Wishlist</span>
        </a>
        <a href="{{ route('order.index') }}"
            class="nav-link {{ request()->routeIs('order.index') ? 'nav-link-active' : '' }}">
            <span class="nav-icon"><i class="fas fa-receipt"></i></span>
            <span>Orders</span>
        </a>--}}
        {{--<a href="{{ route('levels') }}"
        class="nav-link {{ request()->routeIs('levels') ? 'nav-link-active' : '' }}">
        <span class="nav-icon"><i class="fas fa-gem"></i></span>
        <span>Level System</span>
        </a>--}}

        <p class="px-3 mt-5 mb-2 text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Account</p>

        <a href="{{ route('user.profile') }}"
            class="nav-link {{ request()->routeIs('user.profile') ? 'nav-link-active' : '' }}">
            <span class="nav-icon"><i class="fas fa-user"></i></span>
            <span>Profile</span>
        </a>

        <a href="{{ route('user.password.edit') }}"
            class="nav-link {{ request()->routeIs('user.password.edit') ? 'nav-link-active' : '' }}">
            <span class="nav-icon"><i class="fas fa-lock"></i></span>
            <span>Change Password</span>
        </a>

    </nav>

    <!-- Bottom: Logout -->
    <div class="p-3 border-t border-slate-700/50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-full text-red-300 hover:text-white hover:bg-red-600/20">
                <span class="nav-icon"><i class="fas fa-arrow-right-from-bracket"></i></span>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>

<style>
    .nav-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px 12px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 500;
        color: #cbd5e1; /* slate-300 */
        transition: all .15s ease-in-out;
    }
    .nav-link:hover {
        background: rgba(255,255,255,.06);
        color: #fff;
    }
    .nav-link-active {
        background: linear-gradient(90deg, rgba(6,182,212,.18), rgba(6,182,212,.04));
        color: #fff;
        font-weight: 600;
        position: relative;
    }
    .nav-link-active::before {
        content: '';
        position: absolute;
        left: -12px;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 20px;
        background: #06b6d4;
        border-radius: 0 4px 4px 0;
    }
    .nav-icon {
        width: 18px;
        text-align: center;
        font-size: 13px;
        flex-shrink: 0;
        opacity: .85;
    }
    .nav-link-active .nav-icon { opacity: 1; color: #22d3ee; }
</style>