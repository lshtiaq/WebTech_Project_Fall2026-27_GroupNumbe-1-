<?php
require_once __DIR__ ."/../Model/db.php";

function validateName($Name)
{
    if($Name == "")
        {
            return "Name Required";
        }   
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "*Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validateID($ID): string
{
    if($ID == "")
    {
        return "*ID is required!";
    }
    if (!preg_match("/^\d{2}-\d{5}-\d$/", $ID)) {
        return "Invalid format!";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "*Email Is Required!";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "*Enter a Valid Email Address!";
        }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
        {
            return "*Phone Number Required!";
        }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/",$Phone))
        {
            return "*Enter a valid number!";
        }
    return "";
}

function validatePassword($Password): string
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
        return "*Invalid Password";
    }
    return "";
}



function validateConfirmPassword($Password, $ConfirmPassword): string
{
    if ($ConfirmPassword == "") {
        return "*Confirm Password is required!";
    }
    if ($ConfirmPassword !== $Password) {
        return "*Passwords do not match!";
    }
    return "";
}



$Name = $ID = $Email = $Phone = $Password = $ConfirmPassword = "";
$NameError = $IDError = $EmailError = $PhoneError = $PasswordError = $ConfirmPasswordError = "";


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $ID = trim($_POST["ID"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        $Password = $_POST["Password"] ?? "";
        $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

        $NameError = validateName($Name);
        $IDError = validateID($ID);
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

        if($NameError == "" && $IDError == "" && $EmailError == "" && $PhoneError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
            {
                $db = new Database();
                if($db->userExist($ID))
                    {
                        $IDError = "User Already Exists";
                    }
                else if($db->createUser($Name, $ID, $Email, $Phone, $Password))
                    {
                        header("Location: Login.php");
                        exit();
                    }
                else{
                     $IDError = "Failed for Registration";
                }
            }
    }
?>
