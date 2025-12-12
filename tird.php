<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submitted</title>
    <style>
       
    </style>
</head>
<body>
    <div class="result-container">
        <h1>Application Submitted Successfully!</h1>
        
        <div class="field">
            <div class="label">Full Name:</div>
            <div class="value"><?php echo htmlspecialchars($_GET['fullname'] ?? 'Not provided'); ?></div>
        </div>

        <div class="field">
            <div class="label">Email:</div>
            <div class="value"><?php echo htmlspecialchars($_GET['email'] ?? 'Not provided'); ?></div>
        </div>

        <div class="field">
            <div class="label">Contact Number:</div>
            <div class="value"><?php echo htmlspecialchars($_GET['contact'] ?? 'Not provided'); ?></div>
        </div>

        <div class="field">
            <div class="label">Date of Birth:</div>
            <div class="value"><?php echo htmlspecialchars($_GET['dob'] ?? 'Not provided'); ?></div>
        </div>

        <div class="field">
            <div class="label">Position Applied For:</div>
            <div class="value">
                <?php 
                $positions = [
                    'frontend' => 'Frontend Developer',
                    'backend' => 'Backend Developer',
                    'fullstack' => 'Full Stack Developer',
                    'webdesigner' => 'Web Designer',
                    'uxui' => 'UX/UI Designer',
                    'projectmanager' => 'Project Manager',
                    'softwareengineer' => 'Software Engineer',
                    'devops' => 'DevOps Engineer',
                    'datascientist' => 'Data Scientist',
                    'qa' => 'QA Tester'
                ];
                echo htmlspecialchars($positions[$_GET['position']] ?? 'Not selected');
                ?>
            </div>
        </div>

       
            <div class="label">Cover Letter:</div>
            <div class="value"><?php echo nl2br(htmlspecialchars($_GET['coverletter'] ?? 'Not provided')); ?></div>

            <div class="label">LinkedIn Profile:</div>
            <div class="value">
                <?php echo nl2br(htmlspecialchars($_GET['coverletter'] ?? 'Not provided')); ?>
            </div>
     

       
            <div class="label">Work Experience:</div>
            <div class="value"><?php echo htmlspecialchars($_GET['experience'] ?? '0'); ?> years</div>

      
            <div class="label">Skills:</div>
            <div class="value">
                <?php
                if (isset($_GET['skills']) && is_array($_GET['skills'])) {
                    $skills = array_map('htmlspecialchars', $_GET['skills']);
                    echo implode(', ', $skills);
                } else {
                    echo 'No skills selected';
                }
                ?>
            </div>
 

        
            <div class="label">Application Date:</div>
            <div class="value"><?php echo date('F j, Y, g:i a'); ?></div>
       
    </div>
</body>
</html>