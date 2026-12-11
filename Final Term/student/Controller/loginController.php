<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(!empty($_SESSION["loged_in"]))
    {
        header("Location: Dashboard.php");
        exit();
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


$ID = "";
$Password = "";
$IDError = "";
$PasswordError = "";

$Remember = false;
$Message = "";

if(isset($_COOKIE["remember_ID"]))
    {
        $ID = $_COOKIE["remember_ID"];
        $Remember = true;
    }



if(($_SERVER["REQUEST_METHOD"] ?? "") === "POST")
    {
        $ID = trim($_POST["ID"] ?? "");
        $Password = $_POST["Password"] ?? "";

        $IDError = validateID($ID);
        $PasswordError = validatePassword($Password);

        $Remember = isset($_POST["Remember"]);

        if($IDError == "" && $PasswordError == "")
        {
            $db = new database();
            $student = $db->loginUser($ID, $Password);


            if($student)
            {
                session_regenerate_id(true);
                $_SESSION["loged_in"] = true;
                $_SESSION["ID"] = $ID;
                $Message = "Loged In Success";

                if($Remember)
                    {
                        setcookie("remember_ID", $ID, time() + 3600, "/");
                    }
                else
                    {
                        setcookie("remember_ID", "", time() - 3600, "/");
                    }


                header("Location: dashboard.php");
                exit();
            }
            else
            {
                $Message = "Invalid ID or Password";
            }
        }
    }

?>