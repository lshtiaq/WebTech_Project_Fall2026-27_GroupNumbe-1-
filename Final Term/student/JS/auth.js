// document.addEventListener("DOMContentLoaded", function()
// {
//     let PasswordButtons = document.querySelectorAll(".password-toggle");

//     for(let i = 0; i < PasswordButtons.length; i++)
//     {
//         PasswordButtons[i].addEventListener("click", function()
//         {
//             let PasswordField = document.getElementById(this.dataset.target);

//             if(PasswordField.type === "password")
//             {
//                 PasswordField.type = "text";
//                 this.textContent = "Hide";
//                 this.setAttribute("aria-label", "Hide password");
//             }
//             else
//             {
//                 PasswordField.type = "password";
//                 this.textContent = "Show";
//                 this.setAttribute("aria-label", "Show password");
//             }
//         });
//     }

//     let LoginForm = document.getElementById("loginForm");

//     if(LoginForm !== null)
//     {
//         LoginForm.addEventListener("submit", function(event)
//         {
//             event.preventDefault();

//             let StudentID = document.getElementById("loginStudentID").value.trim();
//             let Password = document.getElementById("loginPassword").value;
//             let Message = document.getElementById("loginMessage");

//             document.getElementById("loginStudentIDError").textContent = "";
//             document.getElementById("loginPasswordError").textContent = "";
//             Message.textContent = "";

//             let IsValid = true;

//             if(StudentID === "")
//             {
//                 document.getElementById("loginStudentIDError").textContent = "Please enter your Student ID.";
//                 IsValid = false;
//             }

//             if(Password === "")
//             {
//                 document.getElementById("loginPasswordError").textContent = "Please enter your password.";
//                 IsValid = false;
//             }

//             if(IsValid)
//             {
//                 Message.textContent = "Frontend design is ready. Login authentication will be connected with the backend later.";
//             }
//         });
//     }

//     let RegisterForm = document.getElementById("registerForm");

//     if(RegisterForm !== null)
//     {
//         RegisterForm.addEventListener("submit", function(event)
//         {
//             event.preventDefault();

//             let FullName = document.getElementById("registerFullName").value.trim();
//             let StudentID = document.getElementById("registerStudentID").value.trim();
//             let Email = document.getElementById("registerEmail").value.trim();
//             let Phone = document.getElementById("registerPhone").value.trim();
//             let Password = document.getElementById("registerPassword").value;
//             let ConfirmPassword = document.getElementById("confirmPassword").value;

//             let NameError = document.getElementById("registerNameError");
//             let StudentIDError = document.getElementById("registerStudentIDError");
//             let EmailError = document.getElementById("registerEmailError");
//             let PhoneError = document.getElementById("registerPhoneError");
//             let PasswordError = document.getElementById("registerPasswordError");
//             let ConfirmPasswordError = document.getElementById("confirmPasswordError");
//             let Message = document.getElementById("registerMessage");

//             NameError.textContent = "";
//             StudentIDError.textContent = "";
//             EmailError.textContent = "";
//             PhoneError.textContent = "";
//             PasswordError.textContent = "";
//             ConfirmPasswordError.textContent = "";
//             Message.textContent = "";

//             let IsValid = true;
//             let EmailPattern = /^[^\s@]+@student\.aiub\.edu$/i;
//             let PhonePattern = /^01[3-9][0-9]{8}$/;

//             if(FullName === "")
//             {
//                 NameError.textContent = "Please enter your full name.";
//                 IsValid = false;
//             }

//             if(StudentID === "")
//             {
//                 StudentIDError.textContent = "Please enter your Student ID.";
//                 IsValid = false;
//             }

//             if(Email === "")
//             {
//                 EmailError.textContent = "Please enter your AIUB student email.";
//                 IsValid = false;
//             }
//             else if(!EmailPattern.test(Email))
//             {
//                 EmailError.textContent = "Use a valid @student.aiub.edu email address.";
//                 IsValid = false;
//             }

//             if(Phone === "")
//             {
//                 PhoneError.textContent = "Please enter your phone number.";
//                 IsValid = false;
//             }
//             else if(!PhonePattern.test(Phone))
//             {
//                 PhoneError.textContent = "Enter a valid 11-digit Bangladeshi mobile number.";
//                 IsValid = false;
//             }

//             if(Password === "")
//             {
//                 PasswordError.textContent = "Please create a password.";
//                 IsValid = false;
//             }
//             else if(Password.length < 8)
//             {
//                 PasswordError.textContent = "Password must contain at least 8 characters.";
//                 IsValid = false;
//             }

//             if(ConfirmPassword === "")
//             {
//                 ConfirmPasswordError.textContent = "Please confirm your password.";
//                 IsValid = false;
//             }
//             else if(Password !== ConfirmPassword)
//             {
//                 ConfirmPasswordError.textContent = "Passwords do not match.";
//                 IsValid = false;
//             }

//             if(IsValid)
//             {
//                 Message.textContent = "All fields are valid. Account registration will be enabled after backend integration.";
//                 RegisterForm.reset();
//             }
//         });
//     }
// });
