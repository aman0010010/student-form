<?php

include "db.php";

if (!isset($_GET["id"])) {
    header("Location: students.php");
    exit();
}

$id = intval($_GET["id"]);

$sql = "SELECT * FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$student = mysqli_fetch_assoc($result);

if (!$student) {
    header("Location: students.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = $_POST["course"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $address = trim($_POST["address"]);


    $updateSql = "UPDATE students SET
                    full_name = ?,
                    email = ?,
                    phone = ?,
                    course = ?,
                    gender = ?,
                    dob = ?,
                    address = ?
                  WHERE id = ?";


    $updateStmt = mysqli_prepare(
        $conn,
        $updateSql
    );


    mysqli_stmt_bind_param(
        $updateStmt,
        "sssssssi",
        $full_name,
        $email,
        $phone,
        $course,
        $gender,
        $dob,
        $address,
        $id
    );


    if (mysqli_stmt_execute($updateStmt)) {

        header("Location: students.php?updated=1");
        exit();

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

    <title>Edit Student</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <nav class="navbar navbar-dark bg-primary">

        <div class="container">

            <a
                href="students.php"
                class="navbar-brand fw-bold">

                StudentHub

            </a>

        </div>

    </nav>


    <main class="container py-5">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="registration-card">

                    <h2 class="mb-4">
                        Edit Student
                    </h2>


                    <form method="POST">

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="full_name"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($student['full_name']); ?>"
                                    required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($student['email']); ?>"
                                    required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Phone
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($student['phone']); ?>"
                                    required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Date of Birth
                                </label>

                                <input
                                    type="date"
                                    name="dob"
                                    class="form-control"
                                    value="<?php echo $student['dob']; ?>"
                                    required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Course
                                </label>

                                <select
                                    name="course"
                                    class="form-select"
                                    required>

                                    <option value="BCA"
                                        <?php if ($student['course'] == 'BCA') echo 'selected'; ?>>
                                        BCA
                                    </option>

                                    <option value="B.Tech"
                                        <?php if ($student['course'] == 'B.Tech') echo 'selected'; ?>>
                                        B.Tech
                                    </option>

                                    <option value="BBA"
                                        <?php if ($student['course'] == 'BBA') echo 'selected'; ?>>
                                        BBA
                                    </option>

                                    <option value="MCA"
                                        <?php if ($student['course'] == 'MCA') echo 'selected'; ?>>
                                        MCA
                                    </option>

                                    <option value="MBA"
                                        <?php if ($student['course'] == 'MBA') echo 'selected'; ?>>
                                        MBA
                                    </option>

                                </select>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label">
                                    Gender
                                </label>

                                <select
                                    name="gender"
                                    class="form-select"
                                    required>

                                    <option value="Male"
                                        <?php if ($student['gender'] == 'Male') echo 'selected'; ?>>
                                        Male
                                    </option>

                                    <option value="Female"
                                        <?php if ($student['gender'] == 'Female') echo 'selected'; ?>>
                                        Female
                                    </option>

                                    <option value="Other"
                                        <?php if ($student['gender'] == 'Other') echo 'selected'; ?>>
                                        Other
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
                                    required><?php
                                    echo htmlspecialchars(
                                        $student["address"]
                                    );
                                    ?></textarea>

                            </div>


                            <div class="col-12 mt-4">

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    Update Student

                                </button>

                                <a
                                    href="students.php"
                                    class="btn btn-secondary">

                                    Cancel

                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </main>

</body>

</html>