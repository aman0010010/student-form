<?php

include "db.php";

$sql = "SELECT * FROM students ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Registered Students</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <nav class="navbar navbar-dark bg-primary">

        <div class="container">

            <a
                href="index.php"
                class="navbar-brand fw-bold">

                StudentHub

            </a>

            <a
                href="index.php"
                class="btn btn-light btn-sm">

                <i class="bi bi-plus-lg"></i>
                Add Student

            </a>

        </div>

    </nav>


    <main class="container py-5">

        <?php if (isset($_GET["success"])): ?>

            <div class="alert alert-success">

                <i class="bi bi-check-circle"></i>

                Student registered successfully!

            </div>

        <?php endif; ?>


        <?php if (isset($_GET["updated"])): ?>

            <div class="alert alert-success">

                Student details updated successfully!

            </div>

        <?php endif; ?>


        <?php if (isset($_GET["deleted"])): ?>

            <div class="alert alert-success">

                Student deleted successfully!

            </div>

        <?php endif; ?>


        <div class="page-heading">

            <div>

                <h2>Registered Students</h2>

                <p>
                    Manage all registered students
                </p>

            </div>

            <div class="search-box">

                <input
                    type="text"
                    id="studentSearch"
                    class="form-control"
                    placeholder="Search student...">

            </div>

        </div>


        <div class="table-card">

            <div class="table-responsive">

                <table
                    class="table align-middle"
                    id="studentTable">

                    <thead>

                        <tr>

                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Gender</th>
                            <th>Actions</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if (mysqli_num_rows($result) > 0):

                            while ($student = mysqli_fetch_assoc($result)):

                        ?>

                        <tr>

                            <td>
                                <?php echo $student["id"]; ?>
                            </td>

                            <td>
                                <strong>
                                    <?php
                                    echo htmlspecialchars(
                                        $student["full_name"]
                                    );
                                    ?>
                                </strong>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $student["email"]
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $student["phone"]
                                );
                                ?>
                            </td>

                            <td>

                                <span class="course-badge">

                                    <?php
                                    echo htmlspecialchars(
                                        $student["course"]
                                    );
                                    ?>

                                </span>

                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $student["gender"]
                                );
                                ?>
                            </td>

                            <td>

                                <a
                                    href="edit.php?id=<?php echo $student['id']; ?>"
                                    class="btn btn-sm btn-outline-primary">

                                    <i class="bi bi-pencil"></i>

                                </a>


                                <a
                                    href="delete.php?id=<?php echo $student['id']; ?>"
                                    class="btn btn-sm btn-outline-danger delete-btn">

                                    <i class="bi bi-trash"></i>

                                </a>

                            </td>

                        </tr>

                        <?php

                            endwhile;

                        else:

                        ?>

                        <tr>

                            <td
                                colspan="7"
                                class="text-center py-5">

                                No students registered yet.

                            </td>

                        </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>


    <script src="script.js"></script>

</body>

</html>