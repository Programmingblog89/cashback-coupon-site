<?php $pageTitle = 'Browse Stores - CashbackHub'; ?>
<?php include BASE_PATH . '/views/layouts/header.php'; ?>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Categories</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="<?= BASE_URL ?>/stores" class="list-group-item list-group-item-action <?= !isset($current_category) ? 'active' : '' ?>">
                        All Stores
                    </a>
                    <?php foreach($categories as $cat): ?>
                        <a href="<?= BASE_URL ?>/stores/category/<?= $cat['slug'] ?>" 
                           class="list-group-item list-group-item-action <?= isset($current_category) && $current_category['id'] == $cat['id'] ? 'active' : '' ?>">
                            <?= $cat['name'] ?>
                            <span class="badge bg-secondary float-end"><?= $cat['store_count'] ?? 0 ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Store Grid -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><?= isset($current_category) ? $current_category['name'] : 'All Stores' ?></h2>
                <div class="d-flex gap-2">
                    <input type="text" class="form-control" id="search-input" placeholder="Search stores...">
                </div>
            </div>
            
            <div class="row g-4">
                <?php if(empty($stores)): ?>
                    <div class="col-12">
                        <div class="alert alert-info">No stores found in this category.</div>
                    </div>
                <?php else: ?>
                    <?php foreach($stores as $store): ?>
                        <div class="col-md-4 searchable-item">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <?php if($store['logo']): ?>
                                        <img src="<?= asset($store['logo']) ?>" alt="<?= $store['name'] ?>" 
                                             class="img-fluid mb-3 store-logo" style="max-height: 80px;">
                                    <?php else: ?>
                                        <div class="bg-light p-4 mb-3 rounded">
                                            <i class="fas fa-store fa-3x text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <h5 class="card-title"><?= $store['name'] ?></h5>
                                    <p class="text-muted small"><?= $store['category_name'] ?></p>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-success">Up to <?= $store['cashback_percentage'] ?>% Cashback</span>
                                        <?php if($store['featured']): ?>
                                            <span class="badge bg-warning">Featured</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <p class="small text-muted"><?= truncate($store['description'], 80) ?></p>
                                    
                                    <a href="<?= BASE_URL ?>/store/<?= $store['slug'] ?>" class="btn btn-primary btn-sm w-100">
                                        View Store
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/views/layouts/footer.php'; ?>