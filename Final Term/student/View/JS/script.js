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


function escapeAlumniHtml(Value)
{
    let Text = Value === null || Value === undefined ? "" : String(Value);

    return Text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

function buildAlumniCard(Alumni)
{
    let Html = '<div class="alumni-card">';

    Html += '<div class="alumni-card-top">';
    Html += '<div class="alumni-avatar"><img src="../Assets/user-icon.png" alt="User Icon" /></div>';
    Html += '<div class="alumni-identity">';
    Html += "<h3>" + escapeAlumniHtml(Alumni.Name) + "</h3>";
    Html += '<p class="alumni-role">' + escapeAlumniHtml(Alumni.Headline) + "</p>";
    Html += "</div>";
    Html += "</div>";

    Html += '<p class="alumni-meta">' + escapeAlumniHtml(Alumni.Meta) + "</p>";

    if(Alumni.Location !== "")
    {
        Html += '<p class="alumni-location">' + escapeAlumniHtml(Alumni.Location) + "</p>";
    }

    if(Alumni.Skills.length > 0)
    {
        Html += '<div class="alumni-skills">';

        for(let Index = 0; Index < Alumni.Skills.length; Index++)
        {
            Html += '<span class="alumni-skill">' + escapeAlumniHtml(Alumni.Skills[Index]) + "</span>";
        }

        Html += "</div>";
    }

    if(Alumni.Bio !== "")
    {
        Html += '<p class="alumni-bio">' + escapeAlumniHtml(Alumni.Bio) + "</p>";
    }

    if(Alumni.LinkedInValid)
    {
        Html += '<div class="alumni-actions">';
        Html += '<a class="linkedin-button" href="' + escapeAlumniHtml(Alumni.LinkedIn) + '" target="_blank" rel="noopener noreferrer">LinkedIn</a>';
        Html += "</div>";
    }

    Html += "</div>";

    return Html;
}

let AlumniSearchRequest = null;

function searchAlumni()
{
    let SearchInput = document.getElementById("alumniSearch");
    let AlumniList = document.getElementById("alumniList");

    if(SearchInput === null || AlumniList === null)
    {
        return;
    }

    let Search = SearchInput.value.trim();

    if(AlumniSearchRequest !== null)
    {
        AlumniSearchRequest.abort();
    }

    let xhttp = new XMLHttpRequest();
    AlumniSearchRequest = xhttp;

    xhttp.onreadystatechange = function()
    {
        if(xhttp.readyState == 4 && xhttp.status == 200)
        {
            let Data = null;
            try
            {
                Data = JSON.parse(xhttp.responseText);
            }
            catch(Error)
            {
                return;
            }

            let Items = Data && Data.items ? Data.items : [];

            if(Items.length === 0)
            {
                AlumniList.innerHTML = '<p class="empty-message">No alumni found matching "' + escapeAlumniHtml(Search) + '".</p>';
                return;
            }

            let Html = "";

            for(let Index = 0; Index < Items.length; Index++)
            {
                Html += buildAlumniCard(Items[Index]);
            }

            AlumniList.innerHTML = Html;
        }
    };

    xhttp.open("POST", "../../Controller/alumniController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("searchAlumni=1&search=" + encodeURIComponent(Search));
}