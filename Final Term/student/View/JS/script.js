function collect_data()
{
    let Name = validName();
    let Email = validateEmail();
    let Phone = validatePhone();
    let Department = validateDepartment();
    let CGPA = validateCGPA();
    let Year = validateYear();
    let Skills = validateSkills();
    let LinkedIn = validateLinkedIn();
    let Bio = validateBio();

    if(Name && Email && Phone && Department && CGPA && Year && Skills && LinkedIn && Bio)
    {
        return true;
    }

    return false;
}

function validName()
{
    let Name = document.getElementById("FullName").value.trim();
    let Error = document.getElementById("NameError");
    let RegularExpression = /^[A-Za-z][A-Za-z .'-]*$/;

    if(Name === "")
    {
        Error.textContent = "* Please enter your full name.";
        return false;
    }
    else if(Name.length < 6 || !RegularExpression.test(Name))
    {
        Error.textContent = "Name must contain at least 6 letters and valid characters.";
        return false;
    }
    else if(Name.length > 20 || !RegularExpression.test(Name))
    {
        Error.textContent = "Name must be less than 20 letters and valid characters.";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}

function validateEmail()
{
    let Email = document.getElementById("Email").value.trim();
    let Error = document.getElementById("EmailError");
    let RegularExpression = /^[^\s@]+@student\.aiub\.edu$/i;

    if(Email === "")
    {
        Error.textContent = "* Please enter your email.";
        return false;
    }
    else if(!RegularExpression.test(Email))
    {
        Error.textContent = "Enter a valid AIUB student email address.";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}

function validatePhone()
{
    let Phone = document.getElementById("Phone").value.trim();
    let Error = document.getElementById("PhoneError");
    let RegularExpression = /^01[3-9][0-9]{8}$/;

    if(Phone === "")
    {
        Error.textContent = "* Please enter your phone number.";
        return false;
    }
    else if(!RegularExpression.test(Phone))
    {
        Error.textContent = "Enter a valid 11-digit Bangladeshi mobile number.";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}

function validateDepartment()
{
    let Department = document.getElementById("Department").value;
    let Error = document.getElementById("DepartmentError");

    if(Department === "")
    {
        Error.textContent = "Please select your department.";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}

function validateCGPA()
{
    let CGPA = document.getElementById("CGPA").value.trim();
    let Error = document.getElementById("CGPAError");
    let RegularExpression = /^[0-4](\.\d{1,2})?$/;

    if(CGPA === "")
    {
        Error.textContent = "* Please enter your CGPA.";
        return false;
    }
    else if(!RegularExpression.test(CGPA) || Number(CGPA) < 0 || Number(CGPA) > 4)
    {
        Error.textContent = "CGPA must be between 0.00 and 4.00 (maximum 2 decimal places).";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}

function validateYear()
{
    let Year = document.getElementById("GraduationYear").value.trim();
    let Error = document.getElementById("YearError");
    let CurrentYear = new Date().getFullYear();

    if(Year === "")
    {
        Error.textContent = "* Please enter your graduation year.";
        return false;
    }
    else if(!/^[0-9]{4}$/.test(Year) || Number(Year) < CurrentYear || Number(Year) > CurrentYear + 10)
    {
        Error.textContent = "Enter a valid graduation year between " + CurrentYear + " and " + (CurrentYear + 10) + ".";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}

function validateSkills()
{
    let Skills = document.getElementById("Skills").value.trim();
    let Error = document.getElementById("SkillsError");

    if(Skills === "")
    {
        Error.textContent = "* Please enter at least one skill.";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}

function validateLinkedIn()
{
    let LinkedIn = document.getElementById("LinkedIn").value.trim();
    let Error = document.getElementById("LinkedInError");
    let RegularExpression = /^https:\/\/(www\.)?linkedin\.com\/in\/[A-Za-z0-9_-]+\/?$/i;

    if(LinkedIn === "")
    {
        Error.textContent = "";
        return true;
    }
    else if(!RegularExpression.test(LinkedIn))
    {
        Error.textContent = "Enter a valid LinkedIn profile URL.";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}

function validateBio()
{
    let Bio = document.getElementById("Bio").value;
    let Error = document.getElementById("BioError");

    if(Bio.length > 200)
    {
        Error.textContent = "Bio cannot contain more than 200 characters.";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}


function updateBioCounter()
{
    let Bio = document.getElementById("Bio");
    let Counter = document.getElementById("BioCounter");

    if(Bio !== null && Counter !== null)
    {
        Counter.textContent = Bio.value.length + "/200";
    }
}


function cancelEdit()
{
    window.location.href = "profile.php";
}

document.addEventListener("DOMContentLoaded", function()
{
    if(document.getElementById("FullName") !== null)
    {
        updateBioCounter();

        document.getElementById("Bio").addEventListener("input", updateBioCounter);
    }
});


function searchAlumni()
{
    let search = document.getElementById("alumniSearch").value;
    let response = document.getElementById("alumniList");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Error " + this.responseText;
        }
    }
    xhttp.open("POST", "alumni.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("searchAlumni=1&search="+encodeURIComponent(search));
}