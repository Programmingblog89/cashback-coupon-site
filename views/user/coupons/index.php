<?php $pageTitle = 'Coupons & Promo Codes - CashbackHub'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1>Exclusive Coupons & Promo Codes</h1>
        <p class="lead">Save more with verified coupon codes</p>
    </div>
    
    <div class="row g-4">
        <?php if(empty($coupons)): ?>
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <h4>No coupons available at the moment</h4>
                    <p>Check back soon for exclusive deals!</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach($coupons as $coupon): ?>
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex align-items-center">
                                    <?php if($coupon['store_logo']): ?>
                                        <img src="<?= asset($coupon['store_logo']) ?>" 
                                             alt="<?= $coupon['store_name'] ?>" 
                                             style="max-width: 50px; max-height: 50px;" 
                                             class="me-3">
                                    <?php endif; ?>
                                    <div>
                                        <h5 class="mb-0"><?= $coupon['title'] ?></h5>
                                        <small class="text-muted"><?= $coupon['store_name'] ?></small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <?php if($coupon['featured']): ?>
                                        <span class="badge bg-warning">Featured</span>
                                    <?php endif; ?>
                                    <?php if($coupon['verified']): ?>
                                        <span class="badge bg-success">Verified</span>
                                    <?php endif; ?>
                                    <?php if($coupon['exclusive']): ?>
                                        <span class="badge bg-danger">Exclusive</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <p class="text-muted"><?= $coupon['description'] ?></p>
                            
                            <div class="mb-3">
                                <?php if($coupon['discount_value']): ?>
                                    <h4 class="text-success mb-0"><?= $coupon['discount_value'] ?> OFF</h4>
                                <?php endif; ?>
                                <?php if($coupon['minimum_order']): ?>
                                    <small class="text-muted">Min. Order: <?= formatPrice($coupon['minimum_order']) ?></small>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if($coupon['expiry_date']): ?>
                                        <small class="text-danger">
                                            <i class="far fa-clock"></i> Expires: <?= formatDate($coupon['expiry_date']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                                <button class="btn btn-primary" 
                                        onclick="showCouponCode('<?= $coupon['slug'] ?>', '<?= $coupon['coupon_code'] ?>', this)">
                                    <i class="fas fa-tag"></i> Get Code
                                </button>
                            </div>
                            
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-check-circle text-success"></i> 
                                    Used <?= $coupon['used_count'] ?> times | 
                                    <?= $coupon['success_count'] ?> successful
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Coupon Code Modal -->
<div class="modal fade" id="couponModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Your Coupon Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p>Click to copy the coupon code:</p>
                <div class="coupon-code" id="couponCodeDisplay" onclick="copyCouponCode()">
                    LOADING...
                </div>
                <p class="mt-3 small text-muted">Code copied! You'll be redirected to the store.</p>
            </div>
        </div>
    </div>
</div>

<script>
function showCouponCode(slug, code, button) {
    const modal = new bootstrap.Modal(document.getElementById('couponModal'));
    modal.show();
    
    fetch('<?= BASE_URL ?>/coupon/' + slug + '/get-code')
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                document.getElementById('couponCodeDisplay').textContent = data.code;
                button.innerHTML = '<i class="fas fa-check"></i> Code Revealed';
                button.classList.remove('btn-primary');
                button.classList.add('btn-success');
                
                setTimeout(() => {
                    window.open(data.url, '_blank');
                }, 2000);
            }
        });
}

function copyCouponCode() {
    const code = document.getElementById('couponCodeDisplay').textContent;
    navigator.clipboard.writeText(code);
    alert('Coupon code copied to clipboard!');
}
</script>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>