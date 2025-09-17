<?php
include 'conn.php';
$sql = "SELECT * FROM datamhs";
$result = mysqli_query($conn, $sql);

$mhs = [];
if ($result) {
    $mhs = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            text-align: center;
        }
        h1 {
            margin-top: 20px;
            color: #333;
        }
        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 80%;
            background: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 12px;
        }
        th {
            background: #3498db; 
            color: white;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        button {
            background: #27ae60; 
            color: white;
            border: none;
            padding: 8px 15px;
            margin: 10px 0;
            cursor: pointer;
            border-radius: 4px;
        }
        button:hover {
            background: #219150;
        }
        a {
            color: #3498db;
            text-decoration: none;
        }
        a:hover {
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>

    <button onclick="window.location.href='update.php'">Update</button>

    <?php if (count($mhs) > 0 ) : ?>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Hewan</th>
                <th>Alamat</th>
                <th>Foto</th>
                <th>Keterangan</th>
           </tr>
        </thead>
        <tbody>
        <?php $i = 1; ?>
        <?php foreach ($mhs as $row) : ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $row["nama"]; ?></td>
            <td><?php echo $row["hewan"]; ?></td>
            <td><?php echo $row["alamat"]; ?></td>
            <td><img src="img/<?php echo $row["foto"] ?>" width="50"></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin mau hapus?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else : ?>
        <p>Tidak ada data mahasiswa.</p>
    <?php endif; ?>
</body>
</html>
<?php