<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Formulir</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="praktikum-container">
    <h1>Data Berhasil Dikirim ✅</h1>
    <div class="hasil-box">
      <p><strong>Nama:</strong> <?php echo htmlspecialchars($_POST['nama']); ?></p>
      <p><strong>NIM:</strong> <?php echo htmlspecialchars($_POST['nim']); ?></p>
      <p><strong>Kelas:</strong> <?php echo htmlspecialchars($_POST['kelas']); ?></p>
      <p><strong>Jenis Kelamin:</strong> <?php echo htmlspecialchars($_POST['gender']); ?></p>
      <p><strong>Program Studi:</strong> <?php echo htmlspecialchars($_POST['jurusan']); ?></p>
      <p><strong>Materi Praktikum:</strong> 
        <?php
        if (!empty($_POST['materi'])) {
          echo implode(", ", array_map('htmlspecialchars', $_POST['materi']));
        } else {
          echo "-";
        }
        ?>
      </p>
      <p><strong>Catatan Tambahan:</strong> <?php echo htmlspecialchars($_POST['catatan']); ?></p>
    </div>
    <a href="praktikum.html" class="back-btn">← Kembali ke Form</a>
  </div>
</body>
</html>
