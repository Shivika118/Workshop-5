<?php
require 'includes/header.php';
?>

<style>
    .welcome {
        text-align: center;
        padding: 40px 20px;
    }
    .welcome h2 {
        color: #494747ff;
        font-size: 32px;
        margin-bottom: 20px;
    }
    .welcome p {
        font-size: 18px;
        color: #666;
        margin-bottom: 30px;
        line-height: 1.6;
    }
    .choose {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    .card {
        background: #2c2b2bff;
        color: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        transition: transform 0.3s;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card h3 {
        font-size: 24px;
        margin-bottom: 10px;
    }
    .card p {
        font-size: 14px;
        opacity: 0.9;
        color: white;
    }
</style>

<div class="welcome">
    <h2>Welcome to Student Portfolio Manager! 🎉</h2>
    <p>
        This application helps you manage student information and their portfolio files.<br>
        Add students, upload their portfolios, and view all information in one place.
    </p>
    
    <div class="choose">
        <a href="add_student.php" class="card">
            <h3> 🧑‍💻Add Student</h3>
            <p>Add new student information including name, email, and skills</p>
        </a>
        
        <a href="upload.php" class="card">
            <h3>📁 Upload file</h3>
            <p>Upload student portfolio files (PDF, JPG, PNG)</p>
        </a>
        
        <a href="students.php" class="card">
            <h3>📋 View Students</h3>
            <p>See all registered students and their details</p>
        </a>
    </div>
</div>

<?php
require 'includes/footer.php';
?>