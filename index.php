<?php
require_once "functions.php";
            $courses = [
                [  
            "title" => "Html Basics",
            "description" => "Learn HTML basics and start building web pages",
            "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR3Z1G6ECJDD5anmWpcgUTZcRLXVT3ITg2ikez6gVod7Q&s=10",
            "alt" => "Html code",
            "class" => "html",
            "category" => [
                 "Level" => "Beginner",
                  "Length" => "6 weeks"
                ]
             ],

             [
                "title" => "CSS for styling",
                "description" => "Learn CSS to style and enhance web pages",
                "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQvv7OXR4OWVoTsA_JfzIyagYHwBAhwVQkiwiA0vpFigw&s=10",
                "alt" => "css logo",
                "class" => "css",
                "category" => [
                    "Level"=> "Beginner",
                    "Length" => "4 weeks"
                 ]
            ],

            [
                "title" => "JS for programming",
               "description" => "Begin your web development journey with our JavaScript course.",
               "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTl7iuikVlI5q6zhjaAzwUVXnkUSUa5kxiBHt_0tENWLQ&s=10",
               "alt" => "js logo",
               "class" => "js",
               "category"    => [
                  "Level"  => "Intermediate",
                  "Length" => "9 weeks"
                  ]
                ]
            ];
            
            $beginnerCourses = getCoursesByLevel($courses, "Beginner");
            $courseSummaries = getCourseSummaries($courses);
            $totalWeeks = getTotalWeeks($courses);
        ?>

<!DOCTYPE html>
<html>  
<head>
    <title>Workshop 1</title>
    <link rel="stylesheet" href="style.css">   
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
</head>
<body>
    <header> 
        <div class="brand">
        <h1> Student Learning Platform</h1>
        <p> Learn. Build. Grow </p>
    </div>
     

     <nav> 
        <ul>
            <li><a href="#home">Home</a>
            <li><a href="#courses">Courses</a>
            <li><a href="#resources">Resources</a>
            <li><a href="#contact">Contact</a>
        </ul>
     </nav>
 </header>


    <main id = "home">
        <!-- Sidebar -->
<aside class="side-panel">

    <div class="side-card">
        <h2>Announcements</h2>

        <h3>Workshop 1 due Friday</h3>
        <p>Deploy your final site to the student server before the deadline.</p>

        <h3>New video lessons</h3>
        <p>Flexbox and Grid walkthroughs have been added to the Media Lab.</p>
    </div>

    <div class="side-card">
        <h2>Quick Links</h2>

        <ul>
            <li><a href="#courses">All courses</a></li>
            <li><a href="#video">Media Lab</a></li>
            <li><a href="#">Reference guides</a></li>
            <li><a href="#home">Back to top</a></li>
        </ul>
    </div>

</aside>

        <section class="hero" id="home">
        <h2> A smart way to learn </h2>
        <p> Welcome to Learn Best where you get everything to study in one place. Learn today Lead tomorrow with
            out courses, study guides, and video lessons
        </p>

        <a href> 
        </a>   
        </section>

        <!-- Courses-->
        <section  id = "courses"> 
            <h2 class="section title"> Our Courses</h2>
            <p class = "section intra"> Pick a class you wanna explore </p>
       
       <?php foreach ($courses as $course): ?>
        <article class="<?= $course["class"] ?>">
                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>"> <br>
                 <h3 class="<?= $course["class"] ?> topic"><?= $course["title"] ?></h3>
                 <p class="<?= $course["class"] ?> course"><?= $course["description"] ?></p>
        </article>
       <?php endforeach; ?>


       <!-- Beginner Courses -->
       <h2>Beginner Courses</h2>

       <?php foreach ($beginnerCourses as $course): ?>
           <article class="<?= $course["class"] ?>">
               <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>"> <br>
               <h3 class="<?= $course["class"] ?> topic"><?= $course["title"] ?></h3>
               <p class="<?= $course["class"] ?> course"><?= $course["description"] ?></p>
           </article>
       <?php endforeach; ?>

       <!-- Course at a glance -->
       <h2>Course at a glance</h2>
       <ul>
           <?php foreach ($courseSummaries as $line): ?>
               <li><?= $line ?></li>
           <?php endforeach; ?>
       </ul>

       <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
   </section>

             

            <!-- Learning Resources -->

            <section class="resources">
                <h2 class = "topic"> Learning Resources </h2>
                <p class = "topic intro"> Every thing you need in one place </p>

            <ul>
                <li> Study Notes </li>
                <li> Video Tutorials </li>
                <li> Practice Exercises </li>
                <li> Online Books </li>
            </ul>       
                
            </section>

            <!-- Video and Audio -->

            <section class="media">
                <h2> Video Lessons </h2>
                <section id="video">
               <h2>Watch and Learn</h2>

          <video width="400" controls>
             <source src="video.mp4" type="video/mp4">
               Your browser does not support the video tag.
        </video>
               </section>
                
            </section>

            <section id="audio">
                  <h2>Audio Learning</h2>
                     <p>Listen improve.</p>

                     <audio controls>
              <source src="audio.mp3" type="audio/mpeg">
                         </audio>
              </section>


        <!-- Footer -->
 
        <footer class="footer"> 
            <div class="footer section">
                <div class="footer logo"> </div>
                <p> Providing high-quality solutions and templates </p>     
            </div>

            <div class="footer link">
                <h3> Explore </h3>
                <ul>
                    <li> <a href="#courses">Courses</a></li>
                    <li> <a href="media">Media</a></li>
                    <li> <a href="resources"> Resources </a></li>
                </ul>    
            </div>

            <div class="footer link">
                <h3> Contact us </h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Our Team</a></li>

                </ul>
            </div>

        <div class="footer-bottom">
          <p>© 2024 Your Company. Privacy Policy | Terms of Service</p>

            <div class="social-links">
                <a href="#">Facebook</a>
                <a href="#">Twitter</a>
                <a href="#">LinkedIn</a>
        </div>
    </div>
        </footer>


         </section>

    
    </main>


        
</body>
</html>

