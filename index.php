<?php

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = $_POST["course"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $address = trim($_POST["address"]);

    if (
        empty($full_name) ||
        empty($email) ||
        empty($phone) ||
        empty($course) ||
        empty($gender) ||
        empty($dob) ||
        empty($address)
    ) {

        $message = "Please fill all the fields.";

    } else {

        $sql = "INSERT INTO students
                (full_name, email, phone, course, gender, dob, address)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssssss",
            $full_name,
            $email,
            $phone,
            $course,
            $gender,
            $dob,
            $address
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: students.php?success=1");
            exit();

        } else {

            $message = "Something went wrong. Please try again.";
        }

        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Student Registration</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Navbar -->

    <nav class="navbar navbar-dark bg-primary">

        <div class="container">

            <a class="navbar-brand fw-bold" href="index.php">
                StudentHub
            </a>

            <a
                href="students.php"
                class="btn btn-light btn-sm">

                View Students

            </a>

        </div>

    </nav>


    <!-- Main -->

    <main class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-9">

                <div class="registration-card">

                    <div class="form-header">

                        <div class="form-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>

                        <div>
                            <h2>Student Registration</h2>

                            <p>
                                Enter student information below
                            </p>
                        </div>

                    </div>


                    <?php if (!empty($message)): ?>

                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($message); ?>
                        </div>

                    <?php endif; ?>


                    <form
                        id="registrationForm"
                        method="POST"
                        action="index.php">

                        <!-- Personal Information -->

                        <h5 class="form-section-title">
                            Personal Information
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="full_name"
                                    id="full_name"
                                    class="form-control"
                                    placeholder="Enter full name">

                                <small
                                    class="error"
                                    id="nameError">
                                </small>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control"
                                    placeholder="example@email.com">

                                <small
                                    class="error"
                                    id="emailError">
                                </small>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Phone Number
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    id="phone"
                                    class="form-control"
                                    maxlength="10"
                                    placeholder="10 digit number">

                                <small
                                    class="error"
                                    id="phoneError">
                                </small>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Date of Birth
                                </label>

                                <input
                                    type="date"
                                    name="dob"
                                    class="form-control"
                                    required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Gender
                                </label>

                                <select
                                    name="gender"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Select Gender
                                    </option>

                                    <option value="Male">
                                        Male
                                    </option>

                                    <option value="Female">
                                        Female
                                    </option>

                                    <option value="Other">
                                        Other
                                    </option>

                                </select>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Course
                                </label>

                                <select
                                    name="course"
                                    class="form-select"
                                    required>

                                    <option value="">
                                        Select Course
                                    </option>

                                    <option value="BCA">
                                        BCA
                                    </option>

                                    <option value="B.Tech">
                                        B.Tech
                                    </option>

                                    <option value="BBA">
                                        BBA
                                    </option>

                                    <option value="MCA">
                                        MCA
                                    </option>

                                    <option value="MBA">
                                        MBA
                                    </option>

                                </select>

                            </div>


                            <div class="col-12">

                                <label class="form-label">
                                    Address
                                </label>

                                <textarea
                                    name="address"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Enter complete address"
                                    required></textarea>

                            </div>

                        </div>


                        <div class="form-footer">

                            <button
                                type="reset"
                                class="btn btn-outline-secondary">

                                Reset

                            </button>

                            <button
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-person-check"></i>

                                Register Student

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </main>


    <script src="script.js"></script>

</body>

</html>