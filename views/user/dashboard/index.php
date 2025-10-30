<?php $pageTitle = 'My Dashboard'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-body text-center">
                    <img src="<?= asset('images/user-avatar.png') ?>" class="rounded-circle mb-3" width="80" alt="User">
                    <h5><?= $_SESSION['name'] ?></h5>
                    <p class="text-muted small"><?= $_SESSION['email'] ?></p>
                </div>
            </div>
            
            <div class="list-group">
                <a href="<?= BASE_URL ?>/dashboard" class="list-group-item list-group-item-action active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/my-cashback" class="list-group-item list-group-item-action">
                    <i class="fas fa-wallet"></i> My Cashback
                </a>
                <a href="<?= BASE_URL ?>/withdrawals" class="list-group-item list-group-item-action">
                    <i class="fas fa-credit-card"></i> Withdrawals
                </a>
                <a href="<?= BASE_URL ?>/referral" class="list-group-item list-group-item-action">
                    <i class="fas fa-users"></i> Refer & Earn
                </a>
                <a href="<?= BASE_URL ?>/favorites" class="list-group-item list-group-item-action">
                    <i class="fas fa-heart"></i> Favorites
                </a>
                <a href="<?= BASE_URL ?>/profile" class="list-group-item list-group-item-action">
                    <i class="fas fa-user"></i> Profile Settings
                </a>
            </div>
        </div>
        
        <div class="col-md-9">
            <div class="wallet-balance mb-4">
                <h3 class="mb-3">Wallet Balance</h3>
                <h1 class="display-4"><?= formatPrice($user_stats['wallet_balance']) ?></h1>
                <a href="<?= BASE_URL ?>/withdrawal/request" class="btn btn-light mt-3">Withdraw Money</a>
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card stats-card">
                        <div class="card-body">
                            <h6 class="text-muted">Total Earned</h6>
                            <h4><?= formatPrice($user_stats['total_cashback_earned']) ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stats-card">
                        <div class="card-body">
                            <h6 class="text-muted">Pending Cashback</h6>
                            <h4><?= formatPrice($cashback_stats['pending_cashback']) ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stats-card">
                        <div class="card-body">
                            <h6 class="text-muted">Total Transactions</h6>
                            <h4><?= $cashback_stats['total_transactions'] ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Recent Transactions</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Store</th>
                                <th>Amount</th>
                                <th>Cashback</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_transactions as $txn): ?>
                                <tr>
                                    <td><?= formatDate($txn['created_at']) ?></td>
                                    <td><?= $txn['store_name'] ?></td>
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
    </div>
</div>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>
