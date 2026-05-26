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

    <div class="flex-1 flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-md bg-white rounded-lg shadow-lg p-8 text-center">
            <?php
            insert($_POST['fname'], $_POST['email'],$_POST['phone'],$_POST['age'],$_POST['gender'],$_POST['kategori'],$_POST['size'],$_POST['address']);
            ?>
            <div class="mb-6">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-green-600 text-2xl">✓</span>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Success!</h2>
                <p class="text-gray-600">Your participant data has been successfully registered.</p>
            </div>
            <a href="index.php" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-200">
                Back to Home
            </a>
        </div>
    </div>
</body>
</html>