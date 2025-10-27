<?php include("verifyRoleRedirect.php"); ?>
<?php
    $schoolId = $_SESSION["school_id"];
    if(!isset($_GET["class"])){
        echo "<script>alert('class not selected');</script>";
        echo "<script>location.href = '../../login.php';</script>";
    }else{
        $class = $_GET["class"];
    }
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Card Generator | Academic Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c5aa0;
            --primary-dark: #1e3d72;
            --primary-light: #4a7bc8;
            --secondary: #6c757d;
            --success: #198754;
            --light: #f8f9fa;
            --dark: #212529;
            --border: #dee2e6;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
            --radius: 8px;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: var(--dark);
        }
        
        .rcard-launcher {
            max-width: 680px;
            width: 100%;
            margin: 0 auto;
            padding: 32px;
            border-radius: var(--radius);
            background: #fff;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
        }
        
        .rcard-launcher::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--primary-light));
        }
        
        .header {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }
        
        .header i {
            font-size: 28px;
            color: var(--primary);
            margin-right: 12px;
        }
        
        .header-text h2 {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-dark);
            margin: 0;
        }
        
        .header-text p {
            color: var(--secondary);
            font-size: 14px;
            margin: 4px 0 0;
        }
        
        .form-group {
            margin-bottom: 20px;
            animation: slideUp 0.5s ease-out;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 14px;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: 15px;
            transition: var(--transition);
            background-color: #fff;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
        }
        
        .row {
            display: flex;
            gap: 16px;
        }
        
        .row > div {
            flex: 1;
        }
        
        .actions {
            margin-top: 28px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: var(--radius);
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 2px 6px rgba(44, 90, 160, 0.3);
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(44, 90, 160, 0.4);
        }
        
        .btn-secondary {
            background: var(--secondary);
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .info-box {
            background: #e8f4ff;
            border-left: 4px solid var(--primary);
            padding: 16px;
            border-radius: 4px;
            margin-bottom: 24px;
            font-size: 14px;
            color: var(--primary-dark);
            animation: slideUp 0.5s ease-out 0.2s both;
        }
        
        .info-box i {
            margin-right: 8px;
            color: var(--primary);
        }
        
        .select-wrapper {
            position: relative;
        }
        
        .select-wrapper::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
            pointer-events: none;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(44, 90, 160, 0.2);
            border-left: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 16px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @media (max-width: 576px) {
            .rcard-launcher {
                padding: 24px 20px;
            }
            
            .row {
                flex-direction: column;
                gap: 0;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="rcard-launcher">
        <div class="header">
            <i class="fas fa-file-invoice"></i>
            <div class="header-text">
                <h2>Generate Report Card</h2>
                <p>Select options to generate a student's report card</p>
            </div>
        </div>
        
        <div class="info-box">
            <i class="fas fa-info-circle"></i>
            Report cards will be generated based on the selected student, term, and academic year.
        </div>
        
        <div class="form-group">
            <label for="sid">Student</label>
            <div class="select-wrapper">
                <select class="form-control" name="sid" id="sid" required>
                    <option value="">-- Select Student --</option>
                    <?php 
                        $sqll = "SELECT * FROM students WHERE school_id = '$schoolId' and class='$class'";
                        $queryy = mysqli_query($conn, $sqll);
                        if($queryy){
                            if(mysqli_num_rows($queryy)>0){
                            while($row=mysqli_fetch_array($queryy)){
                                echo "<option value='".$row["id"]."'>".$row['fname']." ".$row['lname']."</option>";
                            }
                        }
                        }else{
                            echo "<option>error".mysqli_connect_error()."</option>";
                        }
                    ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label for="term">Term</label>
                <div class="select-wrapper">
                    <select class="form-control" required id="term">
                        <option value="">-- Select Term --</option>
                        <option value="1">Term 1</option>
                        <option value="2">Term 2</option>
                        <option value="3">Term 3</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="year">Academic Year</label>
                <input class="form-control" type="number" id="year" value="<?= date('Y'); ?>" min="2000" max="2100">
            </div>
        </div>

        <div class="form-group">
            <label for="mode">Generation Mode</label>
            <div class="select-wrapper">
                <select class="form-control" id="mode">
                    <option value="semi">Semi-automatic (prefill where possible)</option>
                    <option value="manual">Manual (fill marks manually)</option>
                </select>
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary" id="continueBtn">
                <i class="fas fa-arrow-right"></i>
                Continue to Generate
            </button>
        </div>
        
        <div class="loading" id="loadingIndicator">
            <div class="loading-spinner"></div>
            <p>Preparing report card...</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const continueBtn = document.getElementById('continueBtn');
            const loadingIndicator = document.getElementById('loadingIndicator');
            
            continueBtn.addEventListener('click', function() {
                const sid = document.getElementById('sid').value.trim();
                const term = document.getElementById('term').value;
                const year = document.getElementById('year').value;
                const mode = document.getElementById('mode').value;
                
                if(!sid) {
                    showAlert('Please select a student');
                    return;
                }
                
                if(!term) {
                    showAlert('Please select a term');
                    return;
                }
                
                if(!year) {
                    showAlert('Please enter a valid academic year');
                    return;
                }
                
                // Show loading indicator
                continueBtn.style.display = 'none';
                loadingIndicator.style.display = 'block';
                
                // Simulate processing delay for better UX
                setTimeout(function() {
                    const url = `cardgen.php?sid=${encodeURIComponent(sid)}&term=${encodeURIComponent(term)}&year=${encodeURIComponent(year)}&mode=${encodeURIComponent(mode)}`;
                    window.location.href = url;
                }, 800);
            });
            
            function showAlert(message) {
                alert(message);
            }
            
            // Add subtle animation to form elements on focus
            const formControls = document.querySelectorAll('.form-control');
            formControls.forEach(control => {
                control.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                control.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>