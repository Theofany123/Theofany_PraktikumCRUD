<?php
include "conn.php";

if (isset($_POST['submit'])) {
    $nama   = $_POST['nama'];
    $hewan  = $_POST['hewan'];
    $alamat = $_POST['alamat'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];
    $folder = "img/";

    if (move_uploaded_file($tmp, $folder . $foto)) {
        $sql = "INSERT INTO datamhs (nama, hewan, alamat, foto) 
                VALUES ('$nama', '$hewan', '$alamat', '$foto')";

        if (mysqli_query($conn, $sql)) {
            header("Location: tampilan.php");
            echo "Data berhasil disimpan! <a href='tampilan.php'>Lihat Data</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Gagal upload foto.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        text-align: center;
    }
    h2 {
        color: #2c3e50;
        margin-bottom: 20px;
    }
    form {
        background: #fff;
        display: inline-block;
        padding: 25px;
        border-radius: 8px;
        border: 1px solid #ddd;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        margin-top: 20px;
        font-size: 18px;
        text-align: left; 
    }
    input[type="text"], input[type="file"] {
        padding: 12px;
        margin: 8px 0;
        border: 1px solid #bbb;
        border-radius: 6px;
        font-size: 16px;
        width: 95%; 
    }
    button {
        background: #27ae60;
        color: white;
        padding: 12px 20px;
        font-size: 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    button:hover {
        background: #219150;
    }
</style>

</head>
<body>
    <h2> Tambah Data Mahasiswa</h2>

    <form method="POST" enctype="multipart/form-data">
        nama: <input type="text" name="nama" required><br><br>
        hewan: <input type="text" name="hewan" required><br><br>
        alamat: <input type="text" name="alamat" required><br><br>
        img: <input type="file" name="foto" required><br><br>
        <button type="submit" name="submit">simpan</button>
    </form>

</body>
</html>
