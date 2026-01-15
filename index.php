<?php
// Koneksi Database
$conn = new mysqli("localhost", "webuser", "password123", "webapp_db");
if ($conn->connect_error) {
    die("Koneksi gagal");
}

// CREATE
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $conn->query("INSERT INTO mahasiswa (nama, jurusan) VALUES ('$nama','$jurusan')");
}

// DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM mahasiswa WHERE id=$id");
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $conn->query("UPDATE mahasiswa SET nama='$nama', jurusan='$jurusan' WHERE id=$id");
}

// EDIT DATA
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $data = $conn->query("SELECT * FROM mahasiswa WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa</title>
</head>
<body>

<h2>CRUD Mahasiswa</h2>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit ? $data['id'] : '' ?>">
    Nama: <input type="text" name="nama" value="<?= $edit ? $data['nama'] : '' ?>" required>
    Jurusan: <input type="text" name="jurusan" value="<?= $edit ? $data['jurusan'] : '' ?>" required>
    <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>">
        <?= $edit ? 'Update' : 'Simpan' ?>
    </button>
</form>

<br>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Jurusan</th>
    <th>Aksi</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM mahasiswa");
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nama']}</td>
        <td>{$row['jurusan']}</td>
        <td>
            <a href='?edit={$row['id']}'>Edit</a> |
            <a href='?hapus={$row['id']}'>Hapus</a>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>
