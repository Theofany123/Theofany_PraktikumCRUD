<?php
include "conn.php";

if (!isset($_GET['id'])) {
    die("Error: ID tidak ditemukan.");
}

$id = intval($_GET['id']); 

$sql = "SELECT * FROM datamhs WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Error: Data tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $nama   = $_POST['nama'];
    $hewan  = $_POST['hewan'];
    $alamat = $_POST['alamat'];

    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];
        $folder = "img/";

        if (move_uploaded_file($tmp, $folder . $foto)) {
            $sql = "UPDATE datamhs 
                    SET nama='$nama', hewan='$hewan', alamat='$alamat', foto='$foto'
                    WHERE id=$id";
        } else {
            echo "Gagal upload foto.";
            exit;
        }
    } else {
        $sql = "UPDATE datamhs 
                SET nama='$nama', hewan='$hewan', alamat='$alamat'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: tampilan.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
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
    <h2>Edit Data Mahasiswa</h2>

    <form method="POST" enctype="multipart/form-data">
        nama: <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required><br><br>
        hewan: <input type="text" name="hewan" value="<?php echo $data['hewan']; ?>" required><br><br>
        alamat: <input type="text" name="alamat" value="<?php echo $data['alamat']; ?>" required><br><br>
        img: <input type="file" name="foto"><br>
        <img src="img/<?php echo $data['foto']; ?>" width="80"><br><br>
        <button type="submit" name="submit">Update</button>
    </form>

</body>
</html>
