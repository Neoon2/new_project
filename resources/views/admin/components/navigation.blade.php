@props(['activeRoute' => ''])

<aside class="w-64 bg-white shadow flex flex-col py-6 px-4">
    <div class="mb-8">
        <span class="text-2xl font-bold text-[#222]">J4WIN Dashboard</span>
    </div>
    <nav class="flex-1">
        <ul class="space-y-2">
            <li>
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.dashboard' ? 'active' : '' }}">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.appointment') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.appointment' ? 'active' : '' }}">
                    <i class="fas fa-calendar-check mr-2"></i>Appointments
                </a>
            </li>
            <li>
                <a href="{{ route('admin.service') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.service' ? 'active' : '' }}">
                    <i class="fas fa-concierge-bell mr-2"></i>Services
                </a>
            </li>
            <li>
                <a href="{{ route('admin.therapist') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.therapist' ? 'active' : '' }}">
                    <i class="fas fa-user-md mr-2"></i>Therapists
                </a>
            </li>
            <li>
                <a href="{{ route('admin.reports') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.reports' ? 'active' : '' }}">
                    <i class="fas fa-chart-bar mr-2"></i>Reports
                </a>
            </li>
            <li>
                <a href="{{ route('admin.historylogs') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.historylogs' ? 'active' : '' }}">
                    <i class="fas fa-history mr-2"></i>History Logs
                </a>
            </li>
            <li>
                <a href="{{ route('admin.backup') }}" 
                   class="sidebar-link flex items-center px-4 py-2 rounded {{ $activeRoute === 'admin.backup' ? 'active' : '' }}">
                    <i class="fas fa-database mr-2"></i>Backup & Restore
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="sidebar-link flex items-center px-4 py-2 rounded w-full text-left">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</aside>
