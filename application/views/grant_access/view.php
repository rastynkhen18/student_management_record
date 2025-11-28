<!DOCTYPE html>
<html>
<head>
    <title>View Student - Student Record Management</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <style>
        body {
            background-color: #ffffff;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        h2 {
            margin-bottom: 20px;
            background-color: #1a75b8;
            color: white;
            padding: 10px;
            border-radius: 5px;
            border-bottom: 5px solid #12609a;
        }
        table {
            width: 100%;
            margin-bottom: 20px;
        }
        th {
            width: 30%;
            text-align: left;
        }
        .btn-back {
            display: inline-block;
            padding: 8px 16px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn-back:hover {
            background-color: #5a6268;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Profile</h2>
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td><?= $student->student_id ?></td>
            </tr>
            <tr>
                <th>First Name</th>
                <td><?= $student->first_name ?></td>
            </tr>
            <tr>
                <th>Last Name</th>
                <td><?= $student->last_name ?></td>
            </tr>
            <tr>
                <th>Middle Name</th>
                <td><?= $student->middle_name ?: 'N/A' ?></td>
            </tr>
            <tr>
                <th>Birthdate</th>
                <td><?= date('F j, Y', strtotime($student->birthdate)) ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?= $student->gender ?></td>
            </tr>
            <tr>
                <th>Grade Level</th>
                <td><?= $student->grade_level ?></td>
            </tr>
            <tr>
                <th>Section</th>
                <td><?= $student->section ?></td>
            </tr>
            <tr>
                <th>Strand</th>
                <td><?= $student->strand ?></td>
            </tr>
        </table>
        <a href="<?= site_url('grant_access/index') ?>" class="btn-back">Back to Student List</a>
    </div>
</body>



    <script src="<?= base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?= base_url('assets/js/popper.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
</html>
