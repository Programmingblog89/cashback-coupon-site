<?php $pageTitle = 'Request Withdrawal - CashbackHub'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Request Withdrawal</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Available Balance:</strong> <?= formatPrice($user['wallet_balance']) ?>
                        <br>
                        <strong>Minimum Withdrawal:</strong> <?= formatPrice($min_withdrawal) ?>
                    </div>
                    
                    <?php if($user['wallet_balance'] < $min_withdrawal): ?>
                        <div class="alert alert-warning">
                            You need at least <?= formatPrice($min_withdrawal) ?> to request a withdrawal.
                            Keep shopping to earn more cashback!
                        </div>
                        <a href="<?= BASE_URL ?>/stores" class="btn btn-primary">Browse Stores</a>
                    <?php else: ?>
                        <form method="POST" action="<?= BASE_URL ?>/withdrawal/request">
                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                            
                            <div class="mb-3">
                                <label class="form-label">Withdrawal Amount *</label>
                                <input type="number" name="amount" class="form-control" 
                                       min="<?= $min_withdrawal ?>" 
                                       max="<?= $user['wallet_balance'] ?>" 
                                       step="0.01" required>
                                <small class="text-muted">
                                    Min: <?= formatPrice($min_withdrawal) ?> | 
                                    Max: <?= formatPrice($user['wallet_balance']) ?>
                                </small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Withdrawal Method *</label>
                                <select name="withdrawal_method" class="form-select" id="withdrawalMethod" required>
                                    <option value="">Select Method</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="upi">UPI</option>
                                    <option value="paytm">PayTM Wallet</option>
                                    <option value="paypal">PayPal</option>
                                </select>
                            </div>
                            
                            <!-- Bank Transfer Fields -->
                            <div id="bankFields" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label">Account Holder Name</label>
                                    <input type="text" name="account_holder" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Account Number</label>
                                    <input type="text" name="account_number" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">IFSC Code</label>
                                    <input type="text" name="ifsc_code" class="form-control">
                                </div>
                            </div>
                            
                            <!-- UPI Fields -->
                            <div id="upiFields" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label">UPI ID</label>
                                    <input type="text" name="upi_id" class="form-control" placeholder="username@bank">
                                </div>
                            </div>
                            
                            <div class="alert alert-warning">
                                <strong>Note:</strong> Withdrawal requests are processed within 5-7 business days.
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                Submit Withdrawal Request
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('withdrawalMethod').addEventListener('change', function() {
    const method = this.value;
    document.getElementById('bankFields').style.display = 'none';
    document.getElementById('upiFields').style.display = 'none';
    
    if(method === 'bank_transfer') {
        document.getElementById('bankFields').style.display = 'block';
    } else if(method === 'upi') {
        document.getElementById('upiFields').style.display = 'block';
    }
});
</script>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>