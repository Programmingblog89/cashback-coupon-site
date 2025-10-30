<?php $pageTitle = 'My Withdrawals - CashbackHub'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Withdrawal Requests</h2>
        <a href="<?= BASE_URL ?>/withdrawal/request" class="btn btn-primary">
            <i class="fas fa-plus"></i> Request Withdrawal
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <?php if(empty($requests)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-credit-card fa-4x text-muted mb-3"></i>
                    <h4>No withdrawal requests yet</h4>
                    <p class="text-muted">Request a withdrawal when your balance reaches ₹500</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Request Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Processed Date</th>
                                <th>Transaction ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($requests as $req): ?>
                                <tr>
                                    <td><?= formatDate($req['created_at']) ?></td>
                                    <td class="fw-bold"><?= formatPrice($req['amount']) ?></td>
                                    <td>
                                        <?php
                                        $methods = [
                                            'bank_transfer' => 'Bank Transfer',
                                            'upi' => 'UPI',
                                            'paytm' => 'PayTM',
                                            'paypal' => 'PayPal'
                                        ];
                                        echo $methods[$req['withdrawal_method']] ?? $req['withdrawal_method'];
                                        ?>
                                    </td>
                                    <td><?= getWithdrawalStatusBadge($req['status']) ?></td>
                                    <td><?= $req['processed_date'] ? formatDate($req['processed_date']) : '-' ?></td>
                                    <td><?= $req['transaction_id'] ?? '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>