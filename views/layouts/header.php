<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'CashbackHub - Save Money on Every Purchase' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="<?= BASE_URL ?>">
                <i class="fas fa-wallet"></i> CashbackHub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/stores">Stores</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/coupons">Coupons</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/deals">Deals</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/how-it-works">How It Works</a></li>
                    <?php if(isAuth()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?= $_SESSION['name'] ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/dashboard">Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/my-cashback">My Cashback</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/referral">Refer & Earn</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/login">Login</a></li>
                        <li class="nav-item"><a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/register">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <?php if($message = getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            <?= $message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if($message = getFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            <?= $message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
