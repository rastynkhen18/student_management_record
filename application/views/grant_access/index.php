<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Students - Student Record Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="<?= base_url('assets/js/jquery.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('assets/datatables/datatables.css') ?>">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            min-height: 100vh;
        }

        header {
            padding: 10px 20px;
            width: 100%;
            background-color: #1a75b8;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            z-index: 100;
            color: white;
        }

        nav ul {
            display: flex;
            gap: 16px;
            padding: 0;
        }
           

        nav ul li {
            list-style: none;
            margin: 0;
            border: none;
            background: none;
        }

        nav ul li a {
            display: block;
            padding: 10px 22px;
            border-radius: 8px;
            color: #fff;
            background: #126eaf;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s, color 0.2s;
        }

        nav ul li a:hover,
        nav ul li a.active {
            background: #15609a;
            color: #eaf6fb;
        }



        main {
            margin-left: 0;
            padding: 110px 20px 30px;
            width: 100%;
        }

        .page-title {
            margin-bottom: 25px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 24px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1a75b8;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .dataTables_wrapper {
            margin-top: 20px;
        }

        table.dataTable {
            background-color: white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        table.dataTable thead th {
            background-color: #1a75b8 !important;
            color: white !important;
            border-bottom: 1px solid #1a75b8 !important;
        }

        table.dataTable tbody tr:hover {
            background-color: #f0f7ff !important;
        }
       

        .dataTables_filter input {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 6px 12px;
            margin-left: 8px;
        }

        .dataTables_paginate .paginate_button {
            border-radius: 4px !important;
            margin: 0 2px;
        }

        .dataTables_paginate .paginate_button.current {
            background: #1a75b8 !important;
            border-color: #1a75b8 !important;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }
       
        .btn-edit,
        .btn-delete,
        .btn-view {
            text-decoration: none !important;
        }
        .btn-view {
           background-color: #2ecc71;
           color: white;
           text-decoration: none;
        }   

        .btn-edit {
            background-color: #3498db;
            color: white;
        }

        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }

        .btn:hover {
            opacity: 0.85;
        }
    </style>
</head>

<body>
    <header>
        <div class="logo-container">
            <img src="<?= base_url('assets/icp_logo.png') ?>" alt="ICP Logo" width="60px" height="60px" class="logo">
            <h1>Student Record Management</h1>

            <?php
            if ($this->session->userdata('usr_info')) {
                $user = $this->session->userdata('usr_info');
                echo "<span style='margin-left: 15px; font-size: 16px;'>Welcome, " . htmlspecialchars($user->username) . "</span>";
            }
            ?>
        </div>
        <nav>
            <ul>
                <li><a href="<?php echo site_url('dashboard/index'); ?>">Home</a></li>
            </ul>
        </nav>
       
    </header>

    <main>
        <div class="page-title">
            <h2>Student Records</h2>
            <a href="<?= site_url('grant_access/add') ?>" id="addStudentBtn" class="btn btn-primary"
                style="background-color: #27ae60; color: white; padding: 10px 15px; text-decoration: none;">Add New Student
            </a>
        </div>



        <table class="table-responsive" id="myTable">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Middle Name</th>
                    <th>Birthdate</th>
                    <th>Gender</th>
                    <th>Grade Level</th>
                    <th>Section</th>
                    <th>Strand</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php
                foreach ($students as $student):
                ?>
                    <tr>
                        <td><?= $student->student_id; ?></td>
                        <td><?= $student->first_name; ?></td>
                        <td><?= $student->last_name; ?></td>
                        <td><?= $student->middle_name; ?></td>
                        <td><?= $student->birthdate; ?></td>
                        <td><?= $student->gender; ?></td>
                        <td><?= $student->grade_level; ?></td>
                        <td><?= $student->section; ?></td>
                        <td><?= $student->strand; ?></td>
                        <td class="actions">
                            <a href="<?= site_url('grant_access/view/' . $student->student_id) ?>" class="btn btn-view">View</a>
                            <a href="<?= site_url('grant_access/edit/' . $student->student_id) ?>" class="btn btn-edit">Edit</a>
                            <a href="<?= site_url('grant_access/delete/' . $student->student_id) ?>" class="btn btn-delete"
                                onclick="return confirm('Are you sure you want to delete this student?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </main>

    <script src="<?= base_url('assets/datatables/datatables.js') ?>"></script>
    <script src="<?= base_url('assets/js/popper.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>

    <script>
        $(document).ready(function() {
            $('#myTable').DataTable({
                responsive: true,
                pageLength: 10,
                lengthChange: false,
                info: true,
                searching: true,
                paging: true,
                language: {
                    search: "",
                    searchPlaceholder: "Search students...",
                    paginate: {
                        previous: "‹",
                        next: "›"
                    }
                },
                columnDefs: [{
                    orderable: false,
                    targets: -1
                }]
            });
        });
    </script>
</body>

</html>