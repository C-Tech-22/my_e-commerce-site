<?php
// Include database and functions
require_once '../includes/config/database.php';
require_once '../includes/functions/functions.php';
start_session_if_not_started();

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    header("Location: ../login.php");
    exit;
}

// Initialize variables
$success = false;
$errors = [];
$form_data = [
    'name' => '',
    'category_id' => '',
    'price' => '',
    'stock' => '',
    'description' => '',
    'image' => '',
    'featured' => 0
];

// Get all categories for the dropdown
$categories = get_all_categories();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = sanitize($_POST['name']);
    $category_id = (int) $_POST['category_id'];
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];
    $description = sanitize($_POST['description']);
    $image = sanitize($_POST['image']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // Save form data for repopulating the form
    $form_data = [
        'name' => $name,
        'category_id' => $category_id,
        'price' => $price,
        'stock' => $stock,
        'description' => $description,
        'image' => $image,
        'featured' => $featured
    ];
    
    // Validate form data
    if (empty($name)) {
        $errors[] = "Product name is required";
    }
    
    if ($category_id <= 0) {
        $errors[] = "Please select a category";
    }
    
    if ($price <= 0) {
        $errors[] = "Price must be greater than zero";
    }
    
    if ($stock < 0) {
        $errors[] = "Stock cannot be negative";
    }
    
    if (empty($description)) {
        $errors[] = "Product description is required";
    }
    
    // If no errors, add the product
    if (empty($errors)) {
        $sql = "INSERT INTO products (name, category_id, price, stock, description, image, featured) 
                VALUES ('$name', $category_id, $price, $stock, '$description', '$image', $featured)";
        
        if ($conn->query($sql)) {
            $success = true;
            $product_id = $conn->insert_id;
            
            // Reset form data
            $form_data = [
                'name' => '',
                'category_id' => '',
                'price' => '',
                'stock' => '',
                'description' => '',
                'image' => '',
                'featured' => 0
            ];
        } else {
            $errors[] = "Error adding product: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - C.Tech Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar p-0">
                <div class="d-flex flex-column flex-shrink-0 p-3 text-white" style="min-height: 100vh;">
                    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                        <span class="fs-4">C.Tech Admin</span>
                    </a>
                    <hr>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="index.php" class="nav-link text-white">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="products.php" class="nav-link active" aria-current="page">
                                <i class="fas fa-box me-2"></i> Products
                            </a>
                        </li>
                        <li>
                            <a href="categories.php" class="nav-link text-white">
                                <i class="fas fa-tags me-2"></i> Categories
                            </a>
                        </li>
                        <li>
                            <a href="orders.php" class="nav-link text-white">
                                <i class="fas fa-shopping-cart me-2"></i> Orders
                            </a>
                        </li>
                        <li>
                            <a href="users.php" class="nav-link text-white">
                                <i class="fas fa-users me-2"></i> Users
                            </a>
                        </li>
                        <li>
                            <a href="settings.php" class="nav-link text-white">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://github.com/mdo.png" alt="Admin" width="32" height="32" class="rounded-circle me-2">
                            <strong><?php echo $_SESSION['username']; ?></strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                            <li><a class="dropdown-item" href="../account.php">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../logout.php">Sign out</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Main content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Add New Product</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="products.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Products
                        </a>
                    </div>
                </div>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Product added successfully! <a href="edit_product.php?id=<?php echo $product_id; ?>">Edit this product</a> or <a href="products.php">go back to products</a>.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <form action="add_product.php" method="POST" class="needs-validation" novalidate>
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo $form_data['name']; ?>" required>
                                    <div class="invalid-feedback">
                                        Please enter a product name.
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                    <select class="form-select" id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?php echo $category['id']; ?>" <?php echo $form_data['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                                <?php echo $category['name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="invalid-feedback">
                                        Please select a category.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="price" class="form-label">Price (₦) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="price" name="price" value="<?php echo $form_data['price']; ?>" min="0" step="0.01" required>
                                    <div class="invalid-feedback">
                                        Please enter a valid price.
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="stock" class="form-label">Stock</label>
                                    <input type="number" class="form-control" id="stock" name="stock" value="<?php echo $form_data['stock']; ?>" min="0">
                                    <div class="invalid-feedback">
                                        Stock cannot be negative.
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="featured" class="form-label d-block">Featured</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" id="featured" name="featured" <?php echo $form_data['featured'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="featured">Show on homepage</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="image" class="form-label">Image URL</label>
                                <input type="file" class="form-control" id="image" name="image" value="<?php echo $form_data['image']; ?>" placeholder="https://example.com/image.jpg">
                                <div class="form-text">Enter a URL for the product image. Leave blank to use a placeholder image.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="description" name="description" rows="10" required><?php echo $form_data['description']; ?></textarea>
                                <div class="invalid-feedback">
                                    Please enter a product description.
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                <button type="submit" class="btn btn-orangered">Add Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize Summernote
            $('#description').summernote({
                height: 300,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
            
            // Form validation
            (function() {
                'use strict';
                
                // Fetch all the forms we want to apply custom Bootstrap validation styles to
                var forms = document.querySelectorAll('.needs-validation');
                
                // Loop over them and prevent submission
                Array.prototype.slice.call(forms).forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        
                        form.classList.add('was-validated');
                    }, false);
                });
            })();
            
            // Image preview
            $('#image').on('change', function() {
                var imageUrl = $(this).val();
                if (imageUrl) {
                    $('#image-preview').attr('src', imageUrl).show();
                } else {
                    $('#image-preview').hide();
                }
            });
        });
    </script>
</body>
</html>