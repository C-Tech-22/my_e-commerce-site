<?php
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section" style="background-image: url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');">
    <div class="container t-center">
        <div class="row">
            <div class="col-md-8 hero-content">
                <h1 class="display-4 fw-bold mb-4 ">Quality Project Materials for Your Success</h1>
                <p class="lead mb-4">Find the perfect resources for your academic and professional projects. C.Tech offers a wide range of high-quality materials to help you excel.</p>
                <a href="products.php" class="btn btn-orangered btn-lg">Explore Materials</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5 bg-secondary">
    <div class="container ">
        <h2 class="section-title">Featured Materials</h2>
        <div class="row ">
            <?php
            $featured_products = get_featured_products(8);
            
            if (empty($featured_products)) {
                echo '<div class="col-12"><p class="alert alert-info">No featured products available at the moment.</p></div>';
            } else {
                foreach ($featured_products as $product) {
                    ?>
                    <div class="col-md-3 col-sm-6">
                        <div class="card product-card ">
                            <img src="<?php echo !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/300x200?text=C.Tech'; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $product['name']; ?></h5>
                                <p class="category mb-2"><?php echo $product['category_name']; ?></p>
                                <p class="price mb-3">₦<?php echo number_format($product['price'], 2); ?></p>
                                <div class="d-flex justify-content-between">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-darkblue">View Details</a>
                                    <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-success">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
        <div class="text-center mt-4">
            <a href="products.php" class="btn btn-outline-darkblue text-white">View All Products</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title">Browse Categories</h2>
        <div class="row">
            <?php
            $categories = get_all_categories();
            
            if (empty($categories)) {
                echo '<div class="col-12"><p class="alert alert-info">No categories available at the moment.</p></div>';
            } else {
                foreach ($categories as $category) {
                    ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="category-card">
                            <img src="https://source.unsplash.com/random/600x400/?<?php echo urlencode($category['name']); ?>" alt="<?php echo $category['name']; ?>">
                            <div class="category-content">
                                <h3><?php echo $category['name']; ?></h3>
                                <a href="category.php?id=<?php echo $category['id']; ?>" class="btn btn-sm btn-success ">Explore</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title">Why Choose C.Tech?</h2>
        <div class="row g-4">
            <div class="col-md-4 mb-4">
                <div class="text-center card  bg-light shadow-sm ">
                    <i class="fas fa-check-circle fa-3x text-green mb-3"></i>
                    <h4>Quality Assured</h4>
                    <p>All our project materials are thoroughly reviewed and verified by experts to ensure the highest quality.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 ">
                <div class="text-center card  bg-light shadow-sm">
                    <i class="fas fa-bolt fa-3x text-orangered mb-3"></i>
                    <h4>Instant Download</h4>
                    <p>Get immediate access to your purchased materials. No waiting time, download instantly after payment.</p>
                </div>
            </div>
            <div class="col-md-4 ">
                <div class="text-center card  bg-light shadow-sm pb-4">
                    <i class="fas fa-headset fa-3x text-darkblue mb-3"></i>
                    <h4>24/7 Support</h4>
                    <p>Our customer support team is always available to assist you with any questions or issues.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title">What Our Customers Say</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="testimonial-card">
                    <div class="quote">
                        "C.Tech provided me with excellent project materials that helped me complete my research with ease. The quality was outstanding!"
                    </div>
                    <div class="author">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="John Doe">
                        <div>
                            <h5 class="mb-0">John Doe</h5>
                            <p class="mb-0 text-muted">Computer Science Student</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card">
                    <div class="quote">
                        "I was impressed by the depth and accuracy of the materials I purchased. It saved me countless hours of research time."
                    </div>
                    <div class="author">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Jane Smith">
                        <div>
                            <h5 class="mb-0">Jane Smith</h5>
                            <p class="mb-0 text-muted">Engineering Researcher</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card">
                    <div class="quote">
                        "The customer service at C.Tech is exceptional. They helped me find exactly what I needed for my project and delivered it promptly."
                    </div>
                    <div class="author">
                        <img src="https://randomuser.me/api/portraits/men/67.jpg" alt="Michael Johnson">
                        <div>
                            <h5 class="mb-0">Michael Johnson</h5>
                            <p class="mb-0 text-muted">Business Analyst</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-darkblue text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <h2 class="mb-3">Subscribe to Our Newsletter</h2>
                <p>Stay updated with our latest materials, promotions, and academic resources.</p>
            </div>
            <div class="col-md-6">
                <form action="subscribe.php" method="POST" class="needs-validation" novalidate>
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-orangered">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>