<?php
$buah = ["Apel", "Jeruk", "Mangga"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas 2 - Daftar Buah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-buah {
            transition: background-color 0.3s;
        }
        .card-buah:hover {
            background-color: #d4edda; /* hijau muda */
        }
        .card-jeruk:hover {
            background-color: #fff3cd; /* kuning muda */
        }
    </style>
</head>
<body class="bg-light">

<div class="container my-4">
    <h4 class="text-center mb-4">Daftar Buah</h4>
    <div class="row justify-content-center">
        <?php
        foreach ($buah as $nama) {
            if ($nama === "Jeruk") {
                $kelas = "card-buah card-jeruk";
                $judul = "Buah Spesial";
            } else {
                $kelas = "card-buah";
                $judul = "Buah Segar";
            }
            ?>
            <div class="col-md-4 mb-3">
                <div class="card <?php echo $kelas; ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $judul; ?></h5>
                        <p class="card-text">Nama buah: <b><?php echo $nama; ?></b></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>

