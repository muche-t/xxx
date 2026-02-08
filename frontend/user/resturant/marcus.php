<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Marcus Addis Restaurant</title>
<link rel="stylesheet" href="../../style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* GENERAL RESET */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
}

/* HOTEL TOP SECTION */
.hotel_top {
    width: 100%;
    max-width: 1200px;
    margin-top: -450px;
    padding: 20px;
}

.hotel_top h2 {
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #000;
}

/* RATING STARS BELOW NAME */
.rate_icon {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 15px;
}

.rate_icon i {
    font-size: 20px;
    color: #fac031;
}

/* SHARE AND REVIEW ICONS SPACING */
.share_icon {
    display: flex;
    gap: 30px; 
    margin-left: 20px;
    align-items: center;
}

.share_icon i {
    font-size: 18px;
    color: #000;
    cursor: pointer;
    transition: color 0.3s ease;
}

.share_icon i:hover {
    color: #fac031;
}

/* HOTEL IMAGE BELOW NAME AND ICONS */
.hotel_image {
    margin-top: 20px;
    width: 100%;
    text-align: center;
}

.hotel_image img {
    width: 100%;
    height: auto;
    border-radius: 10px;
}

/* NAVIGATION LINKS BELOW IMAGE */
.innerlinks {
    margin-top: 20px;
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.innerlinks a {
    text-decoration: none;
    color: #000;
    font-weight: bold;
    transition: color 0.3s ease;
}

.innerlinks a:hover {
    color: #fac031;
}

/* OVERVIEW SECTION */
.overview-container {
    width: 100%;
    max-width: 1200px;
    margin: 40px auto 0;
    padding: 20px;
}

.toggle-link {
    display: inline-block;
    margin-bottom: 10px;
    color: #000;
    font-weight: bold;
    text-decoration: underline;
    cursor: pointer;
    transition: color 0.3s ease;
}

.toggle-link:hover {
    color: #fac031;
}

.overview-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.5s ease;
    display: flex;
    flex-direction: column;
    gap: 40px;
}

.overview-section p {
    font-size: 16px;
    line-height: 1.8;
    color: #333;
}

/* IMAGE-TEXT LAYOUT */
.image-text {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 20px;
}

.image-text.left img {
    order: 1;
}

.image-text.left p {
    order: 2;
    flex: 1;
}

.image-text.right img {
    order: 2;
}

.image-text.right p {
    order: 1;
    flex: 1;
}

.image-text img {
    width: 100%;
    max-width: 600px;
    border-radius: 10px;
    height: auto;
}

@media (max-width: 768px) {
    .image-text {
        flex-direction: column;
    }
    .image-text.left img,
    .image-text.right img {
        order: 0;
        width: 100%;
    }
    .image-text.left p,
    .image-text.right p {
        order: 1;
        width: 100%;
    }
}

/* GALLERY SECTION */
.gallery {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 10px;
    scrollbar-width: thin;
}

.gallery::-webkit-scrollbar {
    height: 8px;
}

