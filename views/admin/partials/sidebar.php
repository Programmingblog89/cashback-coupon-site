<div class="d-flex" style="min-height: 100vh;">
    <!-- Sidebar -->
    <div class="bg-dark text-white" style="width: 250px;">
        <div class="p-4">
            <h4><i class="fas fa-wallet"></i> CashbackHub</h4>
            <p class="small mb-0">Admin Panel</p>
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-link text-white">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/stores" class="nav-link text-white">
                    <i class="fas fa-store"></i> Stores
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/coupons" class="nav-link text-white">
                    <i class="fas fa-ticket-alt"></i> Coupons
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/deals" class="nav-link text-white">
                    <i class="fas fa-tags"></i> Deals
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/categories" class="nav-link text-white">
                    <i class="fas fa-list"></i> Categories
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/cashback" class="nav-link text-white">
                    <i class="fas fa-money-bill-wave"></i> Cashback
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/withdrawals" class="nav-link text-white">
                    <i class="fas fa-credit-card"></i> Withdrawals
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/users" class="nav-link text-white">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/reports" class="nav-link text-white">
                    <i class="fas fa-chart-bar"></i> Reports
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= BASE_URL ?>/admin/settings" class="nav-link text-white">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
            <li class="nav-item mt-3">
                <a href="<?= BASE_URL ?>/auth/logout" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content Area -->
    <div class="flex-grow-1 bg-light">