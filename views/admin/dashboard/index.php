<?php $pageTitle = 'Admin Dashboard'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-4" style="width: 250px; min-height: 100vh;">
            <h4 class="mb-4"><i class="fas fa-wallet"></i> CashbackHub</h4>
            <ul class="nav flex-column">
                <li class="nav-item"><a href="<?= BASE_URL ?>/admin/dashboard" class="nav-link text-white active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="nav-item"><a href="<?= BASE_URL ?>/admin/stores" class="nav-link text-white-50"><i class="fas fa-store"></i> Stores</a></li>
                <li class="nav-item"><a href="<?= BASE_URL ?>/admin/coupons" class="nav-link text-white-50"><i class="fas fa-ticket-alt"></i> Coupons</a></li>
                <li class="nav-item"><a href="<?= BASE_URL ?>/admin/deals" class="nav-link text-white-50"><i class="fas fa-tags"></i> Deals</a></li>
                <li class="nav-item"><a href="<?= BASE_URL ?>/admin/cashback" class="nav-link text-white-50"><i class="fas fa-money-bill-wave"></i> Cashback</a></li>
                <li class="nav-item"><a href="<?= BASE_URL ?>/admin/withdrawals" class="nav-link text-white-50"><i class="fas fa-credit-card"></i> Withdrawals</a></li>
                <li class="nav-item"><a href="<?= BASE_URL ?>/admin/users" class="nav-link text-white-50"><i class="fas fa-users"></i> Users</a></li>
                <li class="nav-item"><a href="<?= BASE_URL ?>/auth/logout" class="nav-link text-white-50"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <div class="flex-grow-1">
            <div class="bg-white shadow-sm p-3 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Dashboard</h5>
                    <span>Welcome, <?= $_SESSION['name'] ?></span>
                </div>
            </div>
            
            <div class="container-fluid">
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-body">
                                <h6 class="text-muted">Total Users</h6>
                                <h2><?= number_format($total_users) ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <h6 class="text-muted">Total Stores</h6>
                                <h2><?= number_format($total_stores) ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="text-muted">Pending Cashback</h6>
                                <h2><?= number_format($pending_cashback) ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body">
                                <h6 class="text-muted">Pending Withdrawals</h6>
                                <h2><?= number_format($pending_withdrawals) ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Recent Transactions</h5>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>User</th>
                                            <th>Amount</th>
                                            <th>Cashback</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($recent_transactions as $txn): ?>
                                            <tr>
                                                <td><?= $txn['order_id'] ?? '#' . $txn['id'] ?></td>
                                                <td><?= $txn['user_id'] ?></td>
                                                <td><?= formatPrice($txn['order_amount']) ?></td>
                                                <td><?= formatPrice($txn['user_cashback']) ?></td>
                                                <td><?= getCashbackStatusBadge($txn['status']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="<?= BASE_URL ?>/admin/stores/create" class="btn btn-primary">Add Store</a>
                                    <a href="<?= BASE_URL ?>/admin/coupons/create" class="btn btn-success">Add Coupon</a>
                                    <a href="<?= BASE_URL ?>/admin/deals/create" class="btn btn-warning">Add Deal</a>
                                    <a href="<?= BASE_URL ?>/admin/cashback" class="btn btn-info">Manage Cashback</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
