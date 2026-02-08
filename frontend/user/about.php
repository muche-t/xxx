<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>restaurant review</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
  .about .about_main{
    margin-top: -600px;
  }
  .team{
    margin-top: -700px;
    margin-left: 150px;
    
  }
 
  .team .team_member .team1{
    display: flex;
    align-items: center;
    justify-content: space-around;
    position: relative;
  
  }
   .team .team_member .team1 .team1_info p{
        width: 650px;
    text-align: justify;
    position: relative;
    left: 123px;
    
    line-height: 22px;
   }
    .team .team_member .team1 .team1_img img{
         width: 300px;
    position: relative;
    border-radius: 50%;
    }
    </style>
</head>
<body>
    <section>
       <nav>
            <div class="logo">
                <img src="../images/logo.jpg" alt="logo">

            </div>
   <ul>
    <li><a href="user_h.php">Home</a></li>

    <li class="dropdown">
        <a href="resturant/restaurant.php">restaurant </a>
        <ul class="dropdown-content">
            <li><a href="resturant/fastfood.php">Fast Food Corner</a></li>
            <li><a href="resturant/casual.php">Casual Dining</a></li>
            <li><a href="resturant/fine.php">Fine Dining</a></li>
        </ul>
    </li>

    <li><a href="reviews.php">reviews</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="../login.php">Logout</a></li>
</ul>

           <div class="icon">
        <div class="search_btn">
            <input type="text" placeholder="Search...">
            <button><i class="fa fa-search"></i></button>
        </div>

        <a href="../login.php" class="logout">
            <i class="fa fa-sign-out"></i>
        </a>
    </div>
        </nav>
    </section>
     <div class="about" id="about">
        <div class="about_main">
            <div class="image">
                   <img src="../images/fine dining/marcus addiss/food1.jpg">
            </div>
     
            <div class="about_text">
                <h1><span>About</span> us</h1>
                <h3>Why You Choose us?</h3>
                <p>At Restaurant Reviews, we believe that great food brings people together. Our platform was created to help food lovers discover new dining experiences, share honest opinions, and support local restaurants. Whether you're searching for hidden gems, top-rated spots, or something new to try, we’re here to guide you every step of the way.

              Our community-driven approach ensures that every review comes from real diners who want to help others enjoy memorable meals. We aim to make choosing a restaurant easier, more enjoyable, and more reliable by offering a space where everyone can contribute their experiences.

              From cozy cafés to fine-dining establishments, Restaurant Reviews connects you with places that suit your taste, budget, and mood. Join us in celebrating great food, authentic reviews, and the joy of discovering your next favorite meal.</p>
            </div>
        </div>
    </div>

     <div class="team">
            <h1>Meet Our Team</h1>
            <div class="team_member">
                <div class="team1">
                    <div class="team1_img">
                <img src="../images/download (3).jpg" alt="">
                </div>
                <div class="team1_info">
                    <h5>Tigist Muche</h5>
                   
                    <p>She works on this project
                         as a backend developer making this
                          website a dynamic website.</p>
                </div>
                </div>
                                <div class="team1">
                    <div class="team1_img">
                <img src="../images/download (3).jpg" alt="">
                </div>
                <div class="team1_info">
                    <h5>Kebron Taye </h5>
                 
                    <p>She works on this project
                         as a backend developer making this
                          website a dynamic website.</p>
                </div>
                </div>
                <div class="team1">
                    <div class="team1_img">
                <img src="../images/download (3).jpg" alt="">
                </div>
                <div class="team1_info">
                    <h5>Hareg Bekele</h5>
                   
                    <p>She works on this project
                         as a backend developer making this
                          website a dynamic website.</p>
                </div>
                </div>
                                <div class="team1">
                    <div class="team1_img">
                <img src="../images/download (3).jpg" alt="">
                </div>
                <div class="team1_info">
                    <h5>Melat Tesfaye</h5>
                    
                    <p>She works on this project
                         as a backend developer making this
                          website a dynamic website.</p>
                </div>
                </div>
                                <div class="team1">
                    <div class="team1_img">
                <img src="../images/download (3).jpg" alt="">
                </div>
                <div class="team1_info">
                    <h5>Samrawit Belete</h5>
                  
                    <p>She works on this project
                         as a backend developer making this
                          website a dynamic website.</p>
                </div>
                </div>
            </div>
        </div>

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