<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $file = $_FILES['file_pdf'];

    $nama_user = "Zahwa";

    if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {

        $fileTmpPath = $file['tmp_name'];
        $fileName = $file['name'];
        $fileSize = $file['size'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Validasi tipe file
        if ($fileExt !== 'pdf') {
            echo "<h1>Upload Gagal!</h1><p>File harus berupa PDF.</p>";
            exit;
        }

        // Validasi ukuran maksimal 10MB
        if ($fileSize > 10 * 1024 * 1024) {
            echo "<h1>Upload Gagal!</h1><p>Ukuran file maksimal 10 MB.</p>";
            exit;
        }

        // Buat nama baru (nama_user + timestamp + nama asli)
        $timestamp = time();
        $newFileName = $nama_user . "_" . $timestamp . "_" . $fileName;

        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); // buat folder jika belum ada
        }
        $destPath = $uploadDir . $newFileName;

        // Pindahkan file
        if (move_uploaded_file($fileTmpPath, $destPath)) {
            echo "<h1>Upload Berhasil!</h1>";
            echo "<h2>Halo, $nama_user!</h2>";
            echo "<p>File <b>" . htmlspecialchars($fileName) . "</b> berhasil diunggah.</p>";
            echo "<p>Disimpan sebagai: <b>" . htmlspecialchars($newFileName) . "</b></p>";
        } else {
            echo "<h1>Upload Gagal!</h1><p>Terjadi kesalahan saat menyimpan file.</p>";
        }

    } else {
        echo "<h1>Error!</h1><p>Tidak ada file yang dipilih atau terjadi error saat upload.</p>";
    }
}
?>
