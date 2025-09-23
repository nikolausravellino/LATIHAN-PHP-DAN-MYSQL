<?php
// Sertakan file koneksi database
include 'db_connection.php';

// Cek apakah data form telah dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil dan bersihkan (sanitize) data dari form
    $full_name = htmlspecialchars(strip_tags($_POST['full_name']));
    $email = htmlspecialchars(strip_tags($_POST['email']));
    $phone_number = htmlspecialchars(strip_tags($_POST['phone_number']));
    $message = htmlspecialchars(strip_tags($_POST['message']));

    // Siapkan pernyataan SQL untuk menyisipkan data
    $stmt = $conn->prepare("INSERT INTO contacts (full_name, email, phone_number, message) VALUES (?, ?, ?, ?)");
    
    // Pastikan pernyataan disiapkan dengan benar
    if ($stmt) {
        // Bind parameter dan jalankan pernyataan
        $stmt->bind_param("ssss", $full_name, $email, $phone_number, $message);
        
        if ($stmt->execute()) {
            // Redirect kembali ke halaman utama dengan pesan sukses
            echo "<script>alert('Pesan Anda berhasil dikirim! Terima kasih.'); window.location.href='index.php#contact';</script>";
        } else {
            // Tampilkan pesan error jika ada masalah saat eksekusi
            echo "<script>alert('Terjadi kesalahan saat menyimpan pesan: " . $stmt->error . "'); window.location.href='index.php#contact';</script>";
        }
        
        // Tutup pernyataan
        $stmt->close();
    } else {
        // Tampilkan pesan error jika pernyataan gagal disiapkan
        echo "<script>alert('Terjadi kesalahan saat menyiapkan query: " . $conn->error . "'); window.location.href='index.php#contact';</script>";
    }

} else {
    // Jika tidak ada data yang dikirim, redirect ke halaman utama
    header("Location: index.php");
    exit();
}

// Tutup koneksi
$conn->close();
?>