.gallery::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.gallery img {
    width: 250px;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
    flex-shrink: 0;
}
.working_hours{
         width: 400px;             
  margin-left: 950px; 
  margin-top: 15px;
         
  border: 1px solid #ccc;    
  border-radius: 8px;        
  background: #f9f9f9;     
  text-align: center;        
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
.review .review_box{
    margin-top: 125px;
}
.rating-box {
  width: 320px;
  font-family: Arial, sans-serif;
  color: #333;
  margin-top: -400px;
  margin-left: 20px;
}

.overall-rating {
  text-align: center;
  margin-bottom: 20px;
}

.rating-number {
  font-size: 54px;
  font-weight: bold;
  display: block;
}

.stars {
  font-size: 24px;
  color: #fac031; 
}

.rating-breakdown {
  width: 100%;
}

.rating-row {
  display: flex;
  align-items: center;
  margin: 6px 0;
  gap: 10px;
}

.rating-row span {
  width: 40px;
  text-align: left;
}

.bar {
  flex: 1;
  height: 10px;
  background: #e0e0e0;
  border-radius: 5px;
  overflow: hidden;
}

.fill {
  height: 100%;
  background: #fac031;
}
.count {
  width: 40px;
  text-align: right;
  font-weight: bold;
}

</style>
</head>
<body>

<!-- NAVIGATION BAR -->
<section>
    <nav>
        <div class="logo">
            <img src="../../images/logo.jpg" alt="logo">
        </div>
        <ul>
            <li><a href="../user_h.php">Home</a></li>
            <li class="dropdown">
                <a href="resturant/restaurant.php">restaurant </a>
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

<div class="hotel_top">
    <h2>Marcus Addis</h2>
    <div class="rate_icon">
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
        <i class="fa fa-star"></i>
           <i class="fa fa-star"></i>
        <div class="share_icon">
            <i class="fa fa-share-alt-square">Share</i>
            <a href="review.php"><i class="fa fa-pencil">Review</i></a>
        </div>
    </div>
    <div class="hotel_image">
        <img src="../../images/fine dining/marcus addiss/marcus logo.jpg" alt="">
    </div>
    <div class="innerlinks">
        <a href="#overview">Overview</a>
        <a href="#hours">Working Hours</a>
        <a href="#Reviews">Reviews</a>
        <a href="#gallery">Gallery</a>
    </div>
</div>


<div class="overview-container" id="overview">
    <div class="overview-section">
        <p>Marcus Addis is located on the 47th floor of the Commercial Bank of Ethiopia building, the tallest building in East Africa. 
        The design is a modern masterpiece, blending contemporary aesthetics with traditional Ethiopian art and cultural motifs. 
        The space is elegant yet warm, with local artworks displayed throughout, and a rotating exhibition of Ethiopian pieces, creating a refined but deeply rooted atmosphere. 
        From its high vantage point, the restaurant also affords breathtaking panoramic views over Addis Ababa.</p>
    </div>

    <a href="javascript:void(0)" class="toggle-link">See More Features</a>
    <div class="overview-content">
        <div class="overview-section image-text left">
            <img src="../../images/fine dining/marcus addiss/interior1.jpg" alt="">
            <p>At Marcus Addis, guests can expect top-tier, attentive service that matches the premium location and vision of the restaurant. 
            The team is trained to provide a fine-dining experience, offering knowledgeable recommendations, especially for first-time diners navigating its fusion-style menu. 
            Marcus Samuelsson’s goal with this restaurant also includes building local capacity in hospitality — it’s not just a luxury restaurant, but a training hub for future Ethiopian chefs and hospitality professionals. 
            The atmosphere is both sophisticated and welcoming, with staff creating a respectful yet warm interaction.</p>
        </div>

        <div class="overview-section image-text right">
            <p>The cuisine at Marcus Addis is a creative fusion of international flavors infused with Ethiopian roots. 
            Chef Marcus Samuelsson draws on his Swedish upbringing, his Ethiopian heritage, and his global culinary experience to craft a menu that surprises and delights. 
            Signature dishes include teff biscuits (a nod to Ethiopia’s staple grain) served with local honey and sweet potato jam.</p>
            <img src="../../images/fine dining/marcus addiss/food1.jpg" alt="">
        </div>
    </div>
</div>


<h1>Gallery</h1>
<div class="gallery" id="gallery">
    <img src="../../images/fine dining/marcus addiss/food1.jpg" alt="Image 1">
    <img src="../../images/fine dining/marcus addiss/food2.jpg" alt="Image 2">
    <img src="../../images/fine dining/marcus addiss/interior1.jpg" alt="Image 3">
    <img src="../../images/fine dining/marcus addiss/interior2.jpg" alt="Image 4">
    <img src="../../images/fine dining/marcus addiss/marcus logo.jpg" alt="Image 5">
    <img src="../../images/fine dining/marcus addiss/📍Marcus Addis restaurant (2).jpg" alt="Image 6">
</div>


<script>
const toggleLink = document.querySelector(".toggle-link");
const overviewContent = document.querySelector(".overview-content");

toggleLink.addEventListener("click", () => {
    if (overviewContent.style.maxHeight && overviewContent.style.maxHeight !== "0px") {
        overviewContent.style.maxHeight = "0";
        toggleLink.textContent = "See More Features";
    } else {
        overviewContent.style.maxHeight = overviewContent.scrollHeight + "px";
        toggleLink.textContent = "See Less Features";
    }
});
</script>

<div class="working_hours" id="hours">
    <h3>Working Hours</h3><br>
    <h3>Sunday</h3>
    <p>
12:00 PM - 11:00 PM</p>
      <h3>Monday</h3>
      <p>
11:00 AM - 11:00 PM</p>
        <h3>Tuesday</h3>
        <p>
11:00 AM - 11:00 PM</p>
          <h3>Wednesday</h3>
          <p>
11:00 AM - 11:00 PM</p>
            <h3>Thursday</h3>
            <p>
11:00 AM - 2:00 AM</p>
              <h3>Friday</h3>
              <p>11:00 AM - 2:00 AM</p>
                <h3>Saturday</h3>
                <p>
11:00 AM - 2:00 AM</p>
</div>
<div class="review" id="reviews">
    <div class="rating-box">
  <div class="overall-rating">
    <span class="rating-number">4.8</span>
    <div class="stars">★★★★★</div>
  </div>

  <div class="rating-breakdown">
    <div class="rating-row">
      <span>5 ★</span>
      <div class="bar"><div class="fill" style="width: 85%;"></div></div>
      <span class="count">85%</span>
    </div>

    <div class="rating-row">
      <span>4 ★</span>
      <div class="bar"><div class="fill" style="width: 10%;"></div></div>
      <span class="count">10%</span>
    </div>

    <div class="rating-row">
      <span>3 ★</span>
      <div class="bar"><div class="fill" style="width: 3%;"></div></div>
      <span class="count">3%</span>
    </div>

    <div class="rating-row">
      <span>2 ★</span>
      <div class="bar"><div class="fill" style="width: 1%;"></div></div>
      <span class="count">1%</span>
    </div>

    <div class="rating-row">
      <span>1 ★</span>
      <div class="bar"><div class="fill" style="width: 1%;"></div></div>
      <span class="count">1%</span>
    </div>
  </div>
</div>

<div class="review_box">
            <div class="review_card">
            <div class="review_profile">
                <img src="../../images/Image maker 2.jpg" alt="">
        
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
                <img src="../../images/download (3).jpg" alt="">
        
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
                <img src="../../images/Image maker 2.jpg" alt="">
        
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
