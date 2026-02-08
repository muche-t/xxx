<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>restaurant review</title>
    <link rel="stylesheet" href="../../style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <style>
            section {
    margin: 0 !important;
    padding: 0 !important;
    height: auto !important;
}
.resturant {
    margin-top: 0px !important;
    padding-top: 150px !important;
}

   /* Force footer to bottom */
      html, body {
        height: 100%;
        margin: 0;
        padding: 0;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh; /* ensures body takes full viewport height */
    }

    section {
        margin: 0 !important;
        padding: 0 !important;
    }

    .resturant1 {
     
    margin-top: 90px !important;
    padding-top: 150px !important;
    flex: 1;               /* expand to fill space */
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* pushes content to top, footer to bottom */

 /* expand to fill remaining space above footer */
    }

    footer {
          width: 100%;
    position: relative;
    justify-content: space-around;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    justify-content: end;
    top: 100px;
    bottom: 0;
   object-fit: cover;

    padding: 0; /* prevents footer from shrinking */
    }
   .resturant .casual_info{
     display: flex;
    align-items: center;
    justify-content: space-around;
    position: relative;
    
   }
   .resturant .casual_info p{
    margin-top: -90px;
        width: 650px;
    text-align: justify;
    position: relative;
    left: 123px;
    
    line-height: 22px;
   }
     .resturant .casual_info .casual_img img{
        margin-top: -20px;
    margin-right:0;
    width: 600px;
    position: relative;
    left: 90px;
     }
</style>

</head>
<body>
    <section>
     <nav>
            <div class="logo">
                <img src="../../images/logo.jpg" alt="logo">

            </div>
   <ul>
    <li><a href="../user_h.php">Home</a></li>

    <li class="dropdown">
        <a href="restaurant.php">restaurant </a>
        <ul class="dropdown-content">
            <li><a href="fastfood.php">Fast Food Corner</a></li>
            <li><a href="casual.php">Casual Dining</a></li>
            <li><a href="fine.php">Fine Dining</a></li>
        </ul>
    </li>

    <li><a href="../reviews.php">reviews</a></li>
    <li><a href="../about.php">About</a></li>
    <li><a href="../../login.php">Login</a></li>
</ul>
  <div class="icon">
        <div class="search_btn">
            <input type="text" placeholder="Search...">
            <button><i class="fa fa-search"></i></button>
        </div>

        <a href="../../login.php" class="logout">
            <i class="fa fa-sign-out"></i>
        </a>
    </div>

        </nav>
    </section>

        <div class="resturant" id="restaurant">
        <h1><span>Fine Dining restaurant</span> options</h1>
          <div class="casual_info">
           
        <p>A fine dining restaurant offers a high-end, elegant dining experience characterized by exceptional service,
             refined cuisine, and an upscale atmosphere. These establishments typically feature carefully crafted menus, premium ingredients,
              and sophisticated presentation. Guests are served by professionally trained staff, often with attention to detail 
              and personalized service. Fine dining restaurants focus on creating a luxurious, memorable experience through ambiance, 
              culinary artistry, and top-tier hospitality, making them ideal for special occasions or gourmet indulgence
            </p>

             <div class="casual_img">
                <img src="../../images/fine dining/marcus addiss/interior2.jpg" alt="">
            </div>
        </div>
        <div class="resturant1">
         <div class="marcus">
            <div class="box1">
                <div class="marcus_img">
                    <img src="../../images/fine dining/marcus addiss/interior2.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Marcus Addis</h3>
                    <p>Marcus Addis is the flagship restaurant of world-renowned 
                        chef Marcus Samuelsson, located on the 47th floor of the Commercial Bank of Ethiopia’s
                         head office — the tallest building in East Africa</p>
                    <i class="fa fa-map-marker" > <p>Head Office Tower, 47th Floor,Ras Desta Damtew St,Addis Ababa, Ethiopia</p></i>     
                </div>
                <div class="marcus_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                       <i class="fa fa-star" ></i>
                </div>
            </div>
            <div class="box1">
                <div class="marcus_img">
                    <img src="../../images/fine dining/entoto/interior1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Entoto Restaurant</h3>
                    <p>A more contemporary, fine-dining spot in Addis Ababa. Their philosophy emphasizes high-quality, seasonal, and locally-sourced ingredients, 
                        including free-range meats and organic produce.</p>
                    <i class="fa fa-map-marker" > <p>Addis Ababa (exact street address not clearly available, but it's within Addis)</p></i>     
                </div>
                <div class="marcus_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                       <i class="fa fa-star" ></i>
                </div>
            </div>
            <div class="box1">
                <div class="marcus_img">
                    <img src="../../images/fine dining/dashen/interior1.jpg" >
                </div>
                <div class="like">
                    <i class="fa fa-heart" ></i>
                </div>
                <div class="marcus_info">
                    <h3>Dashen Traditional Resturant</h3>
                    <p>One of the older traditional restaurants in Addis. Known for Ethiopian cuisine, homemade spices, tej (honey wine), areke, and live cultural music.</p>
                    <i class="fa fa-map-marker" > <p>Kasinches Aware Road, Addis Ababa.</p></i>     
                </div>
                <div class="marcus_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                       <i class="fa fa-star" ></i>
                </div>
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