<?php
namespace Controllers;

use Models\Store;
use Models\Category;
use Models\Coupon;
use Models\Deal;

class HomeController extends Controller {
    private $storeModel;
    private $categoryModel;
    private $couponModel;
    private $dealModel;
    
    public function __construct() {
        $this->storeModel = new Store();
        $this->categoryModel = new Category();
        $this->couponModel = new Coupon();
        $this->dealModel = new Deal();
    }
    
    public function index() {
        $data = [
            'featured_stores' => $this->storeModel->getFeatured(12),
            'trending_stores' => $this->storeModel->getTrending(8),
            'categories' => $this->categoryModel->getActive(),
            'featured_coupons' => $this->couponModel->getFeatured(8),
            'hot_deals' => $this->dealModel->getHotDeals(8),
        ];
        
        $this->view('user.home.index', $data);
    }
}
