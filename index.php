
<?php
$message = "";
$registrationId = "";

// Available courses and specializations
$courses = [
    "BE" => [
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

    "BSc" => [
        "Physics",
        "Chemistry",
        "Mathematics",
        "Computer Science",
        "Biotechnology",
        "Botany",
        "Zoology",
        "Microbiology"
    ],

    "MBA" => [
        "Finance",
        "Marketing",
        "Human Resource Management",
        "Business Analytics",
        "Operations Management",
        "International Business"
    ],

    "BCA" => [
        "General",
        "Cloud Computing",
        "Data Science",
        "Artificial Intelligence"
    ],

    "BCom" => [
        "General",
        "Accounting and Finance",
        "Banking and Insurance",
        "Computer Applications"
    ]
];

// Process registration
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $course = trim($_POST["course"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $address = trim($_POST["address"] ?? "");

    // Validate form details
    if (
        $name == "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone) ||
        $dob == "" ||
        !in_array($gender, ["Male", "Female", "Other"], true) ||
        !isset($courses[$course]) ||
        !in_array($specialization, $courses[$course], true) ||
        $address == ""
    ) {

        $message = "Please enter valid details in all fields.";

    } else {

        $folder = __DIR__ . "/data";

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $file = $folder . "/registrations.json";

        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        $registrations = json_decode(
            file_get_contents($file),
            true
        );

        if (!is_array($registrations)) {
            $registrations = [];
        }

        // Generate registration ID
        $registrationId = "CC" . date("Ymd") . rand(100, 999);

        // Student information
        $student = [
            "registration_id" => $registrationId,
            "name" => $name,
            "email" => $email,
            "phone" => $phone,
            "date_of_birth" => $dob,
            "gender" => $gender,
            "course" => $course,
            "specialization" => $specialization,
            "address" => $address,
            "registered_on" => date("Y-m-d H:i:s")
        ];

        $registrations[] = $student;

        // Save information in JSON file
        $saved = file_put_contents(
            $file,
            json_encode($registrations, JSON_PRETTY_PRINT),
            LOCK_EX
        );

        if ($saved !== false) {

            $message = "Registration successful!";

        } else {

            $message = "Unable to save your details. Please try again.";
            $registrationId = "";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusConnect - Student Registration</title>

    <link rel="stylesheet" href="style.css">

    <script defer src="script.js"></script>

</head>

<body>

    <div class="main-container">

        <!-- Header -->
        <header class="header">

            <h2>Campus<span>Connect</span></h2>

            <p>Smart Student Registration Portal</p>

        </header>

        <div class="form-card">

            <?php if ($message != "") { ?>

                <!-- Registration Result -->

                <div class="result">

                    <h2>
                        <?php echo htmlspecialchars($message); ?>
                    </h2>

                    <?php if ($registrationId != "") { ?>

                        <p>Your Registration ID:</p>

                        <h3>
                            <?php echo htmlspecialchars($registrationId); ?>
                        </h3>

                        <p>
                            Thank you for registering with CampusConnect!
                        </p>

                    <?php } ?>

                </div>

                <a href="index.php" class="home-link">
                    Register Another Student
                </a>

            <?php } else { ?>

                <!-- Registration Form -->

                <h1>Student Registration</h1>

                <p class="subtitle">
                    Complete the following steps to register
                </p>

                <!-- Progress Bar -->

                <div class="progress">

                    <div id="progressBar"></div>

                </div>

                <!-- Step Labels -->

                <div class="steps">

                    <span class="active">1. Personal</span>

                    <span>2. Academic</span>

                    <span>3. Contact</span>

                </div>

                <form method="POST" id="registrationForm">

                    <!-- Step 1: Personal Details -->

                    <div class="form-step active">

                        <h2>Personal Details</h2>

                        <label>Full Name</label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Enter your full name"
                            required
                        >

                        <label>Email Address</label>

                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >

                        <label>Date of Birth</label>

                        <input
                            type="date"
                            name="dob"
                            required
                        >

                        <label>Gender</label>

                        <select name="gender" required>

                            <option value="">Select Gender</option>

                            <option value="Male">Male</option>

                            <option value="Female">Female</option>

                            <option value="Other">Other</option>

                        </select>

                    </div>

                    <!-- Step 2: Academic Details -->

                    <div class="form-step">

                        <h2>Academic Details</h2>

                        <label>Select Main Course</label>

                        <select name="course" id="course" required>

                            <option value="">Choose your course</option>

                            <option value="BE">B.E.</option>

                            <option value="BSc">B.Sc.</option>

                            <option value="MBA">MBA</option>

                            <option value="BCA">BCA</option>

                            <option value="BCom">B.Com.</option>

                        </select>

                        <label>Select Specialization</label>

                        <select
                            name="specialization"
                            id="specialization"
                            required
                            disabled
                        >

                            <option value="">
                                First select a course
                            </option>

                        </select>

                        <label>Mobile Number</label>

                        <input
                            type="tel"
                            name="phone"
                            placeholder="Enter 10 digit mobile number"
                            pattern="[0-9]{10}"
                            maxlength="10"
                            required
                        >

                        <p class="hint">
                            Select your course and specialization.
                        </p>

                    </div>

                    <!-- Step 3: Contact Details -->

                    <div class="form-step">

                        <h2>Contact Details</h2>

                        <label>Address</label>

                        <textarea
                            name="address"
                            rows="5"
                            placeholder="Enter your full address"
                            required
                        ></textarea>

                        <p class="hint">
                            Please review your details before submitting.
                        </p>

                    </div>

                    <!-- Navigation Buttons -->

                    <div class="buttons">

                        <button
                            type="button"
                            id="prevBtn"
                            class="back-btn"
                        >
                            Previous
                        </button>

                        <button
                            type="button"
                            id="nextBtn"
                            class="next-btn"
                        >
                            Next Step
                        </button>

                        <button
                            type="submit"
                            id="submitBtn"
                            class="submit-btn"
                        >
                            Submit Registration
                        </button>

                    </div>

                </form>

            <?php } ?>

        </div>

        <!-- Footer -->

        <footer>

            © 2026 CampusConnect | Student Registration Portal

        </footer>

    </div>

</body>

</html>
