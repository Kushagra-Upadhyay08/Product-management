<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category = trim($_POST['category']);

    if (empty($name) || empty($price) || empty($quantity) || empty($category)) {
        $error = "All fields are required!";
    } else {
        try {
            $sql = "INSERT INTO products (name, price, quantity, category) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $price, $quantity, $category]);
            
            // Redirect after success
            header("Location: index.php?msg=Product added successfully");
            exit;
        } catch (PDOException $e) {
            $error = "Error adding product: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product | Product Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="container" style="max-width: 600px;">
        <div class="glass-card">
            <h1><i class="fa-solid fa-plus-circle"></i> Add Product</h1>
            
            <div style="margin-bottom: 2rem;">
                <a href="index.php" class="btn btn-sm" style="color: var(--text-muted);">
                    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="add.php" method="POST">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" name="name" id="name" placeholder="e.g. Mechanical Keyboard" required>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="price">Price (₹)</label>
                        <input type="number" name="price" id="price" step="0.01" placeholder="0.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" name="quantity" id="quantity" placeholder="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select name="category" id="category" required>
                        <option value="">Select a category</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Peripherals">Peripherals</option>
                        <option value="Audio">Audio</option>
                        <option value="Accessories">Accessories</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                    <i class="fa-solid fa-save"></i> Save Product
                </button>
            </form>
        </div>
    </div>

</body>
</html>
