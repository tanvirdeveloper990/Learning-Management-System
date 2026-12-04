@php

$setting = \App\Models\Setting::first();
@endphp
@php
    use App\Models\Wishlist;
    $wishlistCount = 0;

    if (auth()->check()) {
        $wishlistCount = Wishlist::where('user_id', auth()->id())->count();
    }
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ $setting->favicon ? Storage::url($setting->favicon) : asset('/assets/img/null.png') }}">
      <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <style>
        body { font-family: -apple-system, 'Segoe UI', 'Hind Siliguri', sans-serif; }

        /* Sidebar scrollbar styling */
        nav::-webkit-scrollbar { width: 5px; }
        nav::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.15); border-radius: 3px; }

        .sidebar-transition { transition: all 0.3s ease; }

        /* ── Header icon buttons ── */
        .icon-btn {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            background: #f8fafc; border: 1px solid #eef1f6;
            cursor: pointer; transition: all .15s ease-in-out; position: relative;
        }
        .icon-btn:hover { background: #eef2ff; border-color: #c7d2fe; }
        .icon-btn img { width: 17px; height: 17px; }

        .header-badge {
            position: absolute; top: -5px; right: -5px;
            background: #dc2626; color: #fff; font-size: 10px; font-weight: 700;
            width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid #fff;
        }

        /* ── Profile dropdown ── */
        #profileDropdown {
            border: 1px solid #eef1f6;
            box-shadow: 0 12px 32px rgba(15, 23, 42, .12);
        }
        .profile-menu-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 16px; font-size: 13.5px; color: #374151;
            transition: background .12s ease-in-out;
        }
        .profile-menu-item:hover { background: #f8fafc; color: #0891b2; }
        .profile-menu-item i { width: 15px; text-align: center; color: #9ca3af; font-size: 12.5px; }
        .profile-menu-item:hover i { color: #0891b2; }
    </style>
    @yield('styles')
</head>


<body class="bg-gray-100">

    <div class="flex h-screen relative">

        <!-- Mobile Overlay -->
        <div id="mobileOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden"></div>

        <!-- Sidebar -->
        @include('user.layouts.sidebar')

        <!-- Main Content -->
        <div id="mainContent" class="flex-1 flex flex-col transition-all duration-300 md:ml-64 overflow-hidden">

            <!-- Topbar -->
            <header class="bg-white border-b border-gray-100 shadow-sm flex items-center justify-between px-4 sm:px-6 py-3 sticky top-0 z-20">

                <!-- Left Section -->
                <div class="flex items-center gap-3">
                    <!-- Mobile toggle -->
                    <button id="mobileToggle" class="md:hidden icon-btn text-gray-600">
                        <i class="fas fa-bars text-sm"></i>
                    </button>

                    <!-- Desktop toggle -->
                    <button id="sidebarToggle" class="hidden md:flex icon-btn text-gray-600">
                        <i class="fas fa-bars text-sm"></i>
                    </button>

                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold text-gray-800">@yield('title', 'Dashboard')</p>
                        
                    </div>
                </div>

                <!-- Right Section -->
                <div class="flex items-center gap-2 sm:gap-3">

                    <!-- Home Icon -->
                    <div class="icon-btn" onclick="window.open('{{ url('/') }}', '_blank')" title="Go to Home">
                        <img src="https://img.icons8.com/ios-filled/24/1e40af/home.png" alt="Home" />
                    </div>

                    <!-- Wishlist Icon -->
                    {{--<div onclick="goToWishlist()" class="icon-btn" title="Wishlist">
                        <img src="https://img.icons8.com/ios-filled/24/fa314a/like.png" />
                        <span class="header-badge wishlist-count">{{ $wishlistCount ?? 0 }}</span>
                    </div>--}}

                    <!-- Cart Icon -->
                    <div onclick="checkOut()" class="icon-btn" title="Cart">
                        <img src="https://img.icons8.com/ios-filled/24/1e40af/shopping-cart.png" />
                        <span class="header-badge cart">0</span>
                    </div>

                    <div class="w-px h-7 bg-gray-200 mx-1 hidden sm:block"></div>

                    <!-- Profile Dropdown -->
                    <div class="relative">
                        <button id="profileBtn" class="flex items-center gap-2 focus:outline-none pl-1 pr-2 py-1 rounded-xl hover:bg-gray-50 transition">
                            @if(Auth::guard('web')->user()->image)
                            <img class="w-8 h-8 rounded-full object-cover border-2 border-gray-100" src="{{ Storage::url(Auth::guard('web')->user()->image) }}" alt="Profile">
                            @else
                            <img class="w-8 h-8 rounded-full object-cover border-2 border-gray-100" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('web')->user()->name ?? 'User') }}&background=0891b2&color=fff" alt="Profile">
                            @endif
                            <span class="hidden md:block font-semibold text-gray-700 text-sm">{{ Auth::guard('web')->user()->name ?? 'Guest' }}</span>
                            <i class="fas fa-chevron-down text-gray-400 text-xs hidden md:block"></i>
                        </button>

                        <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-56 bg-white rounded-xl overflow-hidden z-50">
                            <div class="px-4 py-3 bg-gray-50 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ Auth::guard('web')->user()->name ?? 'Guest' }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ Auth::guard('web')->user()->email ?? Auth::guard('web')->user()->phone ?? '' }}</p>
                            </div>
                            <a href="{{ route('user.profile') }}" class="profile-menu-item">
                                <i class="fas fa-user"></i> Profile
                            </a>
                            <a href="{{ route('user.password.edit') }}" class="profile-menu-item">
                                <i class="fas fa-lock"></i> Change Password
                            </a>
                            <div class="border-t border-gray-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="profile-menu-item w-full text-left text-red-500">
                                    <i class="fas fa-arrow-right-from-bracket" style="color:#f87171;"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>


            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- ========== jQuery Script ========== -->
    <script>
        $(document).ready(function() {
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            const mobileOverlay = $('#mobileOverlay');

            // Sidebar toggle (Desktop)
            $('#sidebarToggle').on('click', function() {
                if (sidebar.width() > 0) {
                    sidebar.width(0).addClass('overflow-hidden');
                    mainContent.removeClass('md:ml-64').addClass('md:ml-0');
                } else {
                    sidebar.width(256).removeClass('overflow-hidden');
                    mainContent.removeClass('md:ml-0').addClass('md:ml-64');
                }
            });

            // Mobile Sidebar
            $('#mobileToggle').on('click', function() {
                sidebar.css('transform', 'translateX(0)');
                mobileOverlay.removeClass('hidden');
            });

            $('#closeSidebar, #mobileOverlay').on('click', function() {
                sidebar.css('transform', 'translateX(-100%)');
                mobileOverlay.addClass('hidden');
            });

            // Dropdown toggle
            $('.dropdown-btn').on('click', function() {
                const menu = $(this).next('.dropdown-menu');
                menu.slideToggle(200);
                $(this).find('i').toggleClass('rotate-180');
            });

            // Profile dropdown
            $('#profileBtn').on('click', function(e) {
                e.stopPropagation();
                $('#profileDropdown').toggle();
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#profileDropdown, #profileBtn').length) {
                    $('#profileDropdown').hide();
                }
            });
        });
    </script>


    @if(session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    </script>
    @endif
    @if(session('error'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });
    </script>
    @endif
    <script>
        $(document).ready(function() {
            $('.delete-btn').on('click', function(e) {
                e.preventDefault();
                var itemId = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to delete this item?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#delete-form-' + itemId).submit();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Not Deleted!',
                            text: 'You have cancelled the deletion.'
                        });
                    }
                });


            });
        });
    </script>

    <script>
        $(document).on('click', '.add-to-wishlist', function(e) {
            e.preventDefault(); // prevent default link behavior

            let icon = $(this);
            let productId = icon.data('id');

            $.ajax({
                url: "{{ route('wishlist.store') }}",
                method: "POST",
                data: {
                    product_id: productId,
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    if (res.status === 'error') {
                        toastr.warning(res.message); // ⚠️ লগইন না থাকলে warning
                        return;
                    }

                    if (res.status === 'added') {
                        toastr.success(res.message); // ✅ Added
                    } 
                    else if (res.status === 'removed') {
                        toastr.info(res.message); // ℹ️ Removed
                    }

                    // 🔁 Reload the page after wishlist update
                    setTimeout(function() {
                        location.reload();
                    }, 100); // 0.5s delay so toastr shows briefly
                },
                error: function() {
                    toastr.error('Please login to add to wishlist.');
                }
            });
        });

        // ✅ Toastr settings
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "2000"
        }
        </script>
        <script>
        function goToWishlist() {
            @if(auth()->guard('web')->check())
            window.location.href = "{{ route('wishlist.index') }}";
            @else
            toastr.warning('Please login to view your wishlist.');
            @endif
        }

        // Toastr settings
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000"
        }
    </script>
    <script>
        function checkOut()
        {
            window.location.href = "{{ route('shop') }}";
        }
    </script>



    @yield('scripts')
</body>
</html>