<?php
$page_title = "About Us";
require_once __DIR__ . '/includes/header.php';
?>

<!-- About Hero Section -->
<div class="bg-dark text-white rounded-4 p-4 p-md-5 mb-5 shadow-lg position-relative overflow-hidden" style="background: linear-gradient(135deg, #7f1d1d 0%, #111827 100%);">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <span class="badge bg-danger text-uppercase letter-spacing-1 fw-bold px-3 py-2 mb-3"><i class="fas fa-utensils me-1"></i> Our Culinary Story</span>
            <h1 class="display-5 font-serif fw-bold mb-3">Welcome to <span class="text-danger">Heaven Food Hub</span></h1>
            <p class="lead text-gray-300 mb-4 fs-6">Crafting authentic recipes with passion, fresh organic ingredients, and zero compromises on taste & hygiene. From North Indian curries to Handcrafted Pizzas, we bring happiness directly to your dining table.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="menu.php" class="btn btn-danger rounded px-4 py-2 fw-bold text-uppercase fs-7 shadow-sm"><i class="fas fa-book-open me-2"></i> Explore Our Menu</a>
                <a href="contact.php" class="btn btn-outline-light rounded px-4 py-2 fw-bold text-uppercase fs-7"><i class="fas fa-envelope me-2"></i> Get in Touch</a>
            </div>
        </div>
        <div class="col-lg-5 text-center d-none d-lg-block">
            <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600" alt="Restaurant Ambiance" class="img-fluid rounded-4 shadow-lg border border-danger border-2 bg-light p-1" style="max-height: 250px; object-fit: contain;">
        </div>
    </div>
</div>

<!-- Company Introduction & Story -->
<div class="row g-4 align-items-center mb-5">
    <div class="col-lg-6">
        <div class="pe-lg-4">
            <span class="text-danger fw-bold text-uppercase fs-7">Who We Are</span>
            <h2 class="font-serif fw-bold display-6 mb-3">Serving Excellence & Authentic Flavors Since Day One</h2>
            <p class="text-muted fs-6 mb-3">Heaven Food Hub was born out of a simple vision: to create a multi-cuisine sanctuary where every dish is prepared with authentic spices, fresh local produce, and absolute culinary perfection.</p>
            <p class="text-muted fs-6 mb-4">Whether you are craving rich North Indian Paneer Butter Masala, a crispy South Indian Masala Dosa, handcrafted Farmhouse Pizza, Street Food Pav Bhaji, or a thick Chocolate Shake, our master chefs pour dedication into every single order.</p>
            <div class="row g-3">
                <div class="col-6">
                    <div class="p-3 bg-white rounded-3 shadow-sm border border-danger-subtle text-center">
                        <i class="fas fa-certificate text-danger fs-2 mb-2"></i>
                        <h6 class="fw-bold mb-1 fs-7">100% Quality Certified</h6>
                        <p class="text-muted fs-8 mb-0">Hygienic open kitchen & strict standards</p>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 bg-white rounded-3 shadow-sm border border-danger-subtle text-center">
                        <i class="fas fa-stopwatch text-danger fs-2 mb-2"></i>
                        <h6 class="fw-bold mb-1 fs-7">30-Min Fast Delivery</h6>
                        <p class="text-muted fs-8 mb-0">Piping hot food delivered straight to your door</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="row g-3">
            <div class="col-6">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=500" class="img-fluid rounded-4 shadow-sm mb-3 bg-light p-1" style="height: 200px; width: 100%; object-fit: contain;" alt="Dining Experience">
                <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d?w=500" class="img-fluid rounded-4 shadow-sm bg-light p-1" style="height: 160px; width: 100%; object-fit: contain;" alt="Chef Preparation">
            </div>
            <div class="col-6 pt-4">
                <img src="https://images.unsplash.com/photo-1668236543090-82eba5ee5976?w=500" class="img-fluid rounded-4 shadow-sm mb-3 bg-light p-1" style="height: 160px; width: 100%; object-fit: contain;" alt="Masala Dosa">
                <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=500" class="img-fluid rounded-4 shadow-sm bg-light p-1" style="height: 200px; width: 100%; object-fit: contain;" alt="Pizza Supreme">
            </div>
        </div>
    </div>
