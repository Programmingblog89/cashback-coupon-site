<?php $pageTitle = 'My Cashback - CashbackHub'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <h2 class="mb-4">My Cashback Transactions</h2>
    
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Pending</h6>
                    <h3><?= formatPrice($stats['pending_cashback']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Confirmed</h6>
                    <h3><?= formatPrice($stats['confirmed_cashback']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Approved</h6>
                    <h3><?= formatPrice($stats['approved_cashback']) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Paid</h6>
                    <h3><?= formatPrice($stats['paid_cashback']) ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Transactions Table -->
    <div class="card">
        <div class="card-header bg-white">
            <h5 class="mb-0">All Transactions</h5>
        </div>
        <div class="card-body">
            <?php if(empty($transactions)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                    <h4>No transactions yet</h4>
                    <p class="text-muted">Start shopping to earn cashback!</p>
                    <a href="<?= BASE_URL ?>/stores" class="btn btn-primary">Browse Stores</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Store</th>
                                <th>Order Amount</th>
                                <th>Cashback %</th>
                                <th>Your Cashback</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($transactions as $txn): ?>
                                <tr>
                                    <td><?= formatDate($txn['created_at']) ?></td>
                                    <td>
                                        <?php if($txn['store_logo']): ?>
                                            <img src="<?= asset($txn['store_logo']) ?>" 
                                                 style="max-width: 30px; max-height: 30px;" 
                                                 class="me-2">
                                        <?php endif; ?>
                                        <?= $txn['store_name'] ?>
                                    </td>
                                    <td><?= formatPrice($txn['order_amount']) ?></td>
                                    <td><?= $txn['cashback_percentage'] ?>%</td>
                                    <td class="fw-bold text-success"><?= formatPrice($txn['user_cashback']) ?></td>
                                    <td><?= getCashbackStatusBadge($txn['status']) ?></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/my-cashback/<?= $txn['id'] ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            Details
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- How Cashback Works -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-question-circle"></i> How Cashback Works</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 text-center">
                    <div class="mb-3"><i class="fas fa-shopping-cart fa-3x text-primary"></i></div>
                    <h6>1. Shop</h6>
                    <p class="small">Shop through our links</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="mb-3"><i class="fas fa-clock fa-3x text-warning"></i></div>
                    <h6>2. Tracking</h6>
                    <p class="small">Status: Pending (48 hours)</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="mb-3"><i class="fas fa-check-circle fa-3x text-info"></i></div>
                    <h6>3. Confirmation</h6>
                    <p class="small">Status: Confirmed (90 days)</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="mb-3"><i class="fas fa-wallet fa-3x text-success"></i></div>
                    <h6>4. Credit</h6>
                    <p class="small">Added to wallet</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>