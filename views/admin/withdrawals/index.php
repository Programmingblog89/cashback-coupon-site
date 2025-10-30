<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdrawal Requests - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <?php include BASE_PATH . '/views/admin/partials/sidebar.php'; ?>
    
    <div class="container-fluid py-4">
        <h2 class="mb-4">Withdrawal Requests</h2>
        
        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h6>Pending</h6>
                        <h3><?= $pending_count ?? 0 ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h6>Processing</h6>
                        <h3><?= $processing_count ?? 0 ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h6>Completed</h6>
                        <h3><?= formatPrice($completed_amount ?? 0) ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h6>Rejected</h6>
                        <h3><?= $rejected_count ?? 0 ?></h3>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Account Details</th>
                                <th>Request Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($requests)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                                        <p>No withdrawal requests.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($requests as $req): ?>
                                    <tr>
                                        <td><?= $req['id'] ?></td>
                                        <td>
                                            <strong><?= $req['user_name'] ?? 'User #' . $req['user_id'] ?></strong>
                                            <br>
                                            <small class="text-muted"><?= $req['email'] ?? '' ?></small>
                                            <br>
                                            <small class="badge bg-info">Balance: <?= formatPrice($req['wallet_balance']) ?></small>
                                        </td>
                                        <td class="fw-bold text-success"><?= formatPrice($req['amount']) ?></td>
                                        <td>
                                            <?php
                                            $methods = [
                                                'bank_transfer' => '<i class="fas fa-university"></i> Bank',
                                                'upi' => '<i class="fas fa-mobile-alt"></i> UPI',
                                                'paytm' => '<i class="fas fa-wallet"></i> PayTM',
                                                'paypal' => '<i class="fab fa-paypal"></i> PayPal'
                                            ];
                                            echo $methods[$req['withdrawal_method']] ?? $req['withdrawal_method'];
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            $details = json_decode($req['account_details'], true);
                                            if($req['withdrawal_method'] == 'bank_transfer'):
                                            ?>
                                                <small>
                                                    <strong>Name:</strong> <?= $details['account_holder'] ?? 'N/A' ?><br>
                                                    <strong>A/C:</strong> <?= $details['account_number'] ?? 'N/A' ?><br>
                                                    <strong>IFSC:</strong> <?= $details['ifsc_code'] ?? 'N/A' ?>
                                                </small>
                                            <?php elseif($req['withdrawal_method'] == 'upi'): ?>
                                                <small><strong>UPI:</strong> <?= $details['upi_id'] ?? 'N/A' ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= formatDate($req['created_at']) ?></td>
                                        <td><?= getWithdrawalStatusBadge($req['status']) ?></td>
                                        <td>
                                            <?php if($req['status'] == 'pending'): ?>
                                                <button class="btn btn-sm btn-success" 
                                                        onclick="approveWithdrawal(<?= $req['id'] ?>)">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                                <button class="btn btn-sm btn-danger" 
                                                        onclick="rejectWithdrawal(<?= $req['id'] ?>)">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="approveForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Approve Withdrawal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Transaction ID *</label>
                            <input type="text" name="transaction_id" class="form-control" 
                                   placeholder="Enter bank transaction ID" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Admin Notes</label>
                            <textarea name="admin_notes" class="form-control" rows="3" 
                                      placeholder="Payment completed via..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve & Process</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="rejectForm">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Reject Withdrawal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Reason for Rejection *</label>
                            <textarea name="admin_notes" class="form-control" rows="3" 
                                      placeholder="Explain why this withdrawal is being rejected..." required></textarea>
                        </div>
                        <div class="alert alert-warning">
                            <strong>Note:</strong> The withdrawal amount will be credited back to user's wallet.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function approveWithdrawal(id) {
        document.getElementById('approveForm').action = 
            '<?= BASE_URL ?>/admin/withdrawals/' + id + '/approve';
        const modal = new bootstrap.Modal(document.getElementById('approveModal'));
        modal.show();
    }
    
    function rejectWithdrawal(id) {
        document.getElementById('rejectForm').action = 
            '<?= BASE_URL ?>/admin/withdrawals/' + id + '/reject';
        const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
        modal.show();
    }
    </script>
</body>
</html>