<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>about us</title>
    <link rel="stylesheet"type="text/css"href="css/aboutus.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/userpage.css">
    <link rel="stylesheet" href="fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="css/owl.theme.default.min.css">

    <style>

        /*@import url('https://fonts.googleapis.com/css2?family=Lobster&display=swap');*/
*{
    font-family: 'Circular Std Book';
    font-style: normal;
    margin: 0px;
    padding: 0px;
    box-sizing: border-box;
}
.wrapper{
    width: 100%;
    min-height: 100vh;
    overflow: hidden;
    background-color:#efff6;
    padding-top: 0%;
}
.row{
    width: 100%;
    padding: 50px 100px;
}
.image-section{
    width: 30%;
    float: left;
}
.image-section img{
    width: 100%;
    height: auto;
    border-radius: 20px;
    border: 5px groove #d0fbfd;
}
.image-section img:hover{
    transform:scale(1.2);
    filter:grayscale(50%);
    transition: 1s;
}
.content{
    width: 60%;
    float: left;
    margin-left: 50px;
}
.content h1{
    font-size: 90px;
    letter-spacing: 3.5px;
    margin-top: 25px;
    color: #222;
}
.content h2{
    font-size: 40px;
    font-family: sans-serif;
    color: #b60112;
    margin-top: 25px;
}
.content p{
    font-family: serif;
    font-size: 20px;
    margin-top: 10px;
    line-height: 1.5;
}
.content details{
    margin-top: 50px;
}
.content details summary{
    text-decoration: none;
    font-family: sans-serif;
    padding: 6px 20px;
    background-color:forestgreen;
    border-radius: 40px;
    color: #fff;
    font-size: 20px;
    letter-spacing: 1px;
    display: block;
    width: 19%;
    /*#88941e;*/
}
.content details summary p{
    width: 1000%;
}
.content details summary:hover{
    color: #fff;
    background-color: #f32058;
    transition: 1s ease;

}
.content details h4{
    font-family: sans-serif;
    color: rgb(1, 3, 52);
}
@media screen and (max-width:768px) {
.image-section{
    width: 100%;
    float: none;
}
.content{
    width: 100%;
    float: none;
    margin-left: 0px;
}
.content h1{
    font-size: 60px;
    letter-spacing: 2px;
    margin-top: 30px;
}
.content h2{
    font-size: 30px;
}
.content p{
    font-size: 18px;
}
.content details summary{
    padding: 6px 30px;
    width: 60%;
    font-size: 20px;
    
}

}

        </style>
</head>
<body>
    <?php require("include/header.php");
    ?>
     <div class="container-fluid dashboard-content">    
                
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="page-header">
                            <h2 class="pageheader-title">About Us</h2>
                            <p class="pageheader-text"></p>
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php" class="breadcrumb-link">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">About us</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="wrapper">
        <div class="row">
            <div class="image-section">
                <img src="photos/aboutus.jpg">
            </div>
            <div class="content">
            <h1>About Us</h1>
            <h2>Our Bakery</h2>
            <p>
            Welcome to Online Cake Shop, your one-stop online destination for freshly baked, 
handcrafted cakes made with love and premium ingredients.
We believe that every occasion—big or small—deserves a sweet touch.
<br>Whether you're celebrating a birthday, anniversary, wedding, or simply craving a delicious treat, our wide range of custom cakes,
cupcakes, and desserts are baked to perfection and delivered straight to your doorstep.
<br>We're not just baking cakes—we're crafting memories, one slice at a time.
            </p>

            <details>
                <summary>Read More</summary>
                <h4>Our Mission</h4>
                <p>To deliver the freshest, most delicious cakes and desserts that bring smiles, celebrate love, and 
                sweeten life's special moments.<p>
                <h4>Our Vision</h4>
                <p>To become the leading online cake brand known for quality, creativity, 
                and heartfelt customer experiences—spreading joy in every box we deliver.</p>
            </details>
            </div>
        </div>
    </div>
    </div>
    
<?php require("include/footer.php");
    ?>

</body>
</html>