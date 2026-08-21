<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-mug-hot"></i>
        </div>
        <div class="sidebar-brand-text mx-3">MalCafe</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.reservations.index') }}">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Reservations</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Main</div>

    <li class="nav-item {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMenu"
            aria-expanded="{{ request()->routeIs('admin.menus.*') ? 'true' : 'false' }}" aria-controls="collapseMenu">
            <i class="fas fa-fw fa-utensils"></i>
            <span>Menu</span>
        </a>
        <div id="collapseMenu" class="collapse {{ request()->routeIs('admin.menus.*') ? 'show' : '' }}" aria-labelledby="headingMenu" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Menu Management:</h6>
                <a class="collapse-item" href="{{ route('admin.menus.index') }}">Add category</a>
                <a class="collapse-item" href="{{ route('admin.menus.index') }}">Add sub-menu/menu item</a>
                <a class="collapse-item" href="{{ route('admin.menus.index') }}">Upload image</a>
                <a class="collapse-item" href="{{ route('admin.menus.index') }}">Set bestseller</a>
                <a class="collapse-item" href="{{ route('admin.menus.index') }}">Hide/show menu</a>
            </div>
        </div>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.promos.index') }}">
            <i class="fas fa-fw fa-percent"></i>
            <span>Promo</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.galleries.index') }}">
            <i class="fas fa-fw fa-images"></i>
            <span>Gallery</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.testimonials.index') }}">
            <i class="fas fa-fw fa-comments"></i>
            <span>Testimonials</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Marketing</div>

    <li class="nav-item {{ request()->routeIs('admin.communities.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.communities.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Community membership</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.events.index') }}">
            <i class="fas fa-fw fa-calendar-day"></i>
            <span>Events</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.partnerships.*') || request()->routeIs('admin.partnership-inquiries.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.partnerships.index') }}">
            <i class="fas fa-fw fa-handshake"></i>
            <span>Partnership</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.vip-members.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.vip-members.index') }}">
            <i class="fas fa-fw fa-gem"></i>
            <span>VIP members</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Content</div>

    <li class="nav-item {{ request()->routeIs('admin.baristas.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.baristas.index') }}">
            <i class="fas fa-fw fa-user-friends"></i>
            <span>Baristas</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.careers.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.careers.index') }}">
            <i class="fas fa-fw fa-briefcase"></i>
            <span>Careers</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.news.index') }}">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>News</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.settings.edit') }}">
            <i class="fas fa-fw fa-cog"></i>
            <span>Website setting</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">System</div>

    <li class="nav-item {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.users.index') }}">
            <i class="fas fa-fw fa-user-cog"></i>
            <span>Users & Roles</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.logs.index') }}">
            <i class="fas fa-fw fa-list"></i>
            <span>Logs</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
