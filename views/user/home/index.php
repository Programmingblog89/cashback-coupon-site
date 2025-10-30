<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<!-- Hero Section -->
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Earn Cashback on Every Purchase</h1>
                <p class="lead">Shop from 1000+ stores and get up to 50% cashback on your orders</p>
                <div class="mt-4">
                    <?php if(!isAuth()): ?>
                        <a href="<?= BASE_URL ?>/register" class="btn btn-light btn-lg me-2">Sign Up Free</a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/how-it-works" class="btn btn-outline-light btn-lg">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="<?= asset('images/hero-image.png') ?>" alt="Cashback" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- Featured Stores -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Featured Stores</h2>
        <div class="row g-4">
            <?php foreach($featured_stores as $store): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <img src="<?= $store['logo'] ? asset($store['logo']) : asset('images/placeholder.png') ?>" 
                                 alt="<?= $store['name'] ?>" class="img-fluid mb-3" style="max-height: 80px;">
                            <h5 class="card-title"><?= $store['name'] ?></h5>
                            <p class="text-primary fw-bold">Up to <?= $store['cashback_percentage'] ?>% Cashback</p>
                            <a href="<?= BASE_URL ?>/store/<?= $store['slug'] ?>" class="btn btn-primary btn-sm">Shop Now</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Hot Deals -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Hot Deals Today</h2>
        <div class="row g-4">
            <?php foreach($hot_deals as $deal): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <?php if($deal['image']): ?>
                            <img src="<?= asset($deal['image']) ?>" class="card-img-top" alt="<?= $deal['title'] ?>">
                        <?php endif; ?>
                        <div class="card-body">
                            <span class="badge bg-danger">Hot Deal</span>
                            <h5 class="card-title mt-2"><?= truncate($deal['title'], 60) ?></h5>
                            <p class="text-muted small"><?= $deal['store_name'] ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <?php if($deal['discount_value']): ?>
                                    <span class="text-success fw-bold"><?= $deal['discount_value'] ?> OFF</span>
                                <?php endif; ?>
                                <a href="<?= BASE_URL ?>/deal/<?= $deal['slug'] ?>" class="btn btn-sm btn-outline-primary">View Deal</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">Shop by Category</h2>
        <div class="row g-3">
            <?php foreach($categories as $category): ?>
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="<?= BASE_URL ?>/stores/category/<?= $category['slug'] ?>" class="text-decoration-none">
                        <div class="card text-center p-3 h-100">
                            <i class="fas fa-tag fa-2x text-primary mb-2"></i>
                            <h6 class="mb-0"><?= $category['name'] ?></h6>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5">How It Works</h2>
        <div class="row text-center">
            <div class="col-md-3">
                <div class="mb-3"><i class="fas fa-user-plus fa-3x text-primary"></i></div>
                <h5>Sign Up</h5>
                <p>Create your free account in seconds</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3"><i class="fas fa-search fa-3x text-primary"></i></div>
                <h5>Find Deals</h5>
                <p>Browse stores and find best deals</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3"><i class="fas fa-shopping-cart fa-3x text-primary"></i></div>
                <h5>Shop</h5>
                <p>Shop through our links to earn cashback</p>
            </div>
            <div class="col-md-3">
                <div class="mb-3"><i class="fas fa-wallet fa-3x text-primary"></i></div>
                <h5>Get Cashback</h5>
                <p>Receive cashback in your wallet</p>
            </div>
        </div>
    </div>
</section>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>
