<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Review - Sign Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .signup-box {
            background: white;
            padding: 25px;
            width: 450px;
            border-radius: 8px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
            text-align: center;
        }

        .signup-box h2 {
            margin-bottom: 15px;
            color: #333;
        }

        .signup-box input,
        .signup-box select {
            width: 95%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        .password-container {
            position: relative;
            width: 95%;
            margin: 8px 0;
        }

        .password-container span {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }

        .reset-btn {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        .reset-btn:hover {
            background: #005fcc;
        }

        .login-link {
            margin-top: 12px;
            font-size: 14px;
        }

        .login-link a {
            color: #007bff;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        p.msg {
            font-size: 14px;
            margin: 0 0 5px 0;
        }
    </style>
</head>

<body>

<div class="signup-box">
    <h2>Create Account</h2>

    <form id="signupForm" action="../backend/user/auth.php?action=register" method="POST">
        <input type="text" name="u_uname" placeholder="User Name" required>
        <input type="text" name="u_fname" placeholder="First Name" required>
        <input type="text" name="u_mname" placeholder="Middle Name" required>
        <input type="text" name="u_lname" placeholder="Last Name" required>
        <input type="email" name="u_email" placeholder="Email" required>

        <!-- Password Field with visibility toggle -->
        <div class="password-container">
            <input type="password" name="u_password" id="password" placeholder="Password" required>
            <span id="togglePassword">👁️</span>
        </div>
        <p id="passwordMsg" class="msg"></p>

        <!-- Confirm Password Field with visibility toggle -->
        <div class="password-container">
            <input type="password" name="u_confirm_password" id="confirmPassword" placeholder="Confirm Password" required>
            <span id="toggleConfirm">👁️</span>
        </div>
        <p id="confirmMsg" class="msg"></p>

        <input type="text" name="u_phonenumber" placeholder="Phone Number" required>

        <select name="u_role" required>
            <option value="customer">Customer</option>
            <option value="admin">Admin</option>
        </select>

        <button class="reset-btn" type="submit">Sign Up</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>


<script>
    const passwordInput = document.getElementById("password");
    const confirmPasswordInput = document.getElementById("confirmPassword");
    const passwordMsg = document.getElementById("passwordMsg");
    const confirmMsg = document.getElementById("confirmMsg");
    const form = document.getElementById("signupForm");

    const togglePassword = document.getElementById("togglePassword");
    const toggleConfirm = document.getElementById("toggleConfirm");

    const strongPassword = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[\*@#])[A-Za-z\d\*@#]{8,}$/;

    // Password strength validation
    passwordInput.addEventListener("input", function () {
        const password = passwordInput.value;

        if (password.length === 0) {
            passwordMsg.textContent = "";
            return;
        }

        if (!strongPassword.test(password)) {
            passwordMsg.style.color = "red";
            passwordMsg.textContent =
                "Password must be at least 8 characters and include a letter, a number, and one special character (*, @, #).";
        } else {
            passwordMsg.style.color = "green";
            passwordMsg.textContent = "Strong password ✔";
        }

        // Check confirm password match dynamically
        if (confirmPasswordInput.value.length > 0) {
            checkPasswordsMatch();
        }
    });

    // Confirm password validation
    confirmPasswordInput.addEventListener("input", checkPasswordsMatch);

    function checkPasswordsMatch() {
        if (confirmPasswordInput.value !== passwordInput.value) {
            confirmMsg.style.color = "red";
            confirmMsg.textContent = "Passwords do not match ✖";
        } else {
            confirmMsg.style.color = "green";
            confirmMsg.textContent = "Passwords match ✔";
        }
    }

    // Toggle password visibility
    togglePassword.addEventListener("click", function () {
        passwordInput.type = passwordInput.type === "password" ? "text" : "password";
    });

    toggleConfirm.addEventListener("click", function () {
        confirmPasswordInput.type = confirmPasswordInput.type === "password" ? "text" : "password";
    });

    // Form submission validation
    form.addEventListener("submit", function (e) {
        if (!strongPassword.test(passwordInput.value)) {
            e.preventDefault();
            alert("Please enter a strong password before submitting.");
        } else if (confirmPasswordInput.value !== passwordInput.value) {
            e.preventDefault();
            alert("Passwords do not match.");
        }
    });
</script>

</body>
</html>
