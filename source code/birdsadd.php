<?php   
session_start();
if (!isset($_SESSION['user'])) {
    echo "<script>location.href='login.php'</script>";
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Bird</title>
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', Arial, sans-serif;
            background: linear-gradient(to right, #1e293b, #334155);
            color: #f1f5f9;
        }

        .topnav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, #3b82f6, #1d4ed8);
            padding: 15px 30px;
            color: #fff;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }

        .topnav .logo {
            display: flex;
            align-items: center;
        }

        .topnav .logo img {
            height: 50px;
            margin-right: 15px;
        }

        .topnav .logout-btn {
            background-color: #ef4444;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            color: #fff;
            transition: background-color 0.3s ease;
        }

        .topnav .logout-btn:hover {
            background-color: #dc2626;
        }

        .form-container {
            margin: 80px auto;
            width: 90%;
            max-width: 800px;
            background: #334155;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .form-container h1 {
            margin-bottom: 20px;
            font-size: 28px;
            color: #3b82f6;
            text-transform: uppercase;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input, select, button {
            padding: 10px 12px;
            margin: 8px 0;
            border: 1px solid #3b82f6;
            border-radius: 5px;
            font-size: 14px;
            background-color: #475569;
            color: #f1f5f9;
        }

        input[type="submit"] {
            background-color: #3b82f6;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1d4ed8;
        }

        input::placeholder {
            color: #bbb;
        }

        select {
            appearance: none;
        }

        fieldset {
            border: none;
            margin: 0;
            padding: 0;
        }

        /* Success/Error message styles */
        .message-container {
            position: fixed;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #34d399; /* Success color */
            color: #fff;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.1);
            font-size: 16px;
            display: none;
            transition: opacity 0.5s ease;
        }

        .message-container.error {
            background-color: #f87171; /* Error color */
        }

        .message-container.show {
            display: block;
            opacity: 1;
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <div class="topnav">
        <div class="logo">
            <a href="home.php">
                <img src="ic_add_pet.png" alt="Logo">
            </a>
        </div>
        <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
    </div>

    <!-- Form Container -->
    <div class="form-container">
        <h1>Add New Bird</h1>

        <form method="post" action="">
            <fieldset>
                <input type="text" name="id" placeholder="Enter Pet ID" required>
                <input type="text" name="category" placeholder="Enter Pet Category" required>
                <input type="text" name="type" placeholder="Enter Bird Type" required>

                <div style="position: relative; width: 100%; margin: 8px 0;">
                    <select id="noise-select" name="noise" style="width: 100%;" required>
                        <option value="">Select Noise Level</option>
                        <option value="Low">Low</option>
                        <option value="Moderate">Moderate</option>
                        <option value="High">High</option>
                    </select>
                </div>

                <input type="number" name="cost" placeholder="Enter Cost (Rs)" min="0" required>
                <input type="submit" name="submit" value="Save">
            </fieldset>
        </form>
    </div>

    <!-- Success/Error Message Container -->
    <div id="message-container" class="message-container"></div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "Petshop_management";

        $conn = new mysqli($servername, $username, $password, $dbname);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $id = $_POST["id"];
        $category = $_POST["category"];
        $type = $_POST["type"];
        $noise = $_POST["noise"];
        $cost = $_POST["cost"];

        $sql1 = "INSERT INTO pets(pet_id, pet_category, cost) VALUES ('$id', '$category', '$cost')";
        $sql2 = "INSERT INTO birds(pet_id, type, noise) VALUES('$id', '$type', '$noise')";

        if ($conn->query($sql1) === TRUE && $conn->query($sql2) === TRUE) {
            $message = "Pet added successfully!";
            $type = "success";
        } else {
            $message = "Error: " . $conn->error;
            $type = "error";
        }

        $conn->close();

        echo "<script>
                var messageContainer = document.getElementById('message-container');
                messageContainer.className = 'message-container show ' + '$type';
                messageContainer.textContent = '$message';

                setTimeout(function() {
                    messageContainer.classList.remove('show');
                }, 5000);
              </script>";
    }
    ?>
</body>
</html>
