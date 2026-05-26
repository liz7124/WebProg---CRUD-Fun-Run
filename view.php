<?php
include 'controller.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Web</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col">
    <!-- Header -->
    <?php include 'header.php'; ?>

    <main class="flex-1 px-4 py-8">
        <div class="mx-auto max-w-3xl space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Participants</p>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">Data Peserta</h1>
                <p class="mt-2 text-sm text-slate-600">Daftar peserta fun run yang sudah terdaftar.</p>
            </div>

            <?php
            $result = read_data();
            //var_dump($result);
            foreach($result as $barisdata){
                var_dump($barisdata);
            ?>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <ul class="space-y-2 text-sm text-slate-700">
                    <li><span class="font-semibold text-slate-900">Nama:</span> <?= $barisdata['fname']?></li>
                    <li><span class="font-semibold text-slate-900">Email:</span> <?= $barisdata['email']?></li>
                    <li><span class="font-semibold text-slate-900">No HP:</span> <?= $barisdata['nohp']?></li>
                    <li><span class="font-semibold text-slate-900">Usia:</span> <?= $barisdata['usia']?></li>
                    <li><span class="font-semibold text-slate-900">Gender:</span> <?= $barisdata['gender']?></li>
                    <li><span class="font-semibold text-slate-900">Kategori:</span> <?= $barisdata['kategori']?></li>
                    <li><span class="font-semibold text-slate-900">Ukuran:</span> <?= $barisdata['ukuran']?></li>
                    <li><span class="font-semibold text-slate-900">Alamat:</span> <?= $barisdata['alamat']?></li>
                </ul>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <a href="update.php?id=<?= $barisdata['id'] ?>" class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">Edit</a>
                    <a href="delete.php?id=<?= $barisdata['id'] ?>" class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                </div>
            </div>
            <?php
            }

            ?>
        </div>
    </main>
</body>
</html>