</div>

<!-- Mission & Vision Cards -->
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm p-4 rounded-4 bg-white border-start border-4 border-danger">
            <div class="d-flex align-items-center mb-3">
                <div class="p-3 bg-danger text-white rounded-circle me-3"><i class="fas fa-bullseye fs-3"></i></div>
                <div>
                    <h4 class="font-serif fw-bold mb-0">Our Mission</h4>
                    <span class="text-muted fs-7">Taste, Quality & Fast Service</span>
                </div>
            </div>
            <p class="text-muted fs-6 mb-0">To consistently deliver fresh, flavorful, high-quality, and authentic meals prepared under strict hygienic conditions with 100% natural, farm-fresh ingredients. We aim to make every meal an unforgettable experience for our customers, whether dining in or ordering online.</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100 border-0 shadow-sm p-4 rounded-4 bg-white border-start border-4 border-warning">
            <div class="d-flex align-items-center mb-3">
                <div class="p-3 bg-warning text-dark rounded-circle me-3"><i class="fas fa-eye fs-3"></i></div>
                <div>
                    <h4 class="font-serif fw-bold mb-0">Our Vision</h4>
                    <span class="text-muted fs-7">Innovation & Leadership</span>
                </div>
            </div>
            <p class="text-muted fs-6 mb-0">To become India's premier gourmet food delivery and restaurant hub, recognized globally for culinary innovation, eco-friendly packaging, seamless customer ordering tech, and an unwavering commitment to hospitality and taste excellence.</p>
        </div>
    </div>
</div>

<!-- Why Choose Us Grid -->
<div class="mb-5 bg-white rounded-4 p-4 p-md-5 border shadow-sm">
    <div class="text-center max-w-xl mx-auto mb-5">
        <span class="text-danger fw-bold text-uppercase fs-7">Key Advantages</span>
        <h2 class="font-serif fw-bold">Why Food Lovers Choose Heaven Food Hub</h2>
        <p class="text-muted fs-7">We go the extra mile to guarantee delight in every single bite</p>
    </div>
    <div class="row g-4">
        <div class="col-md-3 col-6">
            <div class="text-center p-2">
                <div class="p-3 bg-danger-subtle text-danger rounded-circle d-inline-flex mb-3"><i class="fas fa-leaf fs-2"></i></div>
                <h6 class="fw-bold mb-2 fs-7">100% Organic Produce</h6>
                <p class="text-muted fs-8 mb-0">Directly sourced vegetables and premium pure ghee & oils.</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="text-center p-2">
                <div class="p-3 bg-warning-subtle text-warning rounded-circle d-inline-flex mb-3"><i class="fas fa-shipping-fast fs-2"></i></div>
                <h6 class="fw-bold mb-2 fs-7">Express 30-Min Delivery</h6>
                <p class="text-muted fs-8 mb-0">Thermal insulated packaging to keep your food hot and fresh.</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="text-center p-2">
                <div class="p-3 bg-success-subtle text-success rounded-circle d-inline-flex mb-3"><i class="fas fa-user-tie fs-2"></i></div>
                <h6 class="fw-bold mb-2 fs-7">Experienced Master Chefs</h6>
                <p class="text-muted fs-8 mb-0">Veteran culinary experts with 15+ years perfecting regional recipes.</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="text-center p-2">
                <div class="p-3 bg-info-subtle text-info rounded-circle d-inline-flex mb-3"><i class="fas fa-award fs-2"></i></div>
                <h6 class="fw-bold mb-2 fs-7">Hygiene & Safety First</h6>
                <p class="text-muted fs-8 mb-0">Sanitized kitchens, temperature logs & safety compliance.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
