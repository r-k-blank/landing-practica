<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "
        <!DOCTYPE html>
        <html lang='ro'>
        <head>
            <script src='https://cdn.tailwindcss.com'></script>
        </head>
        <body class='bg-gray-100 flex items-center justify-center h-screen'>
            <div class='bg-white p-8 rounded shadow-md text-center'>
                <h1 class='text-2xl font-bold text-green-600 mb-4'>Mesaj trimis cu succes! </h1>
                <p class='mb-6'>Mulțumim, te vom contacta în curând.</p>
                <a href='index.php' class='bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700'>Înapoi la site</a>
            </div>
        </body>
        </html>
        ";
    } else {
        echo "Eroare: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
} else {
    header("Location: index.php");
}
?>