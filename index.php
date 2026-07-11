<?php
session_start();

if(isset($_SESSION["email"]))
{
    header("location:dashboard.php");
    exit;
}

$users = $_SESSION["users"] ?? [];

if(isset($_POST["submit"]))
{
    $username  = trim($_POST["username"]);
    $email     = trim($_POST["email"]);
    $password  = trim($_POST["password"]);
    $phone     = trim($_POST["phone"]);
    $facebook  = trim($_POST["facebook"]);
    $twitter   = trim($_POST["twitter"]);
    $instagram = trim($_POST["instagram"]);
    $errors = [];



    if(empty($username))
    {
        $errors[] = "Username is required";
    }
    elseif(strlen($username) < 3)
    {
        $errors[] = "Username must be at least 3 characters";
    }


    if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $errors[] = "Invalid email";
    }

   
    if(strlen($password) < 6)
    {
        $errors[] = "Password must be at least 6 characters";
    }

    if(!preg_match('/^(010|011|012|015)[0-9]{8}$/', $phone))
    {
        $errors[] = "invalid Egyptian phone number";
    }

    
    if(!empty($facebook) && !filter_var($facebook, FILTER_VALIDATE_URL))
    {
        $errors[] = "invalid Facebook URL";
    }

    if(!empty($twitter) && !filter_var($twitter, FILTER_VALIDATE_URL))
    {
        $errors[] = "invalid Twitter URL";
    }

    if(!empty($instagram) && !filter_var($instagram, FILTER_VALIDATE_URL))
    {
        $errors[] = "invalid Instagram URL";
    }

    foreach($users as $user)
    {
        if($email === $user["email"])
        {
            $errors[] = "email is already registered";
            break;
        }
    }

    ////////
    if(!empty($errors))
    {
        $_SESSION["error"] = implode("<br>", $errors);
        header("location:register.php");
        exit;
    }

   
    $users[] = [
        "username"  => $username,
        "email"     => $email,
        "password"  => $password,
        "phone"     => $phone,
        "facebook"  => $facebook,
        "twitter"   => $twitter,
        "instagram" => $instagram
    ];

$_SESSION["users"] = $users;
$_SESSION["email"] = $email;
$_SESSION["name"]  = $username;
$_SESSION["phone"]  = $phone;
$_SESSION["instagram"]  = $instagram;
$_SESSION["facebook"]  = $facebook;
$_SESSION["twitter"]  = $twitter;
    header("location:dashboard.php");
    exit;
}

?>