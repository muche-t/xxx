<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>restaurant review</title>
    <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
             <style>
      
           footer{   width: 100%;
    position: relative;
    justify-content: space-around;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    top: 100px;
           }
           section nav{
            padding-left: 950px !important;
            top: 0;
           }
          
            .form{
        width: 400px;              /* box width */
  margin: 550px;         /* center horizontally */
  margin-top: -10px;  
  margin-right:300px;
  margin-top: 80px;         /* space inside the box */
  border: 1px solid #ccc;    /* outer border */
  border-radius: 8px;        /* rounded corners */
  background: #f9f9f9;       /* background color */
  text-align: center;        
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      }
           .form .form_logo img{ 
                display: block;
                margin:0 auto;
               width: 300px;
                height: auto;
                border-radius: 50px;
           }
           form{
            padding: 2px;
            margin: 10px;
           }
           form input{
            padding: 2px;
            margin: 8px;
           }
           .login-btn{
            margin-top: 8px;
                background-color: #007bff; /* blue */
  color: white;              /* white text */
  padding: 10px 16px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
           }
          
           .signup{
                width: 400px;              /* box width */
  margin: 550px;
  margin-top: -500px;

             border: 1px solid #ccc;    /* outer border */
  border-radius: 8px;        /* rounded corners */
  background: #f9f9f9;       /* background color */
  text-align: center;        
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
           }
     
      </style>
</head>
<body>
<section>
 <nav>
           
        <ul>
          <li><a href="user/user_h.php">Home</a></li>
          <li><a href="login.php">Login</a></li>
           <li><a href="user/logout.php">Logout</a></li>
       </ul>

       
    </nav>
    
    <div class="form">
        <div class="form_logo">
               <img src="images/logo.jpg" alt="logo">
        </div>
        <div class="form_info">
         
        <form action="../backend/user/auth.php?action=login" method="POST">
        <input type="email" name="u_email" placeholder="Email" required>
        <input type="password" name="u_password" placeholder="Password" required>
        <!-- <button type="submit">Login</button> -->


    <div class="options">
      <input type="checkbox" id="remember" name="remember">
      <label for="remember">Remember me</label>
      <a href="resetpage.php">Forgot password?</a>
    </div>     
    <button type="submit" class="login-btn">Login</button>
      
            </form>
         </div>
      </div>
      <div class="signup">
            <p>Don't have an account? <a href="signup.php">Sign up</a></p>
      
    </div>
</section>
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