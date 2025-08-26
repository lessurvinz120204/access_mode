<?php
    session_start();
    require_once 'config.php';

    if (isset($_POST['register'])){ 
        $name = $_POST["name"];
        $address = $_POST["address"];
        $contact_number = $_POST["contact-number"];
        $email = $_POST["email"];
        $password_raw = $_POST["password"];
        $password = password_hash($_POST["password"],PASSWORD_DEFAULT);

        if (empty($name) || empty($address) || empty($contact_number) || empty($email) || empty($password_raw)) {
            $_SESSION['register_error'] = "Please Complete The Credentials";
            $_SESSION['active_form'] = "register"; 
            header("Location: login.php");
            exit();
        }
        

        $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
        if ($checkEmail->num_rows > 0) {
            $_SESSION['register_error'] = "Email is already registered!";
            $_SESSION['active_form'] = "register"; 
            
        } else {
            $insert = $conn->query("INSERT INTO users (name,address,contact_number,email,password) VALUES ('$name','$address','$contact_number','$email','$password')");
            if ($insert) {
                $_SESSION['register_success'] = "Registered Successfully. Please log in.";
                $_SESSION['active_form'] = "register"; 
            }
        }
        header("Location: login.php");
        exit();
    }

    if (isset($_POST["login"])){
        $email = $_POST["email"];
        $password = $_POST["password"];

        if (empty($email) || empty($password)) {
            $_SESSION['login_error'] = "Please enter both email and password.";
            $_SESSION['active_form'] = "login"; 
            header("Location: login.php");
            exit();
        }

        $result = $conn->query("SELECT * FROM users WHERE email = '$email'");


        if($result->num_rows > 0){
            $user = $result->fetch_assoc();
            if(password_verify($password,$user['password'])){
                $_SESSION['name'] = $user["name"];
                $_SESSION['email'] = $user["email"];
                $_SESSION["address"] = $user["address"];
                $_SESSION["contact-number"] = $user["contact_number"];

                header("Location: user_login.php");
                exit();
            }
            else {
            $_SESSION['active_form'] = "login"; 
            $_SESSION['login_error'] = "Incorrect password.";
            header("Location: login.php");
            exit;
            }    
        }
        $_SESSION['active_form'] = "login"; 
        $_SESSION['login_error'] = "Email not found.";
        header("Location: login.php");
        exit();
    }

?>