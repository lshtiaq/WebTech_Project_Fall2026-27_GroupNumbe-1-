
function collect_data()
{
    let validname = collect_name();
    let validemail = validateEmail();
    let validphone = validatePhone();
    let validbirthdate = validateBirthDate();
    let validalumniid = validateAlumniID();
    let validdepartment = validDepartment();
    let validdegree = validDegree();
    let validgraduationyear = validateGraduationYear();
    let validemployment = validateEmploymentStatus();
    let validlinkedin = validateLinkedIn();
    let validpassword = validatePassword();
    let validconfirm = validateConfirmPassword();
    let validterms = validateTerms();

    return validname && validemail && validphone && validbirthdate && validalumniid &&
        validdepartment && validdegree && validgraduationyear && validemployment &&
        validlinkedin && validpassword && validconfirm && validterms;
}

function collect_name()
{
    let PName = document.getElementById("full_name").value.trim();
    let PError = document.getElementById("FullNameError");

    if (PName === "") {
        PError.innerHTML = "Full name is required";
        return false;
    }
    if (!/^[a-zA-Z][a-zA-Z .]{2,49}$/.test(PName)) {
        PError.innerHTML = "Name must contain 3-50 letters, spaces or dots";
        return false;
    }
    PError.innerHTML = "";
    return true;
}

