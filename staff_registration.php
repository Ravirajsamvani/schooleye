<?php
include "database.php";
session_start();

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $Qualification = $_POST['qualification'];
    $post = $_POST['post'];
    $salary = $_POST['salary'];
    $password = $_POST['password'];

    $sql = "INSERT INTO staff (name, qualification, post, salary, password) 
            VALUES ('$name', '$Qualification', '$post', '$salary', '$password')";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Registration successful!');</script>";
    } else {
        echo "Error: ".mysqli_error($db);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0D5EA6, #13335e);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background: #fff;
            padding: 30px 25px;
            border-radius: 15px;
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.25);
            width: 400px;
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #0D5EA6;
            font-size: 26px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-top: 15px;
            color: #333;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        input:focus {
            border-color: #0D5EA6;
            box-shadow: 0px 0px 6px rgba(13, 94, 166, 0.3);
            outline: none;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            background: linear-gradient(135deg, #0D5EA6, #0A400C);
            border: none;
            color: white;
            font-size: 17px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: linear-gradient(135deg, #13335e, #1a6620);
            transform: translateY(-2px);
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.25);
        }

        .note {
            font-size: 12px;
            text-align: center;
            margin-top: 15px;
            color: #888;
        }

        /* Back Button Below Register */
        .back-btn {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            background: #ddd;
            border: none;
            color: #333;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #ccc;
            transform: translateY(-2px);
        }
    </style>    
</head>
<body>

    <div class="login-container">
        <h2>Staff Registration</h2>
        <form method="POST">
            <label for="staffName">Staff Name</label>
            <input type="text" id="staffName" name="name" placeholder="Enter staff name" required>

            <label for="qualification">Qualification</label>
            <input type="text" id="qualification" name="qualification" placeholder="Enter qualification" required>

            <label for="post">Select Post:</label>
            <select name="post" id="post" required>
                <option value="">-- Select Post --</option>
                <option value="Principal">Principal</option>
                <option value="Admin">Admin</option>
                <option value="Teacher">Teacher</option>
            </select>

            <label for="salary">Salary</label>
            <input type="number" id="salary" name="salary" placeholder="Enter salary" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required>

            <button type="submit" name="submit">Register</button>
            <!-- ✅ Back Button Added Below Register -->
            <button type="button" class="back-btn" onclick="window.history.back()">← Back</button>
        </form>
        <div class="note">Your details will be kept confidential.</div>
    </div>

</body>
</html>
