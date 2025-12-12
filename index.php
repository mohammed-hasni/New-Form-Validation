<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Application Form</title>
  <style>
    body {
      justify-content: center;
      display: flex;
      padding: 20px;
      background-color: #f5f5f5;
      font-family: Arial, sans-serif;
    }
    .btn {
      background-color: rgb(36, 36, 252);
      color: white;
      cursor: pointer;
      border: none;
      transition: background-color 0.3s;
    }
    .btn:hover {
      background-color: rgb(20, 20, 200);
    }
    .main {
      display: grid;
      border: 1px solid #ddd;
      border-radius: 12px;
      padding: 40px;
      background-color: white;
      width: 600px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      gap: 10px;
    }
    input, select, textarea {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 16px;
      box-sizing: border-box;
    }
    
    .skills-container {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: 8px;
    }
    
    .skills-container label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      padding: 5px 0;
    }
    
    .skills-container input[type="checkbox"] {
      width: auto;
      margin: 0;
      transform: scale(1.2);
    }
    
    .skills-container label:hover {
      background-color: #f9f9f9;
      padding: 5px 10px;
      border-radius: 4px;
    }
  </style>
</head>
<body>
  <form action="tird.php" method="GET" target="_blank">
    <div class="main">
      <h1>Job Application Form</h1>

      Full Name <br>
      <input type="text" name="fullname" required>

      <br><br>

      Email <br>
      <input type="email" name="email" required>

      <br><br>

      Contact Number <br>
      <input type="tel" name="contact" title="10 digit phone number">

      <br><br>

      Date of Birth <br>
      <input type="date" name="dob">

      <br><br>

      Position Applied For <br>
      <select name="position" required>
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

      <br><br>

      Cover Letter <br>
      <textarea name="coverletter" cols="35" rows="5"></textarea>

      <br><br>

      LinkedIn Profile <br>
      <input type="url" name="linkedin">

      <br><br>

      Work Experience (in years) <br>
      <input type="number" name="experience" min="0" max="50" step="0.5">

      <br><br>

      <div>
        Skills <br>
        <div class="skills-container">
          <label>
            <input type="checkbox" name="skills[]" value="html"> HTML
          </label>
          <label>
            <input type="checkbox" name="skills[]" value="css"> CSS
          </label>
          <label>
            <input type="checkbox" name="skills[]" value="javascript"> JavaScript
          </label>
          <label>
            <input type="checkbox" name="skills[]" value="php"> PHP
          </label>
          <label>
            <input type="checkbox" name="skills[]" value="java"> Java
          </label>
        </div>
      </div>

      <br><br>

      <input type="submit" class="btn" value="Apply" name="submit">
    </div>
  </form>
</body>
</html>