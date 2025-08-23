<?php
require_once 'includes/header.php';

// Get current page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Ensure page is at least 1

// Set items per page
$items_per_page = 12;

// Calculate offset
$offset = ($page - 1) * $items_per_page;

// Get total products count
$sql = "SELECT COUNT(*) as total FROM products";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$total_products = $row['total'];

// Calculate total pages
$total_pages = ceil($total_products / $items_per_page);

// Get products for current page
$sql = "SELECT p.*, c.name as category_name FROM products p 
        JOIN categories c ON p.category_id = c.id 
        ORDER BY p.created_at DESC 
        LIMIT $offset, $items_per_page";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<div class="row  px-5 py-5">
    <div class="col-md-3">
        <div class="card mb-4">
            <div class="card-header bg-darkblue text-white">
                <h5 class="mb-0">Categories</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php
                    $categories = get_all_categories();
                    foreach ($categories as $category) {
                        echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
                        echo '<a href="category.php?id=' . $category['id'] . '" class="text-decoration-none">' . $category['name'] . '</a>';
                        
                        // Get count of products in this category
                        $sql = "SELECT COUNT(*) as count FROM products WHERE category_id = " . $category['id'];
                        $count_result = $conn->query($sql);
                        $count_row = $count_result->fetch_assoc();
                        
                        echo '<span class="badge bg-orangered rounded-pill">' . $count_row['count'] . '</span>';
                        echo '</li>';
                    }
                    ?>
                </ul>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-darkblue text-white">
                <h5 class="mb-0">Price Range</h5>
            </div>
            <div class="card-body">
                <form action="products.php" method="GET">
                    <div class="mb-3">
                        <label for="min_price" class="form-label">Min Price (₦)</label>
                        <input type="number" class="form-control" id="min_price" name="min_price" min="0" value="<?php echo isset($_GET['min_price']) ? $_GET['min_price'] : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="max_price" class="form-label">Max Price (₦)</label>
                        <input type="number" class="form-control" id="max_price" name="max_price" min="0" value="<?php echo isset($_GET['max_price']) ? $_GET['max_price'] : ''; ?>">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-orangered">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>All Project Materials</h2>
            <div class="dropdown">
                <button class="btn btn-outline-darkblue dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    Sort By
                </button>
                <ul class="dropdown-menu" aria-labelledby="sortDropdown">
                    <li><a class="dropdown-item" href="products.php?sort=newest">Newest First</a></li>
                    <li><a class="dropdown-item" href="products.php?sort=price_low">Price: Low to High</a></li>
                    <li><a class="dropdown-item" href="products.php?sort=price_high">Price: High to Low</a></li>
                    <li><a class="dropdown-item" href="products.php?sort=name_asc">Name: A to Z</a></li>
                    <li><a class="dropdown-item" href="products.php?sort=name_desc">Name: Z to A</a></li>
                </ul>
            </div>
        </div>
        
        <?php if (empty($products)): ?>
            <div class="alert alert-info">No products found.</div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 col-sm-6">
                        <div class="card product-card">
                            <img src="<?php echo !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/300x200?text=C.Tech'; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $product['name']; ?></h5>
                                <p class="category mb-2"><?php echo $product['category_name']; ?></p>
                                <p class="price mb-3">₦<?php echo number_format($product['price'], 2); ?></p>
                                <div class="d-flex justify-content-between">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-darkblue">View Details</a>
                                    <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-orangered">Add to Cart</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="products.php?page=<?php echo $page - 1; ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                <a class="page-link" href="products.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="products.php?page=<?php echo $page + 1; ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>