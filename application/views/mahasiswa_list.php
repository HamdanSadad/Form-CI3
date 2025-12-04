<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

    <h2>Data Mahasiswa</h2>
    <a href="<?= site_url('mahasiswa/tambah') ?>">Tambah Data</a>


    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
        </tr>

        <?php foreach($mahasiswa as $mhs): ?>
        <tr>
            <td><?= $mhs->id ?></td>
            <td><?= $mhs->nama ?></td>
            <td><?= $mhs->nim ?></td>
            <td><?= $mhs->jurusan ?></td>
        </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
