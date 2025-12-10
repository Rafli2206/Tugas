<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Cek login
requireLogin();

// Ambil semua produk
$products = getAllProducts();

// Proses pilih produk
if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $qty = intval($_POST['qty'] ?? 1);
    
    $product = getProductById($product_id);
    if ($product) {
        $total = $product['harga'] * $qty;
        
        // Simpan ke session cart
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Cek apakah produk sudah ada di cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $product_id) {
                $item['qty'] += $qty;
                $item['total'] = $item['qty'] * $product['harga'];
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $_SESSION['cart'][] = [
                'product_id' => $product_id,
                'nama' => $product['nama'],
                'harga' => $product['harga'],
                'ukuran' => $product['ukuran'],
                'qty' => $qty,
                'total' => $total
            ];
        }
        
        // Redirect ke transaksi atau tetap di menu dengan pesan
        header('Location: transaksi.php?added=' . $product_id);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Sehat - Menu</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo">
                <i class="fas fa-utensils"></i>
                <h1>KANTIN SEHAT</h1>
            </div>
            <div class="user-info">
                <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="transaksi.php" class="btn-primary">
                    <i class="fas fa-shopping-cart"></i> Keranjang 
                    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                        <span class="badge"><?php echo count($_SESSION['cart']); ?></span>
                    <?php endif; ?>
                </a>
                <a href="logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="page-header">
            <h2><i class="fas fa-list"></i> DAFTAR MENU</h2>
            <p>Pilih produk yang ingin dibeli</p>
        </div>
        
        <?php if (isset($_GET['added'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> Produk berhasil ditambahkan ke keranjang!
            </div>
        <?php endif; ?>
        
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <i class="<?php 
                            echo $product['jenis'] == 'Minuman' ? 'fas fa-wine-bottle' : 
                                  ($product['jenis'] == 'Makanan' ? 'fas fa-utensils' : 'fas fa-cookie');
                        ?>"></i>
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['nama']); ?></h3>
                        <div class="product-meta">
                            <span class="product-type"><?php echo $product['jenis']; ?></span>
                            <span class="size"><?php echo $product['ukuran']; ?></span>
                        </div>
                        <div class="price"><?php echo formatRupiah($product['harga']); ?></div>
                        
                        <form method="POST" action="" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <div class="qty-selector">
                                <label>Jumlah:</label>
                                <input type="number" name="qty" value="1" min="1" max="10" class="qty-input">
                            </div>
                            <button type="submit" class="btn-select">
                                <i class="fas fa-cart-plus"></i> TAMBAH KE KERANJANG
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="action-buttons">
            <a href="transaksi.php" class="btn-primary">
                <i class="fas fa-shopping-cart"></i> LIHAT KERANJANG BELANJA
            </a>
        </div>
    </div>
</body>
</html>