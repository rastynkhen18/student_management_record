<!-- <!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: #f8f9fa;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        
        .form-container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        h2 {
            color: #1a75b8;
            font-weight: 700;
            border-bottom: 3px solid #1a75b8;
            padding-bottom: 10px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #1a75b8;
            box-shadow: 0 0 0 0.2rem rgba(26, 117, 184, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1a75b8 0%, #15609a 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 117, 184, 0.4);
        }
        
        .btn-secondary {
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-container p-4">
                    <h2 class="mb-4">Add New Student</h2>

            <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?php echo form_open('grant_access/add'); ?>

            <div class="form-group">
                <label for="student_id">Student ID:</label>
                <input type="text" class="form-control bg-light" id="student_id"
                    value="<?php echo isset($generated_student_id) ? $generated_student_id : ''; ?>"
                    readonly>
                <small class="form-text text-muted">This ID is automatically generated</small>
            </div>

            <div class="form-group">
                <label for="first_name">First Name:</label>
                <input type="text" class="form-control" id="first_name" name="first_name" 
                    value="<?php echo set_value('first_name'); ?>" required>
            </div>

            <div class="form-group">
                <label for="last_name">Last Name:</label>
                <input type="text" class="form-control" id="last_name" name="last_name" 
                    value="<?php echo set_value('last_name'); ?>" required>
            </div>

            <div class="form-group">
                <label for="middle_name">Middle Name:</label>
                <input type="text" class="form-control" id="middle_name" name="middle_name" 
                    value="<?php echo set_value('middle_name'); ?>">
            </div>

            <div class="form-group">
                <label for="birthdate">Birthdate:</label>
                <input type="date" class="form-control" id="birthdate" name="birthdate" 
                    value="<?php echo set_value('birthdate'); ?>" required>
            </div>

            <div class="form-group">
                <label for="gender">Gender:</label>
                <select class="form-control" id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male" <?php echo set_select('gender', 'Male'); ?>>Male</option>
                    <option value="Female" <?php echo set_select('gender', 'Female'); ?>>Female</option>
                </select>
            </div>

            <div class="form-group">
                <label for="grade_level">Grade Level:</label>
                <select class="form-control" id="grade_level" name="grade_level" required>
                    <option value="">Select Grade Level</option>
                    <option value="Grade 11" <?php echo set_select('grade_level', 'Grade 11'); ?>>Grade 11</option>
                    <option value="Grade 12" <?php echo set_select('grade_level', 'Grade 12'); ?>>Grade 12</option>
                </select>
            </div>

            <div class="form-group">
                <label for="strand">Strand:</label>
                <select class="form-control" id="strand" name="strand" required>
                    <option value="">Select Strand</option>
                    <option value="STEM" <?php echo set_select('strand', 'STEM'); ?>>STEM</option>
                    <option value="HUMSS" <?php echo set_select('strand', 'HUMSS'); ?>>HUMSS</option>
                    <option value="ABM" <?php echo set_select('strand', 'ABM'); ?>>ABM</option>
                    <option value="GAS" <?php echo set_select('strand', 'GAS'); ?>>GAS</option>
                    <option value="ICT" <?php echo set_select('strand', 'ICT'); ?>>ICT</option>
                    <option value="HRCTO" <?php echo set_select('strand', 'HRCTO'); ?>>HRCTO</option>
                    <option value="AAD" <?php echo set_select('strand', 'AAD'); ?>>AAD</option>
                </select>
            </div>

            <div class="form-group">
                <label for="section">Section:</label>
                <select class="form-control" id="section" name="section" required>
                    <option value="">Select Section</option>
                    <option value="1" <?php echo set_select('section', '1'); ?>>1</option>
                    <option value="2" <?php echo set_select('section', '2'); ?>>2</option>
                    <option value="3" <?php echo set_select('section', '3'); ?>>3</option>
                    <option value="4" <?php echo set_select('section', '4'); ?>>4</option>
                    <option value="5" <?php echo set_select('section', '5'); ?>>5</option>
                </select>
            </div>

            <div class="form-group mt-4">
                <button type="submit" class="btn btn-primary">Add Student</button>
                <a href="<?php echo site_url('grant_access'); ?>" class="btn btn-secondary">Cancel</a>
            </div>

            <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?= base_url('assets/js/popper.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
</body>

</html> -->

<!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>
    
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: #f8f9fa;
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        
        .form-container {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        h2 {
            color: #1a75b8;
            font-weight: 700;
            border-bottom: 3px solid #1a75b8;
            padding-bottom: 10px;
        }
        
        .form-group label {
            font-weight: 600;
            color: #2c3e50;
        }
        
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 10px 14px;
            height: auto;
            line-height: 1.4;
            transition: all 0.3s ease;
        }

        select.form-control {
            height: auto;
            padding-right: 2.25rem;
        }

        input[type="date"].form-control {
            line-height: normal;
        }

        .form-control:focus {
            border-color: #1a75b8;
            box-shadow: 0 0 0 0.2rem rgba(26, 117, 184, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1a75b8 0%, #15609a 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 117, 184, 0.4);
        }
        
        .btn-secondary {
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-container p-4">
                    <h2 class="mb-4">Add New Student</h2>

                    <?php echo validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

                    <?php echo form_open('grant_access/add'); ?>

                    <div class="form-group">
                        <label for="student_id">Student ID:</label>
                        <input type="text" class="form-control bg-light" id="student_id"
                            value="<?php echo isset($generated_student_id) ? $generated_student_id : ''; ?>"
                            readonly>
                        <!-- <small class="form-text text-muted">This ID is automatically generated</small> -->
                    </div>

                    <div class="form-group">
                        <label for="first_name">First Name:</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" 
                            value="<?php echo set_value('first_name'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Last Name:</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" 
                            value="<?php echo set_value('last_name'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="middle_name">Middle Name:</label>
                        <input type="text" class="form-control" id="middle_name" name="middle_name" 
                            value="<?php echo set_value('middle_name'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="birthdate">Birthdate:</label>
                        <input type="date" class="form-control" id="birthdate" name="birthdate" 
                            value="<?php echo set_value('birthdate'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender:</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo set_select('gender', 'Male'); ?>>Male</option>
                            <option value="Female" <?php echo set_select('gender', 'Female'); ?>>Female</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="grade_level">Grade Level:</label>
                        <select class="form-control" id="grade_level" name="grade_level" required>
                            <option value="">Select Grade Level</option>
                            <option value="Grade 11" <?php echo set_select('grade_level', 'Grade 11'); ?>>Grade 11</option>
                            <option value="Grade 12" <?php echo set_select('grade_level', 'Grade 12'); ?>>Grade 12</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="strand">Strand:</label>
                        <select class="form-control" id="strand" name="strand" required>
                            <option value="">Select Strand</option>
                            <option value="STEM" <?php echo set_select('strand', 'STEM'); ?>>STEM</option>
                            <option value="HUMSS" <?php echo set_select('strand', 'HUMSS'); ?>>HUMSS</option>
                            <option value="ABM" <?php echo set_select('strand', 'ABM'); ?>>ABM</option>
                            <option value="GAS" <?php echo set_select('strand', 'GAS'); ?>>GAS</option>
                            <option value="ICT" <?php echo set_select('strand', 'ICT'); ?>>ICT</option>
                            <option value="HRCTO" <?php echo set_select('strand', 'HRCTO'); ?>>HRCTO</option>
                            <option value="AAD" <?php echo set_select('strand', 'AAD'); ?>>AAD</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="section">Section:</label>
                        <select class="form-control" id="section" name="section" required>
                            <option value="">Select Section</option>
                            <option value="1" <?php echo set_select('section', '1'); ?>>1</option>
                            <option value="2" <?php echo set_select('section', '2'); ?>>2</option>
                            <option value="3" <?php echo set_select('section', '3'); ?>>3</option>
                            <option value="4" <?php echo set_select('section', '4'); ?>>4</option>
                            <option value="5" <?php echo set_select('section', '5'); ?>>5</option>
                        </select>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">Add Student</button>
                        <a href="<?php echo site_url('grant_access'); ?>" class="btn btn-secondary">Cancel</a>
                    </div>

                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?= base_url('assets/js/popper.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
</body>
</html>
