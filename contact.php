<?php
$page_title = "Contact Us";
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Thank you! Your message has been submitted. Our customer care team will get back to you shortly.');
}
?>

<div class="row g-5 py-4">
    <div class="col-lg-5">
        <span class="text-danger text-uppercase fw-bold fs-7 tracking-wider">Get In Touch</span>
        <h1 class="font-serif font-bold display-6 text-dark mb-3">We'd Love To Hear From You</h1>
        <p class="text-muted fs-7 mb-4">Have questions regarding your order, feedback about our dishes, or special catering requests? Reach out to our dedicated support team!</p>

        <div class="d-flex align-items-center gap-3 p-3 bg-white border rounded mb-3 shadow-sm">
            <div class="p-3 bg-danger text-white rounded"><i class="fas fa-map-marker-alt fs-4"></i></div>
            <div>
                <h6 class="fw-bold font-serif mb-0">Our Main Hub</h6>
                <span class="text-muted fs-7">Kalawad Road, Rajkot - 360005, Gujarat, India</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 p-3 bg-white border rounded mb-3 shadow-sm">
            <div class="p-3 bg-danger text-white rounded"><i class="fas fa-phone-alt fs-4"></i></div>
            <div>
                <h6 class="fw-bold font-serif mb-0">Phone Support</h6>
                <span class="text-muted fs-7">+91 98765 43210</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 p-3 bg-white border rounded shadow-sm">
            <div class="p-3 bg-danger text-white rounded"><i class="fas fa-envelope fs-4"></i></div>
            <div>
                <h6 class="fw-bold font-serif mb-0">Email Inquiry</h6>
                <span class="text-muted fs-7">info@heavenfoodhub.com</span>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="bg-white p-4 border rounded shadow-sm">
            <h3 class="font-serif font-bold text-dark mb-4">Send Us A Message</h3>
            <form action="contact.php" method="POST" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Your Full Name</label>
                    <input type="text" name="name" required class="form-control" placeholder="John Doe">
                </div>
                <div class="col-md-6">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Email Address</label>
                    <input type="email" name="email" required class="form-control" placeholder="john@example.com">
                </div>
                <div class="col-12">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Subject</label>
                    <input type="text" name="subject" required class="form-control" placeholder="Order Inquiry">
                </div>
                <div class="col-12">
                    <label class="form-label font-bold text-uppercase fs-8 text-muted">Message</label>
                    <textarea name="message" rows="4" required class="form-control" placeholder="Type your message here..."></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-danger font-bold text-uppercase px-4 py-2 fs-7 shadow">Submit Message</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
