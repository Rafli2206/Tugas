<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Cek login
requireLogin();

// Inisialisasi cart
$cart = $_SESSION['cart'] ?? [];
$total_items = 0;
$total_price = 0;

// Hitung total
foreach ($cart as $item) {
    $total_items += $item['qty'];
    $total_price += $item['total'];
}

// Proses update qty atau hapus
if (isset($_GET['action'])) {
    $index = $_GET['index'] ?? null;
    
    if ($_GET['action'] == 'update' && isset($_POST['qty'][$index])) {
        $new_qty = intval($_POST['qty'][$index]);
        if ($new_qty > 0) {
            $cart[$index]['qty'] = $new_qty;
            $cart[$index]['total'] = $new_qty * $cart[$index]['harga'];
        }
    } elseif ($_GET['action'] == 'delete' && isset($index)) {
        unset($cart[$index]);
    }
    
    // Update session
    $_SESSION['cart'] = array_values($cart); // Reindex array
    header('Location: transaksi.php');
    exit();
}

// Proses simpan transaksi
if (isset($_POST['save_transaction']) && !empty($cart)) {
    foreach ($cart as $item) {
        saveTransaction($item['product_id'], $item['qty'], $item['total']);
    }
    
    // Clear cart setelah simpan
    unset($_SESSION['cart']);
    
    // Redirect dengan pesan sukses
    header('Location: transaksi.php?success=1');
    exit();
}

// Ambil riwayat transaksi
$transactions = getTransactionHistory();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Sehat - Transaksi</title>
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
                <a href="menu.php" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Menu
                </a>
                <a href="logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> Transaksi berhasil disimpan!
            </div>
        <?php endif; ?>
        
        <div class="page-header">
            <h2><i class="fas fa-cash-register"></i> TRANSAKSI PEMBELIAN</h2>
            <p>Lengkapi data transaksi Anda</p>
        </div>
        
        <div class="transaction-container">
            <div class="cart-items">
                <h3><i class="fas fa-shopping-cart"></i> KERANJANG BELANJA</h3>
                
                <?php if (empty($cart)): ?>
                    <p class="empty-cart">Keranjang belanja kosong. Silakan pilih produk di halaman menu.</p>
                <?php else: ?>
                    <form method="POST" action="transaksi.php?action=update">
                        <?php foreach ($cart as $index => $item): ?>
                            <div class="cart-item">
                                <div class="item-info">
                                    <h4><?php echo htmlspecialchars($item['nama']); ?></h4>
                                    <div class="item-meta">
                                        <?php echo $item['ukuran']; ?> | <?php echo formatRupiah($item['harga']); ?> per item
                                    </div>
                                </div>
                                <div class="item-controls">
                                    <input type="number" 
                                           name="qty[<?php echo $index; ?>]" 
                                           value="<?php echo $item['qty']; ?>" 
                                           min="1" 
                                           class="qty-input">
                                    <div class="item-total"><?php echo formatRupiah($item['total']); ?></div>
                                    <a href="transaksi.php?action=delete&index=<?php echo $index; ?>" 
                                       class="btn-remove"
                                       onclick="return confirm('Hapus item ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <div class="cart-actions">
                            <button type="submit" class="btn-update">
                                <i class="fas fa-sync"></i> Update Jumlah
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
            
            <div class="transaction-summary">
                <h3><i class="fas fa-receipt"></i> RINGKASAN TRANSAKSI</h3>
                
                <div class="summary-details">
                    <div class="summary-row">
                        <span>Total Item:</span>
                        <span><?php echo $total_items; ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Total Harga:</span>
                        <span><?php echo formatRupiah($total_price); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Grand Total:</span>
                        <span><?php echo formatRupiah($total_price); ?></span>
                    </div>
                </div>
                
                <?php if (!empty($cart)): ?>
                    <form method="POST" action="">
                        <button type="submit" name="save_transaction" class="btn-success">
                            <i class="fas fa-save"></i> SIMPAN TRANSAKSI
                        </button>
                    </form>
                <?php endif; ?>
                
                <a href="menu.php" class="btn-primary">
                    <i class="fas fa-plus"></i> TAMBAH PRODUK LAGI
                </a>
            </div>
        </div>
        
        <?php if (!empty($transactions)): ?>
            <div class="transactions-history">
                <h3><i class="fas fa-history"></i> RIWAYAT TRANSAKSI</h3>
                <?php foreach ($transactions as $transaction): ?>
                    <div class="history-item">
                        <div class="history-header">
                            <strong><?php echo htmlspecialchars($transaction['nama']); ?></strong>
                            <span class="history-date"><?php echo date('d/m/Y H:i', strtotime($transaction['created_at'])); ?></span>
                        </div>
                        <div class="history-details">
                            <p><?php echo $transaction['jenis']; ?> - <?php echo $transaction['ukuran']; ?></p>
                            <div class="history-meta">
                                <span>Jumlah: <?php echo $transaction['qty']; ?></span>
                                <span>Total: <?php echo formatRupiah($transaction['total']); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>