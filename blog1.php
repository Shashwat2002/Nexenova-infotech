<?php
if (isset($_POST['send'])) {
  $subject = "Contact Us";
  $name = $_POST['name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $to = "shshwtchauhan@gmail.com";
  $message = $_POST['message'];
  $data = "Name = " . $name . "\nEmail = " . $email . "\nPhone = " . $phone . "\nMessage = " . $message;
  $headers = "From: Nexenova Infotech <noreply@nexenovainfotech.online>\r\n";
  $headers .= "Reply-To: " . $email . "\r\n";
  
  if (mail($to, $subject, $data, $headers)) {
    echo "Thank You For Contacting Us.";
  } else {
    die("Something went wrong");
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8870592076814917"
     crossorigin="anonymous"></script>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="apple-touch-icon" sizes="57x57" href="/apple-icon-57x57.png">
<link rel="apple-touch-icon" sizes="60x60" href="/apple-icon-60x60.png">
<link rel="apple-touch-icon" sizes="72x72" href="/apple-icon-72x72.png">
<link rel="apple-touch-icon" sizes="76x76" href="/apple-icon-76x76.png">
<link rel="apple-touch-icon" sizes="114x114" href="/apple-icon-114x114.png">
<link rel="apple-touch-icon" sizes="120x120" href="/apple-icon-120x120.png">
<link rel="apple-touch-icon" sizes="144x144" href="/apple-icon-144x144.png">
<link rel="apple-touch-icon" sizes="152x152" href="/apple-icon-152x152.png">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-icon-180x180.png">
<link rel="icon" type="image/png" sizes="192x192"  href="/android-icon-192x192.png">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="96x96" href="/favicon-96x96.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="manifest" href="/manifest.json">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="/ms-icon-144x144.png">
<meta name="theme-color" content="#ffffff">

  <!-- 
    - primary meta tags
  -->
  <title>Nexenova Infotech</title>
  <meta name="title" content="Nexenova Infotech">
  <meta name="description" content="">

  <!-- 
    - favicon
  -->
 

  <!-- 
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;700&display=swap" rel="stylesheet">

  <!-- 
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- 
    - preload images
  -->
  <link rel="preload" as="image" href="logo.png">
  <link rel="preload" as="image" href="logo.png">
  <link rel="preload" as="image" href="logo.png">
  <link rel="preload" as="image" href="logo.png">

</head>

<body>

  <!-- 
    - #HEADER
  -->

  <header class="header" data-header>
    <div class="container">

      <a href="Logo (1).gif" class="logo">
        <img src="Logo (1).gif" width="74" height="24" alt="Adex home" class="logo-light">

        <img src="assets/images/l3.gif" width="74" height="24" alt="Adex home" class="logo-dark">
      </a>

      <nav class="navbar" data-navbar>

        <div class="navbar-top">
          <a href="Logo (1).gif" class="logo">
            <img src="Logo (1).gif" width="74" height="24" alt="Nexenova Infotech">
          </a>

          <button class="nav-close-btn" aria-label="close menu" data-nav-toggler>
            <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
          </button>
        </div>

        <ul class="navbar-list">

          <li>
            <a href="#" class="navbar-link">Home</a>
          </li>

          <li>
            <a href="#" class="navbar-link">About</a>
          </li>

          <li>
            <a href="https://forms.gle/YRqBaQL4B1mbVaNS6" class="navbar-link">Apply Now</a>
          </li>

          <li>
            <a href="https://forms.gle/Nvspq8yaK5MkDJkV7" class="navbar-link">Blog</a>
          </li>

          <li>
            <a href="#" class="navbar-link">Contact</a>
          </li>

        </ul>

        <div class="wrapper">
          <a href="nexenovainfotech@gmail.com" class="contact-link">nexenovainfotech@gmail.com</a>

      
        </div>

        <ul class="social-list">

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-twitter"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-facebook"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-dribbble"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li>
            <a href="#" class="social-link">
              <ion-icon name="logo-youtube"></ion-icon>
            </a>
          </li>

        </ul>

      </nav>

      <a href="https://forms.gle/YRqBaQL4B1mbVaNS6" class="btn btn-primary">Virtual internship </a>

      <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
        <ion-icon name="menu-outline" aria-hidden="true"></ion-icon>
      </button>

      <div class="overlay" data-nav-toggler data-overlay></div>

    </div>
  </header>





  <main>
    <article>

      <!-- 
        - #HERO
      -->

      <section class="section hero has-bg-image" aria-label="home"
        style="background-image: url('./assets/images/stats-bg.jpg')">
        <div class="container">

          <div class="hero-content">

            <h1 class="h1 hero-title"> Unleash the Power of Java with a Sprinkle of Spring Magic!</h1>

            <p class="hero-text">
              
             By Shashwat Chauhan
              
            </p>

            <div class="btn-wrapper">

              <a href="https://www.linkedin.com/in/shshwt/" class="btn btn-primary">Follow Me</a>

              <button id="talk" class="btn btn-primary">Contact Us</a>

                <button class="flex-btn">
              

            </div>

          </div>

          <div class="hero-slider" data-slider>

            <div class="slider-inner">
              <ul class="slider-container" data-slider-container>

                <li class="slider-item">

                  <figure class="img-holder" style="--width: 575; --height: 550;">
                    <img src="blog1 spring.gif" width="575" height="550" alt="" class="img-cover">
                  </figure>

                </li>

            


              </ul>
            </div>

            <button class="slider-btn prev" aria-label="slide to previous" data-slider-prev>
              <ion-icon name="arrow-back"></ion-icon>
            </button>

            <button class="slider-btn next" aria-label="slide to next" data-slider-next>
              <ion-icon name="arrow-forward"></ion-icon>
            </button>

          </div>

        </div>
      </section>




      <!-- 
        - #ABOUT
      -->

      <section class="about" aria-labelledby="about-label">
        <div class="container">

          <figure class="about-banner">
            <img src="blog1 sp2.gif" width="800" height="580" loading="lazy" alt="about banner"
              class="w-100">
             
          
          </figure>

          

          <div class="about-content">

            <p class="section-subtitle" id="about-label">the whirlwind tour of Java Spring Boot!</p>

            <h2 class="h2 section-title">
              "Step into the Spring Boot Wonderland: Where Java Magic Meets Simplicity!"
            </h2>

            <ul>

              <li class="about-item">
                <div class="accordion-card expanded" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Introduction:</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    Ah, Java Spring Boot! The magic potion that has turned the realm of Java development into a smooth, streamlined experience. You're a developer, and you've got a grand idea for an application. But oh no, the thought of wrestling with intricate configurations and endless setup sends shivers down your spine. Fear not, for Java Spring Boot swoops in like a hero in a cape to save the day!
                  </p>

                </div>
              </li>

              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Where Spring Boot Springs Up:</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    So, where's the best place to unleash the power of Spring Boot? Well, anywhere and everywhere, really! Whether you're building a web application, a RESTful API, a microservice, or even a cozy command-line app to count your coffee cups, Spring Boot is your trusty sidekick. It's like that Swiss Army knife you always wished for but designed exclusively for Java developers.
                  </p>

                </div>
              </li>

              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">The Birth of Spring Boot:</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    Why, you ask, was Spring Boot conjured into existence? Developers everywhere were crying out for help, weary from the labyrinthine path of setting up a Spring application. Spring Boot emerged from the chrysalis of the Spring Framework to simplify our lives. It wraps up all the Spring magic in a neat package, ready to roll with minimal configurations. It's like your Java application's spa day - relaxing, refreshing, and revitalizing!
                  </p>

                </div>
              </li>
              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Step-by-Step Spring Fling:</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    Alright, enough with the prelude! Let's dive into the enchanting world of Spring Boot with a step-by-step guide that's more entertaining than a circus show :-
                  </p>

                </div>
              </li>
              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Step 1: Setting the Stage - Project Initialization</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    You're about to embark on a magical journey, so fire up your favorite Java IDE or trusty terminal. Use Spring Initializr (like a modern-day magic spell) to create a new Spring Boot project. Pick your dependencies - web, data, security, and more. It's like choosing your party for an epic adventure.
                  </p>

                </div>
              </li>
              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Step 2: The Controller Dance - Handling Web Requests</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    Time to create a controller class. Think of it as the choreographer, handling all the dance moves (read: HTTP requests) with finesse. Use annotations to mark your methods like a dance floor, and Spring Boot will map those requests to the right moves. Voilà, your app is ready to boogie on the World Wide Dancefloor!
                  </p>

                </div>
              </li>

              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Step 3: Enchanting Data Spells - JPA and Databases</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    Spring Boot doesn't shy away from databases either. With Java Persistence API (JPA), you can seamlessly connect to databases without breaking a sweat. Define your data models, let Spring Boot handle the rest. It's like having a personal butler for your data!
                  </p>

                </div>
              </li>
              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Step 4: The Magic Spell - Running Your App</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    The moment of truth has arrived! Hit that run button, and Spring Boot's embedded server will spring to life. No need for complex server setups. Your app is up and running like a caffeinated squirrel, ready to take the world by storm!
                  </p>

                </div>
              </li>
              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Step 5: Show Me the Money - Actuator and Monitoring</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    Spring Boot even comes with an actuator, like a backstage pass to your app's inner workings. Monitor health, metrics, and other backstage secrets. It's like peeking behind the curtains without getting caught!
                  </p>

                </div>
              </li>

              <li class="about-item">
                <div class="accordion-card" data-accordion>

                  <h3 class="card-title">
                    <button class="accordion-btn" data-accordion-btn>
                      <ion-icon name="chevron-down-outline" aria-hidden="true" class="down"></ion-icon>

                      <spna class="span h5">Conclusion:</spna>
                    </button>
                  </h3>

                  <p class="accordion-content">
                    And there you have it, the whirlwind tour of Java Spring Boot! From its heroic origins to its dance with controllers and enchanting spells with databases, Spring Boot is your ultimate companion in the Java development universe. It's like having a loyal sidekick that handles the nitty-gritty so you can focus on the grand spectacle of creating awesome applications. So, grab your cape, slip on your coding gloves, and let the Spring Boot magic take you places you've only dreamed of!
                  </p>

                </div>
              </li>

            </ul>
            <figure class="about-banner">
            
               
                <img src="Hello (1).gif" width="800" height="580" loading="lazy" alt="about banner"
                class="w-100">
                
            </figure>

          </div>

        </div>
      </section>















  <!-- 
    - #FOOTER
  -->

  <footer class="footer">
    <div class="container grid-list">

      <div class="footer-brand">

        <a href="#" class="logo">
          <img src="Logo (1).gif" width="74" height="24" alt="Nexenova Infotech">
        </a>

        <p class="footer-text">
          &copy; 2023 Nexenova Infotech. <br> All rights reserved.
        </p>

        <ul class="social-list">

          <li>
            <a href="https://www.linkedin.com/company/nexenova-infotech/" class="social-link">
              <ion-icon name="logo-facebook"></ion-icon>
            </a>
          </li>

          <li>
            <a href="https://www.linkedin.com/company/nexenova-infotech/" class="social-link">
              <ion-icon name="logo-twitter"></ion-icon>
            </a>
          </li>

          <li>
            <a href="https://www.linkedin.com/company/nexenova-infotech/" class="social-link">
              <ion-icon name="logo-dribbble"></ion-icon>
            </a>
          </li>

          <li>
            <a href="https://www.linkedin.com/company/nexenova-infotech/" class="social-link">
              <ion-icon name="logo-instagram"></ion-icon>
            </a>
          </li>

          <li>
            <a href="https://www.linkedin.com/company/nexenova-infotech/" class="social-link">
              <ion-icon name="logo-youtube"></ion-icon>
            </a>
          </li>

        </ul>

      </div>

      <ul class="footer-list">

        <li>
          <p class="h4 footer-list-title">Get in Touch</p>
        </li>

        <li>
          <address class="footer-text">
            Lucknow, Uttar Pradesh, India
          </address>
        </li>

        <li>
          <a href="nexenovainfotech@gmail.com" class="footer-link">nexenovainfotech@gmail.com</a>
        </li>

       

      </ul>

      <ul class="footer-list">

        <li>
          <p class="h4 footer-list-title">Learn More</p>
        </li>

        <li>
          <a href="#" class="footer-link">Home </a>
        </li>

        <li>
          <a href="#" class="footer-link">About Us</a>
        </li>

        <li>
          <a href="#" class="footer-link">Blog  </a>
        </li>

        <li>
          <a href="#" class="footer-link">Terms of Use</a>
        </li>

        <li>
          <a href="#" class="footer-link">Privacy Policy</a>
        </li>

      </ul>

      <div class="footer-list">

        <p class="h4 footer-list-title">Our Newsletter</p>

        <p class="footer-text">
          Subscribe to our newsletter to get our news & deals delivered to you.
        </p>

        <form action="" class="input-wrapper">
          <input type="email" name="email_address" placeholder="Email Address" required class="input-field">

          <button type="submit" class="submit-btn">Join</button>
        </form>

      </div>

    </div>
  </footer>





  <!-- 
    - custom js link
  -->
  <script src="./assets/js/script.js"></script>

  <!-- 
    - ionicon
  -->
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>



  
  <script>
    function showoverlay() {
      document.querySelector("#ovrlay").classList.add("showOverlay");
      document.querySelector(".contactBox").classList.add("showBox");
    }
    
    function closeOverlay() {
      document.querySelector("#ovrlay").classList.remove("showOverlay");
      document.querySelector(".contactBox").classList.remove("showBox");
    }
  
    var contactBtn = document.querySelector("#contact");
    contactBtn.addEventListener("click", showoverlay);
    
    var talkBtn = document.querySelector("#talk");
    talkBtn.addEventListener("click", showoverlay);
    
    var cross = document.querySelector(".cross");
    cross.addEventListener("click", closeOverlay);
    
    var ocr = document.querySelector("#ovrlay");
    ocr.addEventListener("click", closeOverlay);
  </script>
  

</body>

</html>