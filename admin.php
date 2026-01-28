<?php
session_start(); // Pornim sesiunea pentru a tine minte daca esti logat

// 1. Logica de Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

// 2. Logica de Login
if (isset($_POST['password'])) {
    if ($_POST['password'] === 'admin123') { // AICI ESTE PAROLA: admin123
        $_SESSION['loggedin'] = true;
    } else {
        $error = "Parolă greșită!";
    }
}

// 3. Verificăm dacă NU ești logat -> Afișăm formularul de login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
?>
    <!DOCTYPE html>
    <html lang="ro">
    <head>
        <meta charset="UTF-8">
        <title>Login Admin</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded shadow-md w-96">
            <h2 class="text-2xl font-bold mb-4 text-center">Autentificare</h2>
            
            <?php if(isset($error)) echo "<p class='text-red-500 mb-4 text-center'>$error</p>"; ?>

            <form method="POST">
                <label class="block mb-2">Parolă Admin:</label>
                <input type="password" name="password" class="w-full border p-2 rounded mb-4" placeholder="*****">
                <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Intră</button>
            </form>
            <div class="mt-4 text-center">
                <a href="index.php" class="text-gray-500 hover:text-blue-600 text-sm">Înapoi la site</a>
            </div>
        </div>
    </body>
    </html>
<?php
    exit(); // Oprim scriptul aici ca să nu arate mesajele celui nelogat
}
?>

<!-- 4. DACA AJUNGE AICI, INSEAMNA CA E LOGAT. AFISAM TABELUL -->

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Mesaje Primite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow mb-8">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">Panou Administrare</h1>
            <div class="flex gap-4">
                <a href="index.php" class="text-gray-600 hover:text-blue-600">Vezi Site</a>
                <a href="admin.php?logout=true" class="text-red-600 hover:text-red-800 font-bold border border-red-200 px-3 py-1 rounded">Ieșire</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 pb-8">
        <h2 class="text-2xl font-bold mb-6 text-gray-700">Lista Mesajelor</h2>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nume</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Mesaj</th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include 'db.php';
                        $sql = "SELECT * FROM messages ORDER BY created_at DESC";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm text-gray-500'>" . $row["id"] . "</td>";
                                echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm font-bold text-gray-900'>" . htmlspecialchars($row["name"]) . "</td>";
                                echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm text-blue-600'>" . htmlspecialchars($row["email"]) . "</td>";
                                echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm text-gray-700'>" . htmlspecialchars($row["message"]) . "</td>";
                                echo "<td class='px-5 py-5 border-b border-gray-200 bg-white text-sm text-gray-500'>" . $row["created_at"] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='px-5 py-5 border-b border-gray-200 bg-white text-sm text-center'>Nu există mesaje.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>