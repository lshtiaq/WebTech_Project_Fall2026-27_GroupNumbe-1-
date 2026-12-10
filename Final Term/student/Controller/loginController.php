<?php
function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "*Username is required!";
    }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
    {
        return "*Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "*Password is required!";
    }
    if(strlen($Password) < 8)
    {
        return "*Password needs be atleast 8 characters!";
    }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
    {
        return "*Please follow the rules";
    }
    return "";
}


$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";

if($_SERVER["REQUEST_METHOD"] ?? "" == POST)
    {
        $UserName = trim($_POST["UserName"] ?? "");
        $Password = $_POST["Password"] ?? "";
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
        {
            header("Location: dashboard.php");
            exit();
        }
    }

?>