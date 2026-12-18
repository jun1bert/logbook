<aside class="elab-sidebar">

    {{-- Branding --}}
    <div class="elab-brand">

        <div class="elab-brand-icon">
            <img src="{{ asset('images/mis-logo.png') }}" alt="" width="32" height="32">
        </div>

        <div class="elab-brand-text">
            <div class="elab-brand-name">
                NVSU eLab
            </div>

            <div class="elab-brand-subtitle">
                ELECTRONIC LOGBOOK
            </div>
        </div>

    </div>

    {{-- Navigation --}}
    <nav class="elab-navigation" aria-label="Main navigation">

        <div class="elab-nav-label">
            Workspace
        </div>

        <x-elab.nav-item
            label="Dashboard"
            icon="dashboard"
            route="admin.dashboard"
        />

        <x-elab.nav-item
            label="All Logbook Entries"
            icon="book"
            route="admin.logbook.index"
        />

        <x-elab.nav-item
            label="Computer Usage"
            icon="monitor"
            route="admin.computer.index"
        />

        <x-elab.nav-item
            label="UConnect Assistance"
            icon="headset"
            route="admin.uconnect.index"
        />

        <x-elab.nav-item
            label="Reports & Analytics"
            icon="chart"
            route="admin.reports.index"
        />

        @if (auth()->user()->isSuperAdmin())

            <div class="elab-nav-label">
                Management
            </div>

            <x-elab.nav-item
    label="Locations"
    icon="location"
    route="admin.locations.index"
    active-pattern="admin.locations.*"
/>

            <x-elab.nav-item
                label="Kiosk Devices"
                icon="monitor"
                route="admin.kiosks.index"
            />

            <x-elab.nav-item
    label="Concern Categories"
    icon="list"
    route="admin.concerns.index"
    active-pattern="admin.concerns.*"
/>

            <x-elab.nav-item
                label="User Management"
                icon="users"
                route="admin.users.index"
            />

            <x-elab.nav-item
                label="Activity Logs"
                icon="history"
                route="admin.activity.index"
            />

            <x-elab.nav-item
                label="Settings"
                icon="settings"
                route="admin.settings.index"
            />

        @endif

        <div class="elab-nav-label">
            Account
        </div>

        <x-elab.nav-item
            label="Profile"
            icon="profile"
            route="profile.edit"
        />

    </nav>

    {{-- User account --}}
    <div class="elab-sidebar-bottom">

        <div class="elab-user-card">

            <div class="elab-avatar">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="elab-user-details min-w-0">

                <div class="elab-user-name">
                    {{ auth()->user()->name }}
                </div>

                <div class="elab-user-role">
                    {{ str_replace('_', ' ', auth()->user()->role) }}
                </div>

            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="elab-nav-item w-full text-left"
                title="Log out"
            >
                <x-elab.icon name="logout" />

                <span class="elab-nav-text">
                    Log out
                </span>
            </button>

        </form>

    </div>

</aside>
