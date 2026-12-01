<div class="bg-dark text-white vh-100 p-3 shadow" style="width:260px;">

    <h4 class="text-center mb-4">
        🧹 Cleaning Service
    </h4>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                🏠 Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.services.index') }}" class="nav-link text-white">
                🧹 Services
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.bookings.index') }}" class="nav-link text-white">
                📅 Booking
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.customers.index') }}" class="nav-link text-white">
                👥 Customer
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.staffs.index') }}" class="nav-link text-white">
                👨‍🔧 Staff
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.payments.index') }}" class="nav-link text-white">
                💳 Payment
            </a>
        </li>

        <hr class="border-secondary">

        <li class="nav-item mb-2">
            <a href="{{ route('admin.reports.booking') }}" class="nav-link text-white">
                📊 Laporan Booking
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.reports.payment') }}" class="nav-link text-white">
                💰 Laporan Pembayaran
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.reports.customer') }}" class="nav-link text-white">
                👥 Laporan Customer
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('admin.reports.staff') }}" class="nav-link text-white">
                👨‍🔧 Laporan Staff
            </a>
        </li>

        <hr class="border-secondary">

        <li class="nav-item mt-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger w-100">
                    🚪 Logout
                </button>
            </form>
        </li>

    </ul>

</div>