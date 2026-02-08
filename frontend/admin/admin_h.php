<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f4f4f4;
    }
    header {
      background: #333;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    header .img{
      top: left;
    }
    nav {
      background: #444;
      padding: 20px;
    }
    nav a {
      color: #fff;
      text-decoration: none;
      margin-right: 50px;
      font-weight: bold;
    }
    nav a:hover {
      text-decoration: underline;
      width: 50px;
      
    }
    main {
      padding: 20px;
    }
    section {
      background: #fff;
      padding: 20px;
      margin-bottom: 200px;
      border-radius: 50px;
      box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    /*footer*/
footer{
     width: 100%;
     padding: 30px 0 0 20px;
     background: #eeeeee;
}
footer .footer{
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
}
footer .footer .footer_tag{
    text-align: center;
}
footer .footer .footer_tag h2{
    color: #000;
    margin-bottom: 25px;
    font-size: 30px;
}
footer .footer .footer_tag p{
    margin: 10px 0;
}

footer .footer .footer_tag i{
    margin: 0 5px;
    cursor: pointer;
}
footer .footer .footer_tag i:hover{
    color: #fac031;
}
  
  </style>

</head>
<body>
  
  <header>
    <h1>Admin Dashboard <img src="../images/logo.jpg" alt="logo" align="left" width="100" style=" border-radius:60%" >    
  </h1>  
  </header>

  <!-- Navigation bar -->
  <nav>
    <a href="add.php">Add Restaurant</a>
    <a href="type.php">Type management</a>
    <a href="man_resturant.php"> Manage Restaurants</a>
    <a href="man_review.php"> Manage Reviews</a>
    <a href="man_user.php"> User Management</a>
    <a href="logout.php"> Logout</a>
  </nav>

  <!-- Main content area -->
  <main>
    <section>
      <h2>Welcome, Admin!</h2>
      <p>Select an option from the navigation bar to manage the site.</p>
    </section>
  </main>
   <footer>
    <div class="footer">
        <div class="footer_tag">
            <h2>Quick Links</h2>
            <p>Home</p>
            <p>Restaurant</p>
            <p>Reviews</p>
            <P>About</P>
            <p>login</p>
            <p>logout</p>
            
        </div>
            <div class="footer_tag">
            <h2>Contact</h2>
            <p>+251-12-13-14-15</p>
            <p>+251-12-13-14-15</p>
            <p>+251-12-13-14-15</p>
            <P>sam123@gmail.com</P>
            <p>sam123@gmail.com</p>
            <p>sam123@gmail.com</p>   
        </div>
          <div class="footer_tag">
            <h2>Follow Us</h2>
            <i class="fa-brands fa-facebook"></i>
                         <i class="fa-brands fa-instagram"></i>
                           <i class="fa-brands fa-twitter"></i>
        </div>
        
    </div>
</footer>
</body>
</html>

