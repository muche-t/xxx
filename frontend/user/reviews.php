<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>restaurant review</title>
    <link rel="stylesheet" href="../style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
                <style>
            section {
    margin: 0px !important;
    padding: 0px !important;
    height: auto !important;
}
.review {
    margin-top: 0 !important;
    padding-top: 900px !important;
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

.review {
    margin-top: 0px !important;
    padding-top: 150px !important;
    padding-bottom: 200px !important; /* add space so content doesn't overlap fixed footer */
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
    top: 100px;/* sticks to bottom */
    bottom: 0;
    left: 0;
    background: #eeeeee;
    padding: 30px 0 0 20px;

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
    <li><a href="../user/user_h.php">Home</a></li>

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
    <li><a href="../login.php">Login</a></li>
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


           <div class="review" id="reviews">
        <h1>Customer <span> Review</span></h1>

        <div class="review_box">
            <div class="review_card">
            <div class="review_profile">
                <img src="../images/Image maker 2.jpg" alt="">
        
            </div>
            <div class="review_text">
                <h2 class="name">Abel Girma</h2>

                <div class="review_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                </div>
                <p>
                    2000 Habesha
Amazing cultural experience! The food was flavorful, and the traditional dance show made the night unforgettable.

                </p>
              <div class="review_social">
                        <i class="fa-brands fa-facebook"></i>
                         <i class="fa-brands fa-instagram"></i>
                           <i class="fa-brands fa-twitter"></i>
                </div>
            </div>
            </div>
              

                     <div class="review_card">
            <div class="review_profile">
                <img src="../images/download (3).jpg" alt="">
        
            </div>
            <div class="review_text">
                <h2 class="name">Ruth Belaye</h2>

                <div class="review_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                </div>
                <p>
                    2000 Habesha
Amazing cultural experience! The food was flavorful, and the traditional dance show made the night unforgettable.

                </p>
              <div class="review_social">
                        <i class="fa-brands fa-facebook"></i>
                         <i class="fa-brands fa-instagram"></i>
                           <i class="fa-brands fa-twitter"></i>
                </div>
            </div>
            </div>
                     <div class="review_card">
            <div class="review_profile">
                <img src="../images/Image maker 2.jpg" alt="">
        
            </div>
            <div class="review_text">
                <h2 class="name">Adonyas Abebe</h2>

                <div class="review_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                </div>
                <p>
                    2000 Habesha
Amazing cultural experience! The food was flavorful, and the traditional dance show made the night unforgettable.

                </p>
              <div class="review_social">
                        <i class="fa-brands fa-facebook"></i>
                         <i class="fa-brands fa-instagram"></i>
                           <i class="fa-brands fa-twitter"></i>
                </div>
            </div>
            </div>

                     <div class="review_card">
            <div class="review_profile">
                <img src="../images/download (3).jpg" alt="">
        
            </div>
            <div class="review_text">
                <h2 class="name">Hirut Kebede</h2>

                <div class="review_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                </div>
                <p>
                    2000 Habesha
Amazing cultural experience! The food was flavorful, and the traditional dance show made the night unforgettable.

                </p>
              <div class="review_social">
                        <i class="fa-brands fa-facebook"></i>
                         <i class="fa-brands fa-instagram"></i>
                           <i class="fa-brands fa-twitter"></i>
                </div>
            </div>
            </div>

                     <div class="review_card">
            <div class="review_profile">
                <img src="../images/download (3).jpg" alt="">
        
            </div>
            <div class="review_text">
                <h2 class="name">Eden Kebede</h2>

                <div class="review_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                </div>
                <p>
                    2000 Habesha
Amazing cultural experience! The food was flavorful, and the traditional dance show made the night unforgettable.

                </p>
              <div class="review_social">
                        <i class="fa-brands fa-facebook"></i>
                         <i class="fa-brands fa-instagram"></i>
                           <i class="fa-brands fa-twitter"></i>
                </div>
            </div>
            </div>
            <div class="review_card">
            <div class="review_profile">
                <img src="../images/Image maker 2.jpg" alt="">
        
            </div>
            <div class="review_text">
                <h2 class="name">Samuel Belye</h2>

                <div class="review_icon">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                    <i class="fa fa-star" ></i>
                </div>
                <p>
                    2000 Habesha
Amazing cultural experience! The food was flavorful, and the traditional dance show made the night unforgettable.

                </p>
              <div class="review_social">
                        <i class="fa-brands fa-facebook"></i>
                         <i class="fa-brands fa-instagram"></i>
                           <i class="fa-brands fa-twitter"></i>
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