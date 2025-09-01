<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="#home" class="logo">Nuansa GYM</a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item {{ \Route::is('dashboard.index') ? 'active' : '' }}">
            <a class="menu-link" href="{{ route('dashboard.index') }}">
                <i class="menu-icon tf-icons bx bxs-dashboard"></i>
                <div data-i18n="Analytics">Dashboard</div>
            </a>
        </li>

        <!-- Articles Management -->
        <li class="menu-item {{ \Route::is('dashboard.articles.*') ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div data-i18n="Articles">Kelola Artikel</div>
                @php
                    $articleStats = \App\Helpers\ArticleHelper::getStatistics();
                @endphp
                @if($articleStats['recent'] > 0)
                    <span class="badge badge-center rounded-pill bg-danger ms-auto">{{ $articleStats['recent'] }}</span>
                @endif
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('dashboard.articles.index') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.articles.index') }}" class="menu-link">
                        <div data-i18n="All Articles">Semua Artikel</div>
                        <span class="badge badge-center rounded-pill bg-primary ms-auto">{{ $articleStats['total'] }}</span>
                    </a>
                </li>
                <li class="menu-item {{ \Route::is('dashboard.articles.create') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.articles.create') }}" class="menu-link">
                        <div data-i18n="Add Article">Tambah Artikel</div>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</aside>
