</main>

<!-- Footer -->
<footer class="bg-dark text-light pt-5 pb-3 border-top border-danger mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <a class="d-flex align-items-center fw-bold fs-4 text-white text-decoration-none font-serif mb-3" href="index.php">
                    <span class="p-2 bg-danger text-white rounded-circle me-2 d-inline-flex justify-content-center align-items-center" style="width:36px; height:36px;">
                        <i class="fas fa-utensils"></i>
                    </span>
                    <span>HEAVEN <span class="text-danger">FOOD HUB</span></span>
                </a>
                <p class="text-light opacity-75 fs-7 mb-3">Gourmet Restaurant serving North & South Indian Curries, Crispy Dosas, Street Food favorites, Gourmet Pizzas, Burgers, Shakes & Artisan Coffees cooked fresh and delivered in 30 minutes.</p>
                <div class="d-flex gap-2">
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm rounded-circle social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm rounded-circle social-icon" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm rounded-circle social-icon" title="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h6 class="text-uppercase fw-bold text-danger mb-3 font-serif">Quick Links</h6>
                <ul class="list-unstyled text-light fs-7 mb-0">
                    <li class="mb-2"><a href="index.php" class="text-light text-decoration-none hover-danger d-inline-flex align-items-center"><i class="fas fa-chevron-right text-danger me-2 fs-8"></i> <span>Home</span></a></li>
                    <li class="mb-2"><a href="menu.php" class="text-light text-decoration-none hover-danger d-inline-flex align-items-center"><i class="fas fa-chevron-right text-danger me-2 fs-8"></i> <span>Food Menu</span></a></li>
                    <li class="mb-2"><a href="order_tracking.php" class="text-light text-decoration-none hover-danger d-inline-flex align-items-center"><i class="fas fa-chevron-right text-danger me-2 fs-8"></i> <span>Track Order</span></a></li>
                    <li class="mb-2"><a href="about.php" class="text-light text-decoration-none hover-danger d-inline-flex align-items-center"><i class="fas fa-chevron-right text-danger me-2 fs-8"></i> <span>About Us</span></a></li>
                    <li class="mb-2"><a href="contact.php" class="text-light text-decoration-none hover-danger d-inline-flex align-items-center"><i class="fas fa-chevron-right text-danger me-2 fs-8"></i> <span>Contact Support</span></a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-danger mb-3 font-serif">Restaurant Info</h6>
                <p class="text-light fs-7 mb-2 d-flex align-items-center"><i class="fas fa-map-marker-alt text-danger me-2"></i> <span>Rajkot, Gujarat, India</span></p>
                <p class="text-light fs-7 mb-2 d-flex align-items-center"><i class="fas fa-phone-alt text-danger me-2"></i> <span>+91 98765 43210</span></p>
                <p class="text-light fs-7 mb-2 d-flex align-items-center"><i class="fas fa-envelope text-danger me-2"></i> <span>heavenfoodhub@gmail.com</span></p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="text-uppercase fw-bold text-danger mb-3 font-serif">Heaven Food Hub – Food Ordering System</h6>
                <p class="text-light opacity-75 fs-7 mb-3">A complete online food ordering and restaurant management system featuring food menu browsing, real-time cart management, order tracking, and admin dashboard.</p>
                <div class="d-flex gap-2">
                    <a href="<?php echo defined('ADMIN_URL') ? ADMIN_URL . 'login.php' : '../backend/admin/login.php'; ?>" class="btn btn-outline-danger btn-sm text-uppercase font-bold fs-8"><i class="fas fa-user-shield me-1"></i> Admin</a>
                </div>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center text-light opacity-75 fs-7">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Heaven Food Hub. Food Ordering System. All rights reserved.</p>
            <div class="d-flex gap-3">
                <i class="fab fa-cc-visa fs-5" title="Visa"></i>
                <i class="fab fa-cc-mastercard fs-5" title="Mastercard"></i>
                <i class="fas fa-qrcode fs-5" title="UPI Payment"></i>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="js/main.js"></script>
</body>
</html>
