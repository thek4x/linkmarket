<aside class="navbar navbar-vertical navbar-expand-sm navbar-dark" data-bs-theme="dark">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button">
            <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark">
            <a href="#">
                {{ config('site.panel_title') }}
            </a>
        </h1>
        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">
                
                @foreach (config('panel_menu.menu') as $menu)
                    @php
                        $route = isset($menu['route']) && !empty($menu['route']) ? route($menu['route']) : '#';
                    @endphp
                    @if (isset($menu['sub_menu']) && is_array($menu['sub_menu']))
                        @php
                            $subRoute = isset($menu['route']) && !empty($menu['route']) ? route($menu['route']) : '#';
                        @endphp
                        <li class="nav-item dropdown ">
                            <a class="nav-link dropdown-toggle" href="{{ $subRoute }}"
                                id="dropdown{{ $loop->index }}" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                @if (isset($menu['icon']))
                                    <i class="{{ $menu['icon'] }}"></i> &nbsp;
                                @endif
                                <span class="nav-link-title">{{ $menu['title'] }}</span>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="dropdown{{ $loop->index }}">
                                @foreach ($menu['sub_menu'] as $sub)
                                    <li class="{{ Route::is($menu['route'].'*') ? 'active show' : '' }}">
                                        @php
                                            $subRoute =
                                                isset($sub['route']) && !empty($sub['route'])
                                                    ? route($sub['route'])
                                                    : '#';
                                        @endphp
                                        <a class="dropdown-item" href="{{ $subRoute }}">
                                            @if (isset($sub['icon']))
                                                <i class="{{ $sub['icon'] }}"></i> &nbsp;
                                            @endif
                                            {{ $sub['title'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ $route }}">
                                @if (isset($menu['icon']))
                                    <i class="{{ $menu['icon'] }}"></i> &nbsp;
                                @endif
                                <span class="nav-link-title">{{ $menu['title'] }}</span>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</aside>
