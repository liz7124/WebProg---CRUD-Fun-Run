<?php
require 'controller.php';

$id = $_GET['id'];
$peserta = read_data_by_id($id);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    update($id, $_POST['fname'], $_POST['email'], $_POST['phone'], $_POST['age'], $_POST['gender'], $_POST['kategori'], $_POST['size'], $_POST['address']);
    header("Location: view.php");
}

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
                <h1 class="mt-2 text-2xl font-bold text-slate-900">Edit Data Peserta</h1>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <form method="post" class="space-y-5">
                    <div>
                        <label for="fname" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                        <input type="text" id="fname" name="fname" value="<?php echo $peserta['fname']; ?>" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo $peserta['email']; ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="phone" class="mb-1 block text-sm font-medium text-slate-700">No HP</label>
                            <input type="text" id="phone" name="phone" value="<?php echo $peserta['nohp']; ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-medium text-slate-700">Jenis Kelamin</p>
                        <div class="flex flex-wrap gap-4">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="radio" id="female" name="gender" value="Perempuan" <?php echo ($peserta['gender'] == 'Perempuan') ? 'checked' : ''; ?> class="h-4 w-4 text-blue-700">
                                Perempuan
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="radio" id="male" name="gender" value="Laki-Laki" <?php echo ($peserta['gender'] == 'Laki-Laki') ? 'checked' : ''; ?> class="h-4 w-4 text-blue-700">
                                Laki-Laki
                            </label>
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-medium text-slate-700">Kategori Lari</p>
                        <div class="flex flex-wrap gap-4">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="radio" id="5K" name="kategori" value="5K" <?php echo ($peserta['kategori'] == '5K') ? 'checked' : ''; ?> class="h-4 w-4 text-blue-700">
                                5K
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="radio" id="10K" name="kategori" value="10K" <?php echo ($peserta['kategori'] == '10K') ? 'checked' : ''; ?> class="h-4 w-4 text-blue-700">
                                10K
                            </label>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="age" class="mb-1 block text-sm font-medium text-slate-700">Usia</label>
                            <input type="number" id="age" name="age" value="<?php echo $peserta['usia']; ?>" min="1" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                        </div>
                        <div>
                            <label for="size" class="mb-1 block text-sm font-medium text-slate-700">Ukuran Kaos</label>
                            <select name="size" id="size" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100">
                                <option value="S" <?php echo ($peserta['ukuran'] == 'S') ? 'selected' : ''; ?>>S</option>
                                <option value="M" <?php echo ($peserta['ukuran'] == 'M') ? 'selected' : ''; ?>>M</option>
                                <option value="L" <?php echo ($peserta['ukuran'] == 'L') ? 'selected' : ''; ?>>L</option>
                                <option value="XL" <?php echo ($peserta['ukuran'] == 'XL') ? 'selected' : ''; ?>>XL</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="address" class="mb-1 block text-sm font-medium text-slate-700">Alamat</label>
                        <textarea id="address" name="address" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-100"><?php echo $peserta['alamat']; ?></textarea>
                    </div>

                    <div class="pt-2">
                        <input type="submit" value="Edit" class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-800">
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

</html>