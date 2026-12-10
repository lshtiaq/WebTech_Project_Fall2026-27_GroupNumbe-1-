function updateBioCounter()
{
    const Bio = document.getElementById("Bio");
    const Counter = document.getElementById("BioCounter");

    if (Bio && Counter) {
        Counter.textContent = Bio.value.length + "/200";
    }
}

document.addEventListener("DOMContentLoaded", function () {
    const Bio = document.getElementById("Bio");

    if (Bio) {
        updateBioCounter();
        Bio.addEventListener("input", updateBioCounter);
    }
});
