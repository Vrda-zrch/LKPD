<?php 
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <title>Data Pengguna Sistem</title>
        <style>
            table {
                width: 50%;
                border-collapse: collapse;
                margin-top: 20px;
                margin: auto;
            }
            th, td {
                border: 1px solid black;
                padding: 10px;
                text-align: center;
            }
            th {
                background-color: #1a237e; 
                color: white;
            }
            h2 {
                background-color: #6068b7;
                color: white;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
            }
        </style>
    </head>
    <body>
        <h2>Daftar Pengguna Sistem RPL</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            <?php
                $query = "SELECT * FROM users";
                $hasil = mysqli_query($koneksi, $query);
                while ($baris = mysqli_fetch_assoc($hasil)) {
            ?>
            <tr>
                <td><?php echo $baris ['id_user']; ?></td>
                <td><?php echo $baris ['username']; ?></td>
                <td><?php echo $baris ['role']; ?></td>
                <td><a href="hapus.php?id=<?php echo $baris['id_user']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a> </td>
            </tr>
            <?php 
                }
                ?>
        </table>
    </body>
</html>