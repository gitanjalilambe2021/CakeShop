<?php
	include("connection.php");
    
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" )  {
    $conn = connectdb();

    // Define variables
    $username = $_POST["username"];
    $email = $_POST["email"];
    $contact = $_POST["contact"];
    $feedback = $_POST["subject"];

    // Prepare and execute the SQL query to insert data into the feedback table
    $sql = "INSERT INTO feedback (username, email,contact,message) VALUES ('$username', '$email', '$contact','$feedback')";
    
    if ($conn->query($sql) === TRUE) {
        $success_message = "Feedback submitted successfully...!";
    } else {
        $error_message = "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close the database connection
    $conn->close();
} else {
    //$error_message = "Invalid request!";
}
?>

<!DOCTYPE html>
<html>

<head>
<title>Online Cake Shop</title>
    <link rel="stylesheet" href="css/feedback.css">
    <script src="https://kit.fontawesome.com/b576ba976a.js" crossorigin="anonymous"></script>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/userpage.css">
    <link rel="stylesheet" href="fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/owl.theme.default.min.css">

<style>
    body{
        align:center;
    }

    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Circular Std Book';
    font-style: normal;
    
}

body {
    width: 100vw;
    height: 100vh;
    background-repeat: no-repeat;
    position: center;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    
    
}
.subject{
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
     border-radius: 4px;
    box-sizing: border-box;
    background: rgba(0, 0, 0, 0.1);
    margin-top: 6px;
     margin-left: 25px;
     margin-bottom: 16px;
     resize: vertical;
     color: #fff;
     font-size: 1.2em;
     
}

.contains {
    
    width: 400px;
    height: 600px;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(10px);
    border-radius: 40px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    margin-left:35%;
    
}

h1 {
    color: white;
    padding: 20px 0;
    font-size: 2em;
}

.close{
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 2em;
    color: #fff;
    overflow:hidden;
}

.form-group {
    position: relative;
    width: 350px;
    border-bottom: 3px solid #FFFFFF;
    margin: 30px 0;
    margin-left:20px;
}

.form-group input {
    width: 100%;
    height: 50px;
    background: transparent;
    border: none;
    outline: none;
    font-size: 1.2em;
    color: #FFFFFF;
    padding: 0 30px 0 10px;
}

.form-group label {
    position: absolute;
    top: 50%;
    left: 10px;
    transform: translateY(-50%);
    font-size: 1.2em;
    color: #FFFFFF;
    transition: 0.5s;
}

input:focus~label,
input:valid~label {
    top: -5px;
}

.form-group i {
    position: absolute;
    top: 50%;
    right: 20px;
    transform: translateY(-50%);
    color: #fff;
    font-size: 1.2em;
}

P {
    text-align: center;
    color: #FFFFFF;
    padding: 5px 0;
}

p>a {
    color: #FFFFFF;
    text-decoration: none;
    font-weight: 600;
}

p>a:hover {
    text-decoration: underline;
    font-style: italic;
}

#btn {
    width: 80%;
    height: 50px;
    border-radius: 40px;
    border: none;
    font-size: 1.5em;
    font-weight: 600;
    margin: 20px 0;
    margin-left: 40px;
    cursor: pointer;
    transition: 0.5s;
}

#btn:hover {
    background: rgba(0, 0, 0, 0.3);
    color: #FFFFFF;
}

.close {
    cursor: pointer;
}
.footer{
    bottom: 10px;
}
    </style>
</head>

<body background="photos/feedback.jpeg">
    <?php include("include/header.php");?>
    <div class="container-fluid dashboard-content">    
                
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="page-header">
                            <h2 class="pageheader-title">Contact Us</h2>
                            <p class="pageheader-text"></p>
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>

    <div class="contains">
        <h1>Contact Us</h1>
        <form id="myForm" method="POST" action="contactus.php" name="f4"  onsubmit="return validateForm()" >
    
                <div class="close">
                    <i class="fa-solid fa-xmark"></i>
                </div>
        
            <?php if (isset($error_message)): ?>
                <p class="error"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <?php if (isset($success_message)): ?>
                <p class="success"><?php echo $success_message; ?></p>
            <?php endif; ?>
            <div class="form-group">
                <input type="text" name="username" required>
                <label for="">User name</label>
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="form-group">
                <input type="email" name="email" required>
                <label for="">Email</label>
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div class="form-group">
                <input type="tel" name="contact" required>
                <label for="">Contact</label>
                <i class="fa-solid fa-phone"></i>
            </div>

            <textarea class="subject" id="subject" placeholder="Give Your Feedback here....." name="subject" rows="6" style="height:100px ;width:350px;"></textarea>

            <input id="btn" type="submit" name="submit" value="Submit" onclick="email()">
        </form>
    </div>
    <script type="text/javascript">
    function email() {
        var a, b, c;
        a = document.f4.email.value;
        if (a == null || a == "") {
            alert("Email can't be blank");
            return false;
        }
        b = a.indexOf("@");
        c = a.indexOf(".");
        if (b < 1 || c < b + 2 || c + 2 == a.length) {
            alert("Invalid email");
            return false;
        } else {
            return true;
        }
    }

    function validateForm() {
        return email();
    }
</script>

<!-------- Nevigate Form to previous page ------->

<script>
// Select the close icon element
const closeIcon = document.querySelector('.close i.fa-xmark');

// Add click event listener to the close icon
closeIcon.addEventListener('click', function() {
    // Code to close the form
    document.getElementById('myForm').style.display = 'none';
    
    // Navigate back to the previous page
    window.history.back();
});
</script>

<body>
<html>
<?php require("include/footer.php");
?>