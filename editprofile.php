<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #666666, #666666);
            color: #fff;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            color: #333;
        }
        .form-label {
            font-weight: bold;
        }
        .btn-custom {
            background-color: #2980b9;
            color: #fff;
        }
        .btn-custom:hover {
            background-color: silver;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="container">
            <h2 class="text-center mb-4">Edit Profile</h2>
            <?php
            session_start();

            // Database connection
            $servername = "localhost";
            $username_db = "root";
            $password_db = "";
            $dbname = "pesca";

            $conn = new mysqli($servername, $username_db, $password_db, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Ensure the user is logged in
            if (!isset($_SESSION['username'])) {
                die("Unauthorized access. Please log in first.");
            }

            // Get the logged-in user's username
            $username = $_SESSION['username'];

            // Fetch current user data
            $sql = "SELECT fullname, username, phone_number, email FROM users WHERE username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
            } else {
                die("User not found.");
            }

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Get the submitted form data
                $fullname = trim($_POST["fullname"]);
                $username = trim($_POST["username"]);
                $phone_number = trim($_POST["phone_number"]);
                $email = trim($_POST["email"]);

                // Validate input
                if (empty($fullname) || empty($username) || empty($phone_number) || empty($email)) {
                    echo "<div class='alert alert-danger'>All fields are required!</div>";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo "<div class='alert alert-danger'>Invalid email format!</div>";
                } else {
                    // Update query
                    $update_sql = "UPDATE users SET fullname = ?, phone_number = ?, email = ? WHERE username = ?";
                    $update_stmt = $conn->prepare($update_sql);
                    $update_stmt->bind_param("ssss", $fullname, $phone_number, $email, $username);

                    if ($update_stmt->execute()) {
                        echo "<div class='alert alert-success'>Profile updated successfully!</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Error updating profile: " . $conn->error . "</div>";
                    }

                    $update_stmt->close();
                }
            }

            $conn->close();
            ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="fullname" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                </div>
                <div class="mb-3">
                    <label for="phone_number" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($user['phone_number']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <button type="submit" class="btn btn-custom w-100">Update Profile</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
