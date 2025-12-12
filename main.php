<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Application Form</title>

  <style>
   
  body{
  justify-content: center;
  }

  .btn{
    background-color: rgb(36, 36, 252);
    color: white;
  }

  .main{
    display: grid;
    border: 1px solid;
    border-radius: 12px;
    padding: 40px;
    background-color: white;
    width: 600px;
    box-shadow: -6px -2px 73px 30px rgba(85,78,78,0.75);
-webkit-box-shadow: -6px -2px 73px 30px rgba(85,78,78,0.75);
-moz-box-shadow: -6px -2px 73px 30px rgba(85,78,78,0.75);;
    gap: 10px;
   
  }
  </style>

</head>
<body>

<?php

$nameerr = $emailerr = $contacterr = $doberr = $positionerr = $resumeerr = $covererr = $linkedinerr = $experienceerr = $skillserr = "";
$name = $email = $contact = $dob = $position = $resume = $cover = $linkedin = $experience = $skills = "";

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}



?>



 <form action="tird.php" method="GET">

  <div class="main">

   <h1>Job Application Form</h1>

  Full Name <br> <input type="text" style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">

  <br> <br>

  Email <br> <input type="text" style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">

  <br> <br>

  Contact Number <br>
  <input type="number" style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">

  <br> <br>

  Date of Birth <br>
  <input type="date" style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">

  <br> <br>

  Position Applied For <br>
  <select name="position" style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">
  <option value="">-- Select a position --</option>
  <option value="frontend">Frontend Developer</option>
  <option value="backend">Backend Developer</option>
  <option value="fullstack">Full Stack Developer</option>
  <option value="webdesigner">Web Designer</option>
  <option value="uxui">UX/UI Designer</option>
  <option value="projectmanager">Project Manager</option>
  <option value="softwareengineer">Software Engineer</option>
  <option value="devops">DevOps Engineer</option>
  <option value="datascientist">Data Scientist</option>
  <option value="qa">QA Tester</option>
</select>

  <br> <br>

  Upload Resume <br>
  <input type="file" style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">

  <br> <br>

  Cover Letter <br>
  <textarea name="" id="" cols="35" rows="5"></textarea>

  <br> <br>

  LinkedIn Profile <br>
  <input type="text" style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">

  <br> <br>

  Work Experience <br>
  <input type="text" style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">

  <br> <br>

  <div>
    Skills <br>
  <input type="checkbox" name="skills" id="html" value="html" >HTML
  <input type="checkbox" name="skills" id="css" value="css">CSS
  <input type="checkbox" name="skills" id="javascript" value="javascript">JAVA SCRIPT
  <input type="checkbox" name="skills" id="php" value="php">PHP
  <input type="checkbox" name="skills" id="java" value="java">JAVA
  </div>
  
  <br> <br>

  <input type="button" class="btn" value="Apply" name="submit"style="width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px;">

 </div>

 </form>

</body>
</html>