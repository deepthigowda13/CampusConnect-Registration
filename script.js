
document.addEventListener("DOMContentLoaded", function () {

    let currentStep = 0;

    const steps = document.querySelectorAll(".form-step");
    const stepLabels = document.querySelectorAll(".steps span");

    const progressBar = document.getElementById("progressBar");

    const nextBtn = document.getElementById("nextBtn");
    const prevBtn = document.getElementById("prevBtn");
    const submitBtn = document.getElementById("submitBtn");

    // Course dropdown elements

    const courseSelect = document.getElementById("course");
    const specializationSelect =
        document.getElementById("specialization");

    // Course and specialization options

    const courseOptions = {

        BE: [
            "Computer Science and Engineering",
            "Information Science and Engineering",
            "Electronics and Communication Engineering",
            "Electrical and Electronics Engineering",
            "Mechanical Engineering",
            "Civil Engineering",
            "Artificial Intelligence and Data Science",
            "Computer Science and Engineering (AI & ML)",
            "Cyber Security"
        ],

        BSc: [
            "Physics",
            "Chemistry",
            "Mathematics",
            "Computer Science",
            "Biotechnology",
            "Botany",
            "Zoology",
            "Microbiology"
        ],

        MBA: [
            "Finance",
            "Marketing",
            "Human Resource Management",
            "Business Analytics",
            "Operations Management",
            "International Business"
        ],

        BCA: [
            "General",
            "Cloud Computing",
            "Data Science",
            "Artificial Intelligence"
        ],

        BCom: [
            "General",
            "Accounting and Finance",
            "Banking and Insurance",
            "Computer Applications"
        ]

    };

    // Change specialization based on selected course

    if (courseSelect && specializationSelect) {

        courseSelect.addEventListener("change", function () {

            const selectedCourse = courseSelect.value;

            specializationSelect.innerHTML =
                '<option value="">Select Specialization</option>';

            if (
                selectedCourse &&
                courseOptions[selectedCourse]
            ) {

                courseOptions[selectedCourse].forEach(function (item) {

                    const option = document.createElement("option");

                    option.value = item;
                    option.textContent = item;

                    specializationSelect.appendChild(option);

                });

                specializationSelect.disabled = false;

            } else {

                specializationSelect.disabled = true;

            }

        });

    }

    // Stop if registration form is not displayed

    if (!nextBtn) {
        return;
    }

    // Display current form step

    function showStep() {

        steps.forEach(function (step, index) {

            step.classList.toggle(
                "active",
                index === currentStep
            );

        });

        stepLabels.forEach(function (label, index) {

            label.classList.toggle(
                "active",
                index <= currentStep
            );

        });

        progressBar.style.width =
            ((currentStep + 1) / steps.length) * 100 + "%";

        prevBtn.style.display =
            currentStep === 0 ? "none" : "block";

        nextBtn.style.display =
            currentStep === steps.length - 1 ? "none" : "block";

        submitBtn.style.display =
            currentStep === steps.length - 1 ? "block" : "none";

    }

    // Next button

    nextBtn.addEventListener("click", function () {

        const inputs =
            steps[currentStep].querySelectorAll(
                "input, select, textarea"
            );

        for (let input of inputs) {

            if (!input.checkValidity()) {

                input.reportValidity();
                return;

            }

        }

        currentStep++;

        showStep();

    });

    // Previous button

    prevBtn.addEventListener("click", function () {

        if (currentStep > 0) {

            currentStep--;

            showStep();

        }

    });

    // Initialize form

    showStep();

});
