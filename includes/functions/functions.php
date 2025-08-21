<?php
// Start session if not already started
function start_session_if_not_started() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// Check if user is logged in
function is_logged_in() {
    start_session_if_not_started();
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function is_admin() {
    start_session_if_not_started();
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin';
}

// Redirect to a specific page
function redirect($location) {
    header("Location: $location");
    exit;
}

// Display error message
function display_error($message) {
    return "<div class='alert alert-danger'>$message</div>";
}

// Display success message
function display_success($message) {
    return "<div class='alert alert-success'>$message</div>";
}

// Sanitize user input
function sanitize($input) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($conn->real_escape_string($input))));
}

// Get all products
function get_all_products($limit = null) {
    global $conn;
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    
    $result = $conn->query($sql);
    $products = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Get featured products
function get_featured_products($limit = 8) {
    global $conn;
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.featured = 1 
            ORDER BY p.created_at DESC 
            LIMIT $limit";
    
    $result = $conn->query($sql);
    $products = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Get product by ID
function get_product_by_id($id) {
    global $conn;
    $id = (int) $id;
    
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.id = $id";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Get products by category
function get_products_by_category($category_id, $limit = null) {
    global $conn;
    $category_id = (int) $category_id;
    
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = $category_id 
            ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    
    $result = $conn->query($sql);
    $products = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Get all categories
function get_all_categories() {
    global $conn;
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $result = $conn->query($sql);
    $categories = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    
    return $categories;
}

// Get category by ID
function get_category_by_id($id) {
    global $conn;
    $id = (int) $id;
    
    $sql = "SELECT * FROM categories WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Add item to cart
function add_to_cart($product_id, $quantity = 1) {
    start_session_if_not_started();
    $product_id = (int) $product_id;
    $quantity = (int) $quantity;
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Update cart item quantity
function update_cart_quantity($product_id, $quantity) {
    start_session_if_not_started();
    $product_id = (int) $product_id;
    $quantity = (int) $quantity;
    
    if (isset($_SESSION['cart'][$product_id])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
}

// Remove item from cart
function remove_from_cart($product_id) {
    start_session_if_not_started();
    $product_id = (int) $product_id;
    
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

// Get cart items
function get_cart_items() {
    start_session_if_not_started();
    $items = [];
    
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = get_product_by_id($product_id);
            
            if ($product) {
                $items[] = [
                    'id' => $product_id,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'quantity' => $quantity,
                    'subtotal' => $product['price'] * $quantity,
                    'image' => $product['image']
                ];
            }
        }
    }
    
    return $items;
}

// Get cart total
function get_cart_total() {
    $items = get_cart_items();
    $total = 0;
    
    foreach ($items as $item) {
        $total += $item['subtotal'];
    }
    
    return $total;
}

// Clear cart
function clear_cart() {
    start_session_if_not_started();
    unset($_SESSION['cart']);
}

// Get user by ID
function get_user_by_id($id) {
    global $conn;
    $id = (int) $id;
    
    $sql = "SELECT * FROM users WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Get all users
function get_all_users() {
    global $conn;
    $sql = "SELECT * FROM users ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $users = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
    
    return $users;
}

// Create order
function create_order($user_id, $total_amount, $payment_method, $shipping_address) {
    global $conn;
    $user_id = (int) $user_id;
    $total_amount = (float) $total_amount;
    $payment_method = sanitize($payment_method);
    $shipping_address = sanitize($shipping_address);
    
    $sql = "INSERT INTO orders (user_id, total_amount, payment_method, shipping_address) 
            VALUES ($user_id, $total_amount, '$payment_method', '$shipping_address')";
    
    if ($conn->query($sql)) {
        return $conn->insert_id;
    }
    
    return false;
}

// Add order item
function add_order_item($order_id, $product_id, $quantity, $price) {
    global $conn;
    $order_id = (int) $order_id;
    $product_id = (int) $product_id;
    $quantity = (int) $quantity;
    $price = (float) $price;
    
    $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
            VALUES ($order_id, $product_id, $quantity, $price)";
    
    return $conn->query($sql);
}

// Get orders by user
function get_orders_by_user($user_id) {
    global $conn;
    $user_id = (int) $user_id;
    
    $sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
    $result = $conn->query($sql);
    $orders = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    
    return $orders;
}

// Get all orders
function get_all_orders() {
    global $conn;
    $sql = "SELECT o.*, u.username, u.email FROM orders o 
            JOIN users u ON o.user_id = u.id 
            ORDER BY o.created_at DESC";
    $result = $conn->query($sql);
    $orders = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    
    return $orders;
}

// Get order by ID
function get_order_by_id($id) {
    global $conn;
    $id = (int) $id;
    
    $sql = "SELECT o.*, u.username, u.email, u.first_name, u.last_name FROM orders o 
            JOIN users u ON o.user_id = u.id 
            WHERE o.id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Get order items by order ID
function get_order_items_by_order_id($order_id) {
    global $conn;
    $order_id = (int) $order_id;
    
    $sql = "SELECT oi.*, p.name, p.image FROM order_items oi 
            JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = $order_id";
    $result = $conn->query($sql);
    $items = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
    
    return $items;
}

// Update order status
function update_order_status($order_id, $status) {
    global $conn;
    $order_id = (int) $order_id;
    $status = sanitize($status);
    
    $sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    
    return $conn->query($sql);
}

// Search products
function search_products($keyword) {
    global $conn;
    $keyword = sanitize($keyword);
    
    $sql = "SELECT p.*, c.name as category_name FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.name LIKE '%$keyword%' OR p.description LIKE '%$keyword%' 
            ORDER BY p.created_at DESC";
    
    $result = $conn->query($sql);
    $products = [];
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }
    
    return $products;
}
?>