// Initialize AOS
AOS.init({
    duration: 1000,
    once: true,
    offset: 100,
});

// Diagnosa Form Logic
let currentStep = 1;
const totalSteps = 4;
const userSelections = {};

function updateProgressBar() {
    const progress = (currentStep / totalSteps) * 100;
    document.getElementById("progressBar").style.width = `${progress}%`;
}

function nextStep(step) {
    // Save selections for current step
    const selectedOptions = document.querySelectorAll(
        `#step${currentStep} .symptom-option.selected`
    );
    if (selectedOptions.length > 0) {
        userSelections[`step${currentStep}`] = Array.from(selectedOptions).map(
            (option) => option.getAttribute("data-value")
        );
    }

    // Hide current step
    document.getElementById(`step${currentStep}`).classList.remove("active");

    // Show next step
    currentStep = step;
    document.getElementById(`step${currentStep}`).classList.add("active");

    // Update progress bar
    updateProgressBar();

    // Scroll to top of diagnosa card
    document
        .querySelector(".diagnosa-card")
        .scrollIntoView({ behavior: "smooth", block: "start" });
}

function prevStep(step) {
    // Hide current step
    document.getElementById(`step${currentStep}`).classList.remove("active");

    // Show previous step
    currentStep = step;
    document.getElementById(`step${currentStep}`).classList.add("active");

    // Update progress bar
    updateProgressBar();

    // Scroll to top of diagnosa card
    document
        .querySelector(".diagnosa-card")
        .scrollIntoView({ behavior: "smooth", block: "start" });
}

function restartDiagnosa() {
    // Reset to step 1
    document.getElementById(`step${currentStep}`).classList.remove("active");
    currentStep = 1;
    document.getElementById(`step${currentStep}`).classList.add("active");

    // Reset progress bar
    updateProgressBar();

    // Clear selections
    document.querySelectorAll(".symptom-option.selected").forEach((option) => {
        option.classList.remove("selected");
    });

    // Clear user selections
    for (let key in userSelections) {
        delete userSelections[key];
    }

    // Scroll to top of diagnosa card
    document
        .querySelector(".diagnosa-card")
        .scrollIntoView({ behavior: "smooth", block: "start" });
}

// Add click event to symptom options
document.addEventListener("DOMContentLoaded", function () {
    const symptomOptions = document.querySelectorAll(".symptom-option");
    symptomOptions.forEach((option) => {
        option.addEventListener("click", function () {
            // For single selection steps
            if (this.parentElement.parentElement.classList.contains("row")) {
                const siblings =
                    this.parentElement.parentElement.querySelectorAll(
                        ".symptom-option"
                    );
                siblings.forEach((sibling) =>
                    sibling.classList.remove("selected")
                );
            }

            this.classList.toggle("selected");
        });
    });
});

// Navbar active state management
document.addEventListener("DOMContentLoaded", function () {
    const sections = document.querySelectorAll("section[id]");
    const navLinks = document.querySelectorAll(".nav-link");

    function changeActiveNavLink() {
        let currentSection = "";

        sections.forEach((section) => {
            const sectionTop = section.offsetTop - 100;
            const sectionHeight = section.clientHeight;

            if (
                window.scrollY >= sectionTop &&
                window.scrollY < sectionTop + sectionHeight
            ) {
                currentSection = section.getAttribute("id");
            }
        });

        navLinks.forEach((link) => {
            link.classList.remove("active");
            if (link.getAttribute("href") === `#${currentSection}`) {
                link.classList.add("active");
            }
        });
    }

    window.addEventListener("scroll", changeActiveNavLink);

    // Initialize active state on page load
    changeActiveNavLink();
});
