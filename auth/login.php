<?php
require_once '../config.php';

$email = $password = "";
$email_err = $password_err = $login_err = "";
$selected_role = isset($_POST['role']) ? $_POST['role'] : ''; // Track which role button was clicked

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {

    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter email.";
    } else {
        $email = trim($_POST["email"]);
    }
    
    // Validate password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Please enter your password.";
    } else {
        $password = trim($_POST["password"]);
    }

    $selected_role = $_POST['role']; // Get chosen role
    
    if (empty($email_err) && empty($password_err)) {
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = :email AND role = :role";
        
        if ($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(":email", $param_email, PDO::PARAM_STR);
            $stmt->bindParam(":role", $param_role, PDO::PARAM_STR);
            $param_email = $email;
            $param_role = $selected_role;

            if ($stmt->execute()) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION["loggedin"] = true;
                    $_SESSION["id"] = $user["id"];
                    $_SESSION["name"] = $user["name"];
                    $_SESSION["email"] = $user["email"];
                    $_SESSION["role"] = $user["role"];
                    
                    header("location: /retail_management_system/" . $user["role"] . "/dashboard.php");
                    exit;
                } else {
                    $login_err = "Invalid email or password for selected role.";
                }
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            unset($stmt);
        }
    }
    unset($pdo);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Role-Based Login</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .role-selection {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .role-selection button {
            padding: 12px 25px;
            margin: 10px;
            font-size: 1rem;
            border-radius: 6px;
            border: 1px solid var(--accent-blue);
            cursor: pointer;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-blue-dark));
            color: #fff;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .role-selection button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,123,255,0.3);
        }
        #loginForm {
            display: none;
            animation: fadeIn 0.4s ease-in;
        }
        .role-selected {
            display: block !important;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hidden { display: none; }
    </style>
</head>
<body>
    <div class="form-wrapper">
        <h2 id="loginHeading">Login</h2>
        <p id="instruction">Select your role to continue:</p>

        <div class="role-selection">
            <button type="button" onclick="showLogin('customer')">Customer</button>
            <button type="button" onclick="showLogin('admin')">Admin</button>
        </div>

        <?php 
        if (!empty($login_err)) {
            echo '<div class="alert alert-danger">' . $login_err . '</div>';
        }        
        ?>

        <form id="loginForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <input type="hidden" name="role" id="roleInput" value="">
            
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                <span class="invalid-feedback"><?php echo $email_err; ?></span>
            </div>    
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" name="login" class="btn" value="Login">
            </div>
            <p id="signupLine">Don't have an account? <a href="register.php">Sign up now</a>.</p>
        </form>
    </div>    

    <script>
    function showLogin(role) {
        document.getElementById('roleInput').value = role;
        const form = document.getElementById('loginForm');
        const heading = document.getElementById('loginHeading');
        const instruction = document.getElementById('instruction');
        const signup = document.getElementById('signupLine');

        // Update heading and instructions dynamically
        if (role === 'admin') {
            heading.textContent = 'Admin Login';
            instruction.textContent = 'Enter your admin credentials below:';
            signup.classList.add('hidden');
        } else {
            heading.textContent = 'Customer Login';
            instruction.textContent = 'Enter your customer credentials below:';
            signup.classList.remove('hidden');
        }

        form.classList.add('role-selected');
    }
    </script>
</body>
</html>