function validateEmail()
{
    let Email = document.getElementById("email").value.trim();
    let Error = document.getElementById("EmailError");
    let Expression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (Email === "") {
        Error.innerHTML = "Email address is required";
        return false;
    }
    if (!Expression.test(Email)) {
        Error.innerHTML = "Please enter a valid email address";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validatePhone()
{
    let Phone = document.getElementById("phone").value.trim();
    let Error = document.getElementById("PhoneError");
    let Expression = /^(?:\+88|88)?01[3-9]\d{8}$/;

    if (Phone === "") {
        Error.innerHTML = "Phone number is required";
        return false;
    }
    if (!Expression.test(Phone)) {
        Error.innerHTML = "Enter a valid Bangladeshi number (e.g. 01712345678)";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateBirthDate()
{
    let BirthDate = document.getElementById("birth_date").value;
    let Error = document.getElementById("BirthDateError");
    let Today = new Date();
    let TodayText = Today.getFullYear() + "-" + String(Today.getMonth() + 1).padStart(2, "0") + "-" + String(Today.getDate()).padStart(2, "0");

    if (BirthDate === "") {
        Error.innerHTML = "Date of birth is required";
        return false;
    }
    if (BirthDate > TodayText) {
        Error.innerHTML = "Date of birth cannot be in the future";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateAlumniID()
{
    let AlumniID = document.getElementById("alumni_id").value.trim();
    let Error = document.getElementById("AlumniIDError");

    if (AlumniID === "") {
        Error.innerHTML = "Alumni ID is required";
        return false;
    }
    if (!/^\d{2}-\d{5}-\d$/.test(AlumniID)) {
        Error.innerHTML = "Enter a valid AIUB ID (e.g. 19-12345-1)";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validDepartment()
{
    let Department = document.getElementById("department").value;
    let Error = document.getElementById("DepartmentError");

    if (Department === "") {
        Error.innerHTML = "Please select your department";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validDegree()
{
    let Degree = document.getElementById("degree").value;
    let Error = document.getElementById("DegreeError");

    if (Degree === "") {
        Error.innerHTML = "Please select your degree";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateGraduationYear()
{
    let GraduationYear = document.getElementById("graduation_year").value.trim();
    let Error = document.getElementById("GraduationYearError");
    let Year = Number(GraduationYear);

    if (GraduationYear === "") {
        Error.innerHTML = "Graduation year is required";
        return false;
    }
    if (!Number.isInteger(Year) || Year < 2000 || Year > 2035) {
        Error.innerHTML = "Graduation year must be between 2000 and 2035";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateEmploymentStatus()
{
    let EmploymentStatus = document.getElementById("employment_status").value;
    let Error = document.getElementById("EmploymentStatusError");

    if (EmploymentStatus === "") {
        Error.innerHTML = "Please select your employment status";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateLinkedIn()
{
    let LinkedIn = document.getElementById("linkedin_url").value.trim();
    let Error = document.getElementById("LinkedInURLError");

    if (LinkedIn === "") {
        Error.innerHTML = "";
        return true;
    }
    if (!/^https?:\/\/(www\.)?linkedin\.com\/.+/i.test(LinkedIn)) {
        Error.innerHTML = "Enter a valid LinkedIn URL";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validatePassword()
{
    let Password = document.getElementById("password").value;
    let Error = document.getElementById("PasswordError");
    let Expression = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

    if (Password === "") {
        Error.innerHTML = "Password is required";
        return false;
    }
    if (Password.length < 8) {
        Error.innerHTML = "Password must be at least 8 characters";
        return false;
    }
    if (!Expression.test(Password)) {
        Error.innerHTML = "Use uppercase, lowercase, number and special character";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateConfirmPassword()
{
    let Password = document.getElementById("password").value;
    let ConfirmPassword = document.getElementById("confirm_password").value;
    let Error = document.getElementById("ConfirmPasswordError");

    if (ConfirmPassword === "") {
        Error.innerHTML = "Please confirm your password";
        return false;
    }
    if (Password !== ConfirmPassword) {
        Error.innerHTML = "Passwords do not match";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateTerms()
{
    let Terms = document.getElementById("terms").checked;
    let Error = document.getElementById("TermsError");

    if (!Terms) {
        Error.innerHTML = "You must agree to the terms and conditions";
        return false;
    }
    Error.innerHTML = "";
    return true;
}


function login_data()
{
    let validemail = validateLoginEmail();
    let validpassword = validateLoginPassword();
    return validemail && validpassword;
}

function validateLoginEmail()
{
    let Email = document.getElementById("email").value.trim();
    let Error = document.getElementById("EmailError");
    let Expression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (Email === "") {
        Error.innerHTML = "Email address is required";
        return false;
    }
    if (!Expression.test(Email)) {
        Error.innerHTML = "Please enter a valid email address";
        return false;
    }
    Error.innerHTML = "";
    return true;
}

function validateLoginPassword()
{
    let Password = document.getElementById("password").value;
    let Error = document.getElementById("PasswordError");
    let Expression = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

    if (Password === "") {
        Error.innerHTML = "Password is required";
        return false;
    }
    if (Password.length < 8 || !Expression.test(Password)) {
        Error.innerHTML = "Enter a password that follows the password rules";
        return false;
    }
    Error.innerHTML = "";
    return true;
}


function CheckEmail()
{
    let email = document.getElementById("email").value;
    let response = document.getElementById("EmailError");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/RegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}

function CheckAlumniId()
{
    let alumniId = document.getElementById("alumni_id").value;
    let response = document.getElementById("AlumniIDError");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/RegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkAlumniId=1&alumni_id=" + encodeURIComponent(alumniId));
}


function escapeHtml(value)
{
    let text = value === null || value === undefined ? "" : String(value);
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

function renderSkillTags(skillsText, cssClass)
{
    if (!skillsText) {
        return "";
    }
    let parts = skillsText.split(",");
    let html = "";
    for (let i = 0; i < parts.length; i++) {
        let skill = parts[i].trim();
        if (skill !== "") {
            html += '<span class="' + cssClass + '">' + escapeHtml(skill) + "</span>";
        }
    }
    return html;
}


function filterAlumni()
{
    let search = document.getElementById("alumni-search").value;
    let department = document.getElementById("alumni-department").value;
    let graduationYear = document.getElementById("graduation-year").value;
    let industry = document.getElementById("alumni-industry").value;
    let grid = document.getElementById("alumniGrid");

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let data = JSON.parse(this.responseText);
            let items = data.items || [];
            if (items.length === 0) {
                grid.innerHTML = '<div class="empty-state">No alumni profiles match your filter.</div>';
                return;
            }
            let html = "";
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                let roleLine = (item.job_title || "Alumni Member") + (item.company_name ? " at " + item.company_name : "");
                let avatarHtml = item.profile_image
                    ? '<img class="avatar-img" src="../../' + escapeHtml(item.profile_image) + '" alt="' + escapeHtml(item.full_name) + '" />'
                    : '<span class="avatar-placeholder" role="img" aria-label="' + escapeHtml(item.full_name) + '">' + escapeHtml(item.initials) + "</span>";

                html += '<article class="student-card">' +
                    '<div class="student-head">' + avatarHtml +
                    '<div><h3>' + escapeHtml(item.full_name) + '</h3>' +
                    '<div class="student-meta">' + escapeHtml(roleLine) + '</div></div></div>' +
                    '<div class="student-meta">' + escapeHtml(item.department) + ' &bull; Class of ' + escapeHtml(item.graduation_year) + (item.location ? ' &bull; ' + escapeHtml(item.location) : '') + '</div>' +
                    '<div class="skill-group">' + renderSkillTags(item.skills, "skill-tag") + '</div>' +
                    '<div class="student-actions"><a class="btn btn-outline btn-sm" href="alumni-profile.php?id=' + encodeURIComponent(item.id) + '">View profile</a></div>' +
                    '</article>';
            }
            grid.innerHTML = html;
        }
    };
    xhttp.open("POST", "../../Controller/DirectoryController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send(
        "ajax_alumni_filter=1" +
        "&search=" + encodeURIComponent(search) +
        "&department=" + encodeURIComponent(department) +
        "&graduation_year=" + encodeURIComponent(graduationYear) +
        "&industry=" + encodeURIComponent(industry)
    );
}


function filterStudents()
{
    let searchEl = document.getElementById("student-search");
    let nameEl = document.getElementById("student-name");
    let idEl = document.getElementById("student-id");
    let deptEl = document.getElementById("department-filter");
    let skillsEl = document.getElementById("skills-filter");
    let grid = document.getElementById("studentGrid");
    if (!grid) {
        return;
    }

    let search = searchEl ? searchEl.value : "";
    let studentName = nameEl ? nameEl.value : "";
    let studentId = idEl ? idEl.value : "";
    let department = deptEl ? deptEl.value : "";
    let skills = skillsEl ? skillsEl.value : "";

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let data = null;
            try {
                data = JSON.parse(this.responseText);
            } catch (error) {
                return;
            }
            let items = data && data.items ? data.items : [];
            if (items.length === 0) {
                grid.innerHTML = '<div class="empty-state">No students match your filter.</div>';
                return;
            }
            let html = "";
            for (let i = 0; i < items.length; i++) {
                let item = items[i];
                let dept = item.department || "General";
                let gradYear = item.graduation_yr ? "Class of " + item.graduation_yr : "Current Student";
                let cgpa = item.cgpa ? "CGPA " + item.cgpa : "CGPA N/A";

                html += '<article class="student-card">' +
                    '<div class="student-header"><div class="student-head">' +
                    '<span class="avatar-placeholder" role="img" aria-label="' + escapeHtml(item.name) + '">' + escapeHtml(item.initials) + '</span>' +
                    '<div><h3>' + escapeHtml(item.name) + '</h3>' +
                    '<div class="student-meta">Student ID: ' + escapeHtml(item.student_id) + '</div></div></div></div>' +
                    '<div class="student-meta">' + escapeHtml(dept) + ' &bull; ' + escapeHtml(gradYear) + ' &bull; ' + escapeHtml(cgpa) + '</div>' +
                    '<div class="skill-group">' + renderSkillTags(item.skills, "skill-tag") + '</div>' +
                    '<div class="student-actions"><a class="btn btn-outline btn-sm" href="student-details.php?id=' + encodeURIComponent(item.id) + '">View profile</a></div>' +
                    '</article>';
            }
            grid.innerHTML = html;
        }
    };
    xhttp.open("POST", "../../Controller/DirectoryController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send(
        "ajax_student_filter=1" +
        "&search=" + encodeURIComponent(search) +
        "&student_name=" + encodeURIComponent(studentName) +
        "&student_id=" + encodeURIComponent(studentId) +
        "&department=" + encodeURIComponent(department) +
        "&skills=" + encodeURIComponent(skills)
    );
}


function filterJobs()
{
    let title = document.getElementById("job-title-search").value;
    let company = document.getElementById("company-search").value;
    let location = document.getElementById("location-filter").value;
    let jobType = document.getElementById("job-type-filter").value;
    let industry = document.getElementById("industry-filter").value;
    let grid = document.getElementById("jobsGrid");

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let data = JSON.parse(this.responseText);
            let items = data.items || [];
            if (items.length === 0) {
                grid.innerHTML = '<div class="empty-state">No job openings match your search.</div>';
                return;
            }
            let html = "";
            for (let i = 0; i < items.length; i++) {
                let job = items[i];
                let logoHtml = job.company_logo_path
                    ? '<img src="../../' + escapeHtml(job.company_logo_path) + '" alt="' + escapeHtml(job.company_name) + '" />'
                    : '<span class="company-logo ' + escapeHtml(job.company_logo_class || "company-logo--abc") + '">' + escapeHtml(job.company_short_code || "JOB") + "</span>";
                let badgeClass = (job.work_mode === "Remote") ? "badge--pending" : "badge--approved";
                let badgeText = (job.work_mode === "Remote") ? "Remote" : (job.job_type || "Full-time");

                html += '<article class="job-card">' +
                    '<div class="job-header"><div class="job-head">' + logoHtml +
                    '<div><h3>' + escapeHtml(job.job_title) + '</h3>' +
                    '<div class="job-meta">' + escapeHtml(job.company_name) + ' &bull; ' + escapeHtml(job.work_location) + '</div></div></div>' +
                    '<span class="badge ' + badgeClass + '">' + escapeHtml(badgeText) + '</span></div>' +
                    '<div class="detail-list">' +
                    '<div><strong>Salary:</strong> ' + escapeHtml(job.salary_range || "Negotiable") + '</div>' +
                    '<div><strong>Deadline:</strong> ' + escapeHtml(job.application_deadline) + '</div>' +
                    '<div><strong>Experience:</strong> ' + escapeHtml(job.experience_level || "Not specified") + '</div></div>' +
                    '<div class="tag-group">' + renderSkillTags(job.required_skills, "tag") + '</div>' +
                    '<div class="job-actions">' +
                    '<a class="btn btn-outline btn-sm" href="job-details.php?id=' + encodeURIComponent(job.id) + '">View details</a>' +
                    '<a class="btn btn-primary btn-sm" href="apply-job.php?job_id=' + encodeURIComponent(job.id) + '">Apply now</a>' +
                    '</div></article>';
            }
            grid.innerHTML = html;
        }
    };
    xhttp.open("POST", "../../Controller/JobController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send(
        "ajax_job_filter=1" +
        "&title=" + encodeURIComponent(title) +
        "&company=" + encodeURIComponent(company) +
        "&location=" + encodeURIComponent(location) +
        "&job_type=" + encodeURIComponent(jobType) +
        "&industry=" + encodeURIComponent(industry)
    );
}


function filterManagedJobs()
{
    let status = document.getElementById("status-filter").value;
    let tbody = document.getElementById("managedJobsBody");

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let data = JSON.parse(this.responseText);
            let items = data.items || [];
            if (items.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7">No job posts found for this status.</td></tr>';
                return;
            }
            let html = "";
            for (let i = 0; i < items.length; i++) {
                let job = items[i];
                html += '<tr>' +
                    '<td>' + escapeHtml(job.job_title) + '</td>' +
                    '<td>' + escapeHtml(job.company_name) + '</td>' +
                    '<td>' + escapeHtml(job.posted_date_fmt) + '</td>' +
                    '<td>' + escapeHtml(job.deadline_fmt) + '</td>' +
                    '<td>' + escapeHtml(job.vacancies) + '</td>' +
                    '<td><span class="badge ' + escapeHtml(job.badge_class) + '">' + escapeHtml(job.status) + '</span></td>' +
                    '<td class="inline-actions">' +
                    '<a class="btn btn-secondary btn-sm" href="job-details.php?id=' + encodeURIComponent(job.id) + '">View</a>' +
                    '<a class="btn btn-outline btn-sm" href="post-job.php?edit=' + encodeURIComponent(job.id) + '">Edit</a>' +
                    '</td></tr>';
            }
            tbody.innerHTML = html;
        }
    };
    xhttp.open("POST", "../../Controller/JobController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("ajax_manage_jobs=1&status=" + encodeURIComponent(status));
}


function toggleCompanyDetails(companyId)
{
    let box = document.getElementById("company-details-" + companyId);
    if (box) {
        box.classList.toggle("is-open");
    }
}
