<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-shopping-cart"></i></div>
        <div class="sidebar-brand-text mx-3">{{ config('app.name', 'Laravel') }}</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    @php 
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $permissions = $user->permissions ?? [];
    @endphp

    @if($isAdmin)
        <div class="sidebar-heading">Admin Only</div>
        <li class="nav-item {{ request()->routeIs('staff.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('staff.index') }}">
                <i class="fas fa-fw fa-user-shield"></i>
                <span>Staff Management</span>
            </a>
        </li>
        <li class="nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('settings.index') }}">
                <i class="fas fa-fw fa-tools"></i>
                <span>Website Settings</span>
            </a>
        </li>
    @endif

    <div class="sidebar-heading">Shop Management</div>

    @if($isAdmin || in_array('categories', $permissions))
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTaxonomy">
            <i class="fas fa-fw fa-folder"></i><span>Taxonomy</span>
        </a>
        <div id="collapseTaxonomy" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('categories.index') }}">Categories</a>
                <a class="collapse-item" href="{{ route('brands.index') }}">Brands</a>
            </div>
        </div>
    </li>
    @endif

    @if($isAdmin || in_array('products', $permissions))
    <li class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('products.index') }}">
            <i class="fas fa-fw fa-box"></i><span>Products</span>
        </a>
    </li>
    @endif

    @if($isAdmin || in_array('orders', $permissions))
    <li class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('orders.index') }}">
            <i class="fas fa-fw fa-shopping-basket"></i><span>Orders</span>
        </a>
    </li>
    @endif

    @if($isAdmin || in_array('coupons', $permissions) || in_array('campaigns', $permissions))
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMarketing">
            <i class="fas fa-fw fa-bullhorn"></i><span>Marketing</span>
        </a>
        <div id="collapseMarketing" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('coupons.index') }}">Coupons</a>
                <a class="collapse-item" href="{{ route('campaigns.index') }}">Campaigns</a>
                <a class="collapse-item" href="{{ route('sliders.index') }}">Sliders</a>
            </div>
        </div>
    </li>
    @endif

    @if($isAdmin || in_array('blogs', $permissions) || in_array('pages', $permissions))
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCMS">
            <i class="fas fa-fw fa-file-alt"></i><span>CMS Lite</span>
        </a>
        <div id="collapseCMS" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('blogs.index') }}">Blogs</a>
                <a class="collapse-item" href="{{ route('pages.index') }}">Pages</a>
            </div>
        </div>
    </li>
    @endif

    @if($isAdmin || in_array('customers', $permissions))
    <li class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('customers.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Customers</span>
        </a>
    </li>
    @endif

    <div class="text-center d-none d-md-inline mt-4">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>