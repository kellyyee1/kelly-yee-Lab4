<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelly Yee's Homepage</title>
    <link rel="stylesheet" href="index-style.css">
</head>
<body>
    <div id="wrapper">
<header>
    <div id="header-content">
        <img src="photo.jpg" alt="Kelly Yee" width="200" class="profile-photo">

    <div id="header-text">
    <h1> Kelly Yee</h1>
    <p class="tagline">- Computer Science Student<br>- Problem Solver<br>- Ambitious Learner</p>
    </div>
    <div class="clear"></div>
    </div>
</header>

    <!-- Self-introduction --> 
<section id="about">
    <h2>About Me</h2>
    <p> Hi! My name is Kelly Yee, a 3rd-year computer science student attending the University of the Pacific. I enjoy building things with code, exploring new technologies, and collaborating with others on creative projects. Outside of school, I am always looking for new challenges that push my skills further.</p>
</section>

    <!-- Major & Concentration --> 
<section id="academics">
    <h2>Major &amp; Concentration</h2>
    <ul>
    <li> Major: Computer Science</li>
    <li> Minor: Data Science</li>
    <li> Concentration: Artificial Intelligence</li>
    </ul>
</section>

    <!-- Courses -->
<section id="courses">
    <h2>Courses Taken</h2>
    <ul>
    <li>COMP 157 Design and Analysis of Algorithms</li>
    <li>COMP 159 Computer Game Technologies</li>
    <li>COMP 162 Data Analytics Programming </li>
    <li>COMP 253 Virtual Reality</li>
    <li>COMP 270 Secure Software Systems </li>
    <li>COMP 293A Human/Brain Machine Interface </li>
    <li>COMP 264 Storytelling and Visualization </li>
    </ul>
</section>

     <!-- Projects -->
<section id="projects">
     <h2>Projects</h2>
    <div class="project">
        <h3>Jump-It</h3>
        <p>Designed and built a 2D Platformer game in Java using object-oriented design. The goal of this game was for the player to reach (jump) to the top within a number of jumps and lives.</p>
    </div>
    <div class="project">
        <h3>Asteroid Hunter</h3>
        <p>Created an arcade shooter game in Godot with real-time gameplay and UI elements. Asteroid Hunter is a strategic, yet thrilling game where the player needs to avoid obstacles (asteroids), shoot them down, and try to collect coins to upgrade their ship's defense or attacks.</p>
    </div>
    <div class="project">
        <h3>Critter Bash</h3>
        <p>Developed a multiplayer party game collection in Unity (C#) featuring multiple mini-games: Cup Shuffle, Knock-off, Tug-of-War, and more. Supports 4 simultaneous players with individual controls, on-screen instructions, countdown timers, and a scoring system that tracks performance and displays winners after each game.  </p>
    </div>
</section>

    <!-- Interests & Hobbies -->
<section id="interests">
    <h2>Interests &amp; Hobbies</h2>
    <ul>
        <li>Video Games</li>
        <li>Badminton</li>
        <li>Traveling</li>
        <li>Cooking &amp; Baking</li>
        <li>Listening to Music</li>
        <li>Chess</li>
        <li>Coding</li>
    </ul>
</section>

    <!-- Fun Fact -->
    <section id="fun-fact">
        <h2>Fun Fact About Me</h2>
        <p>I come from a large extended family, and I am the youngest of three sisters. My sisters are 6 and 9 years older than me, so I always had someone to look up to. Fun fact within a fun fact: my eldest sister is actually the one who gave me my name.</p>
    </section>

    <!-- Monthly Calendar -->
    <section id="Calendar">
        <h2>Monthly Calendar</h2>
        <?php 
        date_default_timezone_set('America/Los_Angeles');
        $month = date('n');
        $year = date('Y');
        $monthName = date('F');
        $firstDay = mktime(0, 0, 0, $month, 1, $year);
        $startDay = date('w', $firstDay);
        $totalDays = date('t', $firstDay);
        $today = date('j');

        echo "<p><strong>$monthName $year</strong></p>";
        echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; margin-top:1rem; width:90%; table-layout:fixed;'>";
        echo "<tr>
                <th>Sun</th>
                <th>Mon</th>
                <th>Tue</th>    
                <th>Wed</th>
                <th>Thu</th>    
                <th>Fri</th>    
                <th>Sat</th>
            </tr>";
        echo "<tr>";

        for ($i = 0; $i < $startDay; $i++) {
            echo "<td></td>";
        }

        $currentDay = 1;
        $cellCount = $startDay;

        while ($currentDay <= $totalDays) {
            if($cellCount % 7 == 0 && $cellCount != 0) {
                echo "</tr><tr>";
            }
            if ($currentDay == $today) {
                echo "<td style='background-color: #5b8dee; color:#fff; font-weight:bold;'>$currentDay</td>";
            } else {
                echo "<td>$currentDay</td>";
            }
            $currentDay++;
            $cellCount++;
        }

        while ($cellCount % 7 != 0) {
            echo "<td></td>";
            $cellCount++;
        }

        echo "</tr></table>";
    ?>
    </section>

    <section id="files">
    <h2>Project Files</h2>
    <ul>
    <?php
        $files = scandir('.');
        foreach ($files as $file) {
            if ($file != '.' && $file != '..') {
                echo "<li>$file</li>";
            }
        }
    ?>
    </ul>
    </section>

    <section id ="course-list">
    <h2>Course List</h2>
    <ul>
    <?php
        $filename = 'courses.txt';
        if (file_exists($filename)) {
            $courses = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($courses as $course) {
                echo "<li>" . htmlspecialchars($course) . "</li>";
            }
        } else {
            echo "<li>courses.txt not found.</li>";
        }
        ?>
    </ul>
    </section>

    <!-- Contact Form -->
    <section id="contact">
        <h2>Contact Me</h2>
        <form action="process.php" method="post">
            <div class="form-group">
                <label for="name">Name: <span style="color:#f87171;">*Required</span></label>
                <input type="text" id="name" name="name" placeholder="Enter your name">
            </div>
            <div class="form-group">
            <label for="email">Email: <span style="color:#f87171;">*Required</span></label>
            <input type="email" id="email" name="email" placeholder="Enter your email">
            </div>
            <div class="form-group">
            <label for="message">Message: <span style="color:#f87171;">*Required</span></label>
            <textarea id="message" name="message" rows="4" placeholder="Enter your message"></textarea>
            </div>
            <button type="submit">Submit</button>
            </form>
        </section>

    </div>
</body>
</html>