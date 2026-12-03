<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .register-container {
            width: 100%;
            max-width: 420px;
            margin: 60px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #444;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 4px rgba(0, 123, 255, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .login-link a {
            color: #007bff;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center;">Register</h1>
    <!-- <form action="" method="post">
        <div>
            <label>Full name</label>
            <input type="text" name="full_name" />
        </div>
        <div>
            <label>Email</label>
            <input type="text" name="email" />
        </div>
        <div>
            <label>Username</label>
            <input type="text" name="username" />
        </div>
        <div>
            <label>Password</label>
            <input type="password" name="password" />
        </div>
        <div>
            <label>Password Confirm</label>
            <input type="password" name="confirmation_password" />
        </div>

        <div>
            <button type="submit">Register</button>
        </div>
    </form> -->

    <div class="register-container">
        <h2>Create an Account</h2>
        <form action="<?= ROOT_URL ?>user/register" method="POST">
        <!-- <form action="/register" method="POST"> -->
            <div class="form-group"> <label for="name">Full Name</label> <input type="text" id="name" name="name" placeholder="Enter your full name" required> </div>
            <div class="form-group"> <label for="username">Username</label> <input type="text" id="username" name="username" placeholder="Choose a username" required> </div>
            <div class="form-group"> <label for="email">Email Address</label> <input type="email" id="email" name="email" placeholder="Enter your email" required> </div>
            <div class="form-group"> <label for="password">Password</label> <input type="password" id="password" name="password" placeholder="Enter your password" minlength="8" required> </div> <button type="submit">Register</button>
        </form>
        <div class="login-link"> Already have an account? <a href="/login">Login here</a> </div>
    </div>
</body>

</html>