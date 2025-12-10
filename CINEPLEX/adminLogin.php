<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }
        .login-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        .input-group {
            margin-bottom: 15px;
        }
        .input-group label {
            display: block;
            margin-bottom: 5px;
        }
        .input-group input[type="text"],
        .input-group input[type="password"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .error-msg {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
        .submit-btn {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <?php
        $errorMsg = "";
        if(isset($_POST['btnSubmit'])){
            $user = $_POST['txtUser'];
            $pass = $_POST['txtPassword'];

            if(strcasecmp($user, "cineplex") == 0 && strcasecmp($pass, "123") == 0){
                header('Location: adminindex.php');
                exit;
            } else {
                $errorMsg = "Invalid Login Info..";
            }
        }
    ?>
    <div class="login-container">
        <h2>Login</h2>
        <form method="post">
            <div class="input-group">
                <label for="txtUser">Username :</label>
                <input type="text" name="txtUser" id="txtUser" required>
            </div>
            <div class="input-group">
                <label for="txtPassword">Password :</label>
                <input type="password" name="txtPassword" id="txtPassword" required>
            </div>
            <div class="error-msg"><?php echo $errorMsg; ?></div>
            <button type="submit" name="btnSubmit" class="submit-btn">Login</button>
        </form>
    </div>
</body>
</html>
