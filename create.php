<?php
include 'config.php';

$message = "";

// Proses form jika ada submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $prodi = mysqli_real_escape_string($conn, $_POST['prodi']);
    
    // Validasi
    if (empty($nim) || empty($nama) || empty($prodi)) {
        $message = "<div class='alert alert-error'>Semua field harus diisi!</div>";
    } else {
        // Insert ke database
        $query = "INSERT INTO mahasiswa (nim, nama, prodi) VALUES ('$nim', '$nama', '$prodi')";
        
        if (mysqli_query($conn, $query)) {
            header("Location: index.php");
            exit();
        } else {
            $message = "<div class='alert alert-error'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Tambah Data Mahasiswa</h1>
        
        <?php echo $message; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>NIM:</label>
                <input type="text" name="nim" required>
            </div>
            
            <div class="form-group">
                <label>Nama:</label>
                <input type="text" name="nama" required>
            </div>
            
            <div class="form-group">
                <label>Prodi:</label>
                <input type="text" name="prodi" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>