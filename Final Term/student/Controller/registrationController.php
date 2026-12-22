<?php
require_once __DIR__ ."/../Model/db.php";
session_start();

if(!empty($_SESSION["loged_in"]))
    {
        header("Location: dashboard.php");
        exit();
    }

function validateName(string $Name): string
{
    if($Name == "")
        {
            return "* Please enter your full name.";
        }
    if(strlen($Name) < 6 || !preg_match("/^[A-Za-z][A-Za-z .'-]*$/", $Name))
        {
            return "Name must contain at least 6 letters and valid characters.";
        }
    if(strlen($Name) > 20)
        {
            return "Name must be less than 20 letters and valid characters.";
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

function validateEmail(string $Email): string
{
    if($Email == "")
        {
            return "* Please enter your email.";
        }
    if(!preg_match("/^[^\s@]+@student\.aiub\.edu$/i", $Email))
        {
            return "Enter a valid AIUB student email address.";
        }
    return "";
}

function validatePhone(string $Phone): string
{
    if($Phone == "")
        {
            return "* Please enter your phone number.";
        }
    if(!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
        {
            return "Enter a valid 11-digit Bangladeshi mobile number.";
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
                else if($db->emailExist($Email))
                    {
                        $EmailError = "Email Already Exists";
                    }
                else if($db->createUser($Name, $ID, $Email, $Phone, $Password))
                    {
                        header("Location: login.php");
                        exit();
                    }
                else{
                     $IDError = "Failed for Registration";
                }
            }
    }
?>
