<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jakarta Garden City E-Catalog</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('/frontend') }}/assets/css/bootstrap.css">
    <link rel="stylesheet" href="{{ asset('/frontend') }}/assets/vendors/iconly/bold.css">

    @yield("style")

    <link rel="stylesheet" href="{{ asset('/frontend') }}/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="{{ asset('/frontend') }}/assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('/frontend') }}/assets/css/app.css">
    <link rel="shortcut icon" href="{{ asset('fav.ico') }}" type="image/x-icon">

    <style>
        body { background: #f7f8fa; }
        #main { padding-top: 0; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 16px 24px;
            margin: 0 -24px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar-title h4 {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
        }
        .topbar-title p {
            font-size: 13px;
            color: #888;
            margin: 0;
        }
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .topbar-user .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #eaf5ec;
            color: #3a7d44;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
        }
        .topbar-user .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }
        .page-content { padding: 0; }
        /* Better select/dropdown styling */
        .form-select, select.form-control, select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23666' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 12px;
            padding-right: 36px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 10px 36px 10px 14px;
            font-size: 14px;
            background-color: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-select:focus, select.form-control:focus, select:focus {
            border-color: #3a7d44;
            box-shadow: 0 0 0 3px rgba(58,125,68,0.1);
            outline: none;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 10px 14px;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: #3a7d44;
            box-shadow: 0 0 0 3px rgba(58,125,68,0.1);
        }
        /* Card styling for forms */
        .form-card, .card {
            border-radius: 14px !important;
        }
        /* Checkbox items with hover */
        .facility-check-item {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 10px 12px;
            transition: background 0.2s;
            cursor: pointer;
        }
        .facility-check-item:hover {
            background: #eaf5ec;
        }
    </style>
</head>

<body>
    <div id="app">
        @include('components.sidebar')
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <!-- Topbar -->
            <div class="topbar">
                <div class="topbar-title">
                    @yield('page-heading')
                </div>
                <div class="topbar-user">
                    @php $unreadNotifs = \App\Models\CmsNotification::where('user_id', Auth::id())->where('is_read', 0)->count(); @endphp
                    <a href="{{ url('notifications') }}" style="position:relative;color:#555;text-decoration:none;">
                        <i class="bi bi-bell" style="font-size:20px;"></i>
                        @if($unreadNotifs > 0)
                            <span style="position:absolute;top:-4px;right:-6px;background:#e65100;color:#fff;font-size:9px;width:16px;height:16px;border-radius:50%;display:flex;align-items:center;justify-content:center;">{{ $unreadNotifs }}</span>
                        @endif
                    </a>
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <span class="user-name d-none d-md-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                </div>
            </div>

            <div class="page-content">
                @yield('page-content')
            </div>

        </div>
    </div>
    </div>
    <script src="{{ asset('/frontend') }}/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="{{ asset('/frontend') }}/assets/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/frontend') }}/assets/js/main.js"></script>
    <script src="{{ URL::to('frontend') }}/assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="{{ URL::to('frontend') }}/assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="{{ URL::to('frontend') }}/assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>

    @stack('script')

    <script>
        $('body').on("click", ".hide-modal", function() {
            $(".modal:visible").modal('toggle');
        });
    </script>

</body>

</html>
