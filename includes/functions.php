<?php
// Format mata uang
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Ambil semua produk
function getAllProducts() {
    global $conn;
    $query = "SELECT * FROM products ORDER BY jenis, nama";
    $result = mysqli_query($conn, $query);
    
    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    
    return $products;
}

// Ambil produk by ID
function getProductById($id) {
    global $conn;
    $query = "SELECT * FROM products WHERE id = " . intval($id);
    $result = mysqli_query($conn, $query);
    
    return mysqli_fetch_assoc($result);
}

// Simpan transaksi
function saveTransaction($product_id, $qty, $total) {
    global $conn;
    
    $user_id = $_SESSION['user_id'];
    $product_id = intval($product_id);
    $qty = intval($qty);
    $total = intval($total);
    
    $query = "INSERT INTO transactions (user_id, product_id, qty, total) 
              VALUES ($user_id, $product_id, $qty, $total)";
    
    return mysqli_query($conn, $query);
}

// Ambil riwayat transaksi
function getTransactionHistory() {
    global $conn;
    $user_id = $_SESSION['user_id'];
    
    $query = "SELECT t.*, p.nama, p.jenis, p.ukuran 
              FROM transactions t
              JOIN products p ON t.product_id = p.id
              WHERE t.user_id = $user_id
              ORDER BY t.created_at DESC";
    
    $result = mysqli_query($conn, $query);
    
    $transactions = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $transactions[] = $row;
    }
    
    return $transactions;
}

// Cek login
function checkLogin($username, $password) {
    global $conn;
    
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);
    
    $query = "SELECT id, username FROM users 
              WHERE username = '$username' AND password = '$password'";
    
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        return mysqli_fetch_assoc($result);
    }
    
    return false;
}
?>