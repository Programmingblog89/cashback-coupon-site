<?php $pageTitle = $store['name'] . ' - CashbackHub'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <!-- Store Header -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <?php if($store['logo']): ?>
                        <img src="<?= asset($store['logo']) ?>" alt="<?= $store['name'] ?>" class="img-fluid" style="max-height: 100px;">
                    <?php else: ?>
                        <i class="fas fa-store fa-4x text-muted"></i>
                    <?php endif; ?>
                </div>
                <div class="col-md-7">
                    <h2><?= $store['name'] ?></h2>
                    <p class="text-muted mb-2"><?= $store['description'] ?></p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-success">Up to <?= $store['cashback_percentage'] ?>% Cashback</span>
                        <?php if($store['featured']): ?>
                            <span class="badge bg-warning">Featured</span>
                        <?php endif; ?>
                        <?php if($store['trending']): ?>
                            <span class="badge bg-danger">Trending</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-3 text-end">
                    <a href="<?= BASE_URL ?>/store/<?= $store['slug'] ?>/activate" 
                       class="btn btn-primary btn-lg" 
                       onclick="activateStore(event, '<?= $store['slug'] ?>')">
                        <i class="fas fa-shopping-cart"></i> Shop Now
                    </a>
                    <?php if(isAuth()): ?>
                        <button class="btn btn-outline-danger btn-sm mt-2" onclick="toggleFavorite(<?= $store['id'] ?>)">
                            <i class="far fa-heart"></i> Add to Favorites
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cashback Terms -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="fas fa-info-circle"></i> Cashback Terms & Conditions</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <p><strong>Cashback Rate:</strong> Up to <?= $store['cashback_percentage'] ?>%</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Tracking Time:</strong> <?= $store['tracking_time'] ?> hours</p>
                </div>
                <div class="col-md-4">
                    <p><strong>Confirmation Time:</strong> <?= $store['confirmation_time'] ?> days</p>
                </div>
            </div>
            <?php if($store['cashback_terms']): ?>
                <div class="alert alert-warning mt-3">
                    <strong>Important:</strong> <?= $store['cashback_terms'] ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Coupons Section -->
    <?php if(!empty($coupons)): ?>
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-ticket-alt"></i> Available Coupons (<?= count($coupons) ?>)</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <?php foreach($coupons as $coupon): ?>
                    <div class="col-md-6">
                        <div class="card border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6><?= $coupon['title'] ?></h6>
                                        <p class="small text-muted mb-2"><?= truncate($coupon['description'], 100) ?></p>
                                        <?php if($coupon['discount_value']): ?>
                                            <span class="badge bg-success"><?= $coupon['discount_value'] ?> OFF</span>
                                        <?php endif; ?>
                                        <?php if($coupon['verified']): ?>
                                            <span class="badge bg-info">Verified</span>
                                        <?php endif; ?>
                                    </div>
                                    <button class="btn btn-primary btn-sm" 
                                            onclick="getCouponCode('<?= $coupon['slug'] ?>', this)">
                                        Get Code
                                    </button>
                                </div>
                                <?php if($coupon['expiry_date']): ?>
                                    <p class="small text-danger mb-0 mt-2">
                                        <i class="far fa-clock"></i> Expires: <?= formatDate($coupon['expiry_date']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-3">
                <a href="<?= BASE_URL ?>/coupons" class="btn btn-outline-primary">View All Coupons</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Deals Section -->
    <?php if(!empty($deals)): ?>
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-tags"></i> Hot Deals (<?= count($deals) ?>)</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <?php foreach($deals as $deal): ?>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <?php if($deal['image']): ?>
                                <img src="<?= asset($deal['image']) ?>" class="card-img-top" alt="<?= $deal['title'] ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <?php if($deal['hot_deal']): ?>
                                    <span class="badge bg-danger">Hot Deal</span>
                                <?php endif; ?>
                                <h6 class="mt-2"><?= truncate($deal['title'], 60) ?></h6>
                                <?php if($deal['discount_value']): ?>
                                    <p class="text-success fw-bold"><?= $deal['discount_value'] ?> OFF</p>
                                <?php endif; ?>
                                <a href="<?= BASE_URL ?>/deal/<?= $deal['slug'] ?>" class="btn btn-sm btn-outline-primary">
                                    View Deal
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function activateStore(event, slug) {
    event.preventDefault();
    fetch('<?= BASE_URL ?>/store/' + slug + '/activate')
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                window.open(data.url, '_blank');
                alert('Cashback tracking activated! Your purchase will earn up to ' + data.cashback + '% cashback.');
            }
        });
}

function getCouponCode(slug, button) {
    fetch('<?= BASE_URL ?>/coupon/' + slug + '/get-code')
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                button.innerHTML = data.code;
                button.classList.remove('btn-primary');
                button.classList.add('btn-success');
                window.open(data.url, '_blank');
            }
        });
}

function toggleFavorite(storeId) {
    fetch('<?= BASE_URL ?>/favorite/toggle', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({store_id: storeId})
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert('Added to favorites!');
        }
    });
}
</script>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>