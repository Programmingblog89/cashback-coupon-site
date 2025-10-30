<?php
// routes/web.php

use Core\Router;

$router = new Router();

// Public routes
$router->get('/', 'HomeController@index');
$router->get('/about', 'PageController@about');
$router->get('/contact', 'PageController@contact');
$router->post('/contact', 'PageController@contactSubmit');
$router->get('/how-it-works', 'PageController@howItWorks');
$router->get('/faq', 'PageController@faq');

// Authentication routes
$router->get('/login', 'User\AuthController@showLogin');
$router->post('/login', 'User\AuthController@login');
$router->get('/register', 'User\AuthController@showRegister');
$router->post('/register', 'User\AuthController@register');
$router->get('/logout', 'User\AuthController@logout');
$router->get('/forgot-password', 'User\AuthController@showForgotPassword');
$router->post('/forgot-password', 'User\AuthController@forgotPassword');

// Stores routes
$router->get('/stores', 'StoreController@index');
$router->get('/stores/category/{slug}', 'StoreController@byCategory');
$router->get('/store/{slug}', 'StoreController@show');
$router->get('/store/{slug}/activate', 'StoreController@activate');

// Coupons routes
$router->get('/coupons', 'CouponController@index');
$router->get('/coupon/{slug}', 'CouponController@show');
$router->post('/coupon/{id}/use', 'CouponController@use');
$router->get('/coupon/{slug}/get-code', 'CouponController@getCode');

// Deals routes
$router->get('/deals', 'DealController@index');
$router->get('/deal/{slug}', 'DealController@show');
$router->get('/deal/{slug}/activate', 'DealController@activate');

// Search routes
$router->get('/search', 'SearchController@index');

// User dashboard routes
$router->get('/dashboard', 'User\DashboardController@index');
$router->get('/profile', 'User\ProfileController@index');
$router->post('/profile/update', 'User\ProfileController@update');
$router->post('/profile/password', 'User\ProfileController@changePassword');
$router->post('/profile/avatar', 'User\ProfileController@updateAvatar');

// User cashback routes
$router->get('/my-cashback', 'User\CashbackController@index');
$router->get('/my-cashback/{id}', 'User\CashbackController@show');

// Withdrawal routes
$router->get('/withdrawals', 'User\WithdrawalController@index');
$router->get('/withdrawal/request', 'User\WithdrawalController@create');
$router->post('/withdrawal/request', 'User\WithdrawalController@store');

// Referral routes
$router->get('/referral', 'User\ReferralController@index');
$router->get('/referral/invite', 'User\ReferralController@invite');

// Favorites routes
$router->post('/favorite/toggle', 'User\FavoriteController@toggle');
$router->get('/favorites', 'User\FavoriteController@index');

// Admin authentication
$router->get('/auth/login', 'Admin\AuthController@showLogin');
$router->post('/auth/login', 'Admin\AuthController@login');
$router->get('/auth/logout', 'Admin\AuthController@logout');

// Admin dashboard routes
$router->get('/admin/dashboard', 'Admin\DashboardController@index');

// Admin stores management
$router->get('/admin/stores', 'Admin\StoreController@index');
$router->get('/admin/stores/create', 'Admin\StoreController@create');
$router->post('/admin/stores/store', 'Admin\StoreController@store');
$router->get('/admin/stores/{id}/edit', 'Admin\StoreController@edit');
$router->post('/admin/stores/{id}/update', 'Admin\StoreController@update');
$router->post('/admin/stores/{id}/delete', 'Admin\StoreController@delete');

// Admin coupons management
$router->get('/admin/coupons', 'Admin\CouponController@index');
$router->get('/admin/coupons/create', 'Admin\CouponController@create');
$router->post('/admin/coupons/store', 'Admin\CouponController@store');
$router->get('/admin/coupons/{id}/edit', 'Admin\CouponController@edit');
$router->post('/admin/coupons/{id}/update', 'Admin\CouponController@update');
$router->post('/admin/coupons/{id}/delete', 'Admin\CouponController@delete');

// Admin deals management
$router->get('/admin/deals', 'Admin\DealController@index');
$router->get('/admin/deals/create', 'Admin\DealController@create');
$router->post('/admin/deals/store', 'Admin\DealController@store');
$router->get('/admin/deals/{id}/edit', 'Admin\DealController@edit');
$router->post('/admin/deals/{id}/update', 'Admin\DealController@update');
$router->post('/admin/deals/{id}/delete', 'Admin\DealController@delete');

// Admin categories management
$router->get('/admin/categories', 'Admin\CategoryController@index');
$router->post('/admin/categories/store', 'Admin\CategoryController@store');
$router->post('/admin/categories/{id}/update', 'Admin\CategoryController@update');
$router->post('/admin/categories/{id}/delete', 'Admin\CategoryController@delete');

// Admin cashback management
$router->get('/admin/cashback', 'Admin\CashbackController@index');
$router->get('/admin/cashback/{id}', 'Admin\CashbackController@show');
$router->post('/admin/cashback/{id}/update-status', 'Admin\CashbackController@updateStatus');

// Admin withdrawal management
$router->get('/admin/withdrawals', 'Admin\WithdrawalController@index');
$router->post('/admin/withdrawals/{id}/approve', 'Admin\WithdrawalController@approve');
$router->post('/admin/withdrawals/{id}/reject', 'Admin\WithdrawalController@reject');

// Admin users management
$router->get('/admin/users', 'Admin\UserController@index');
$router->get('/admin/users/{id}', 'Admin\UserController@show');
$router->post('/admin/users/{id}/update-status', 'Admin\UserController@updateStatus');

// Admin reports
$router->get('/admin/reports', 'Admin\ReportController@index');
$router->get('/admin/reports/sales', 'Admin\ReportController@sales');
$router->get('/admin/reports/clicks', 'Admin\ReportController@clicks');

// Admin settings
$router->get('/admin/settings', 'Admin\SettingsController@index');
$router->post('/admin/settings/update', 'Admin\SettingsController@update');

return $router;
