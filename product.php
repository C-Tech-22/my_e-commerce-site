<?php
require_once 'includes/header.php';

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('products.php');
}

$product_id = (int) $_GET['id'];
$product = get_product_by_id($product_id);

// If product not found, redirect to products page
if (!$product) {
    redirect('products.php');
}

// Get related products (same category)
$related_products = get_products_by_category($product['category_id'], 4);

// Process add to cart form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;
    
    // Validate quantity
    if ($quantity < 1) {
        $quantity = 1;
    }
    
    // Add to cart
    add_to_cart($product_id, $quantity);
    
    // Redirect to cart page
    redirect('cart.php');
}
?>

<div class="row">
    <div class="col-md-9">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <li class="breadcrumb-item"><a href="category.php?id=<?php echo $product['category_id']; ?>"><?php echo $product['category_name']; ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $product['name']; ?></li>
            </ol>
        </nav>
        
        <div class="card mb-4">
            <div class="card-body">
                <div class="row product-detail">
                    <div class="col-md-5">
                        <img src="<?php echo !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/500x500?text=C.Tech'; ?>" alt="<?php echo $product['name']; ?>" class="product-image mb-3">
                        
                        <!-- Thumbnails (if we had multiple images) -->
                        <div class="row">
                            <div class="col-3">
                                <img src="<?php echo !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/100x100?text=C.Tech'; ?>" alt="Thumbnail" class="img-thumbnail product-thumbnail active" data-image="<?php echo !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/500x500?text=C.Tech'; ?>">
                            </div>
                            <!-- Additional thumbnails would go here -->
                        </div>
                    </div>
                    <div class="col-md-7">
                        <h1 class="product-title"><?php echo $product['name']; ?></h1>
                        <p class="product-category"><strong>Category:</strong> <?php echo $product['category_name']; ?></p>
                        <p class="product-price">₦<?php echo number_format($product['price'], 2); ?></p>
                        
                        <?php if ($product['stock'] > 0): ?>
                            <p class="text-success mb-3"><i class="fas fa-check-circle"></i> In Stock</p>
                        <?php else: ?>
                            <p class="text-danger mb-3"><i class="fas fa-times-circle"></i> Out of Stock</p>
                        <?php endif; ?>
                        
                        <div class="product-description mb-4">
                            <?php echo $product['description']; ?>
                        </div>
                        
                        <form action="product.php?id=<?php echo $product_id; ?>" method="POST">
                            <div class="d-flex align-items-center mb-4">
                                <label for="quantity" class="me-3">Quantity:</label>
                                <div class="input-group" style="width: 150px;">
                                    <button type="button" class="btn btn-outline-secondary" id="decrement">-</button>
                                    <input type="number" class="form-control text-center quantity-input" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                    <button type="button" class="btn btn-outline-secondary" id="increment">+</button>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-block">
                                <button type="submit" name="add_to_cart" class="btn btn-orangered" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?>>
                                    <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                </button>
                                <button type="button" class="btn btn-outline-darkblue ms-md-2">
                                    <i class="fas fa-heart me-2"></i> Add to Wishlist
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex">
                            <div class="me-4">
                                <strong>SKU:</strong> CTECH-<?php echo str_pad($product['id'], 5, '0', STR_PAD_LEFT); ?>
                            </div>
                            <div>
                                <strong>Share:</strong>
                                <a href="#" class="ms-2 text-darkblue"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="ms-2 text-darkblue"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="ms-2 text-darkblue"><i class="fab fa-pinterest"></i></a>
                                <a href="#" class="ms-2 text-darkblue"><i class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-light">
                <ul class="nav nav-tabs card-header-tabs" id="productTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab" aria-controls="description" aria-selected="true">Description</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="false">Additional Details</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">Reviews</button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="productTabsContent">
                    <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
                        <h4>Product Description</h4>
                        <p><?php echo $product['description']; ?></p>
                    </div>
                    <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                        <h4>Additional Details</h4>
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Format</th>
                                    <td>PDF, Word Document</td>
                                </tr>
                                <tr>
                                    <th>Pages</th>
                                    <td>Varies</td>
                                </tr>
                                <tr>
                                    <th>Category</th>
                                    <td><?php echo $product['category_name']; ?></td>
                                </tr>
                                <tr>
                                    <th>Delivery</th>
                                    <td>Instant Download</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                        <h4>Customer Reviews</h4>
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-3">
                                    <span class="h5 mb-0">4.5</span>
                                    <span class="text-muted">/5</span>
                                </div>
                                <div>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                </div>
                                <div class="ms-3">
                                    <span class="text-muted">(12 reviews)</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="review-item mb-4 pb-4 border-bottom">
                            <div class="d-flex align-items-center mb-2">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User" class="rounded-circle me-3" width="50" height="50">
                                <div>
                                    <h5 class="mb-0">John Doe</h5>
                                    <div class="text-muted">Posted on: June 15, 2023</div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p>This material was exactly what I needed for my research project. The content is well-organized and comprehensive. Highly recommended!</p>
                        </div>
                        
                        <div class="review-item mb-4 pb-4 border-bottom">
                            <div class="d-flex align-items-center mb-2">
                                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="User" class="rounded-circle me-3" width="50" height="50">
                                <div>
                                    <h5 class="mb-0">Jane Smith</h5>
                                    <div class="text-muted">Posted on: May 28, 2023</div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="far fa-star text-warning"></i>
                            </div>
                            <p>Good material with detailed information. It helped me complete my assignment on time. The only thing missing was more recent references.</p>
                        </div>
                        
                        <?php if (is_logged_in()): ?>
                            <div class="write-review">
                                <h5>Write a Review</h5>
                                <form action="submit_review.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Rating</label>
                                        <div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating1" value="1" required>
                                                <label class="form-check-label" for="rating1">1</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating2" value="2">
                                                <label class="form-check-label" for="rating2">2</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating3" value="3">
                                                <label class="form-check-label" for="rating3">3</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating4" value="4">
                                                <label class="form-check-label" for="rating4">4</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating5" value="5">
                                                <label class="form-check-label" for="rating5">5</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="review" class="form-label">Your Review</label>
                                        <textarea class="form-control" id="review" name="review" rows="4" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-orangered">Submit Review</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">
                                Please <a href="login.php">login</a> to write a review.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card mb-4">
            <div class="card-header bg-darkblue text-white">
                <h5 class="mb-0">Related Products</h5>
            </div>
            <div class="card-body">
                <?php if (empty($related_products)): ?>
                    <p class="text-muted">No related products found.</p>
                <?php else: ?>
                    <?php foreach ($related_products as $related_product): ?>
                        <?php if ($related_product['id'] != $product_id): ?>
                            <div class="related-product mb-3 pb-3 border-bottom">
                                <div class="row g-0">
                                    <div class="col-4">
                                        <img src="<?php echo !empty($related_product['image']) ? $related_product['image'] : 'https://via.placeholder.com/100x100?text=C.Tech'; ?>" alt="<?php echo $related_product['name']; ?>" class="img-fluid rounded">
                                    </div>
                                    <div class="col-8 ps-3">
                                        <h6 class="mb-1"><a href="product.php?id=<?php echo $related_product['id']; ?>" class="text-decoration-none"><?php echo $related_product['name']; ?></a></h6>
                                        <div class="price text-orangered">₦<?php echo number_format($related_product['price'], 2); ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-darkblue text-white">
                <h5 class="mb-0">Customer Support</h5>
            </div>
            <div class="card-body">
                <p><i class="fas fa-headset me-2 text-orangered"></i> Need help with this product?</p>
                <p><i class="fas fa-phone me-2 text-orangered"></i> Call us: +234 123 456 7890</p>
                <p><i class="fas fa-envelope me-2 text-orangered"></i> Email: support@ctech.com</p>
                <hr>
                <p class="mb-0"><i class="fas fa-shield-alt me-2 text-green"></i> 100% Satisfaction Guaranteed</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>