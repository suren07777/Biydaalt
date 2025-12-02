<?php
include "db.php"; // MySQL холболт
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wizarding World</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom CSS INLINE -->
    <style>
        /* GLOBAL SETTINGS */

        body {
            background-image: url("image/background.png");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: "Cinzel", serif;
        }

        p {
            font-size: 18px;
            line-height: 1.6;
        }

        /* NAVBAR */

        .navbar-brand {
            font-size: 26px;
        }

        .navbar-nav .nav-link {
            color: white !important;
            transition: 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #d1b272 !important;
        }

        /* HOME / HERO SECTION */

        .sectionOne {
            height: 100vh;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 80px;
            color: white;
            gap: 40px;
        }

        .firstSection {
            flex: 1;
            max-width: 600px;
        }

        .firstSection h3 {
            font-size: 70px;
            color: #d1b272;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .firstSection p {
            font-size: 20px;
            margin-bottom: 40px;
            color: #f5f5f5;
        }

        .songolt {
            margin-bottom: 60px;
        }

        .songolt1,
        .songolt2 {
            color: white;
            font-size: 18px;
            padding: 10px 20px;
            border: 2px solid #d1b272;
            border-radius: 5px;
            margin-right: 15px;
            display: inline-block;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
        }

        .songolt1:hover,
        .songolt2:hover {
            background-color: #d1b272;
            color: black;
            box-shadow: 0 0 15px #d1b272;
        }

        .stats {
            display: flex;
            gap: 60px;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            color: #d1b272;
            font-size: 36px;
            font-weight: bold;
        }

        .stat-label {
            color: white;
            font-size: 20px;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image img {
            width: 70%;
            height: auto;
            border: none;
            box-shadow: none;
            background: transparent;
            display: block;
        }


        /* STORY SECTION */

        .story {
            width: 100%;
            padding: 100px 0;
            color: white;
        }

        .story_main {
            display: flex;
            align-items: center;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 40px;
        }

        .story_main .image img {
            width: 600px;
            max-width: 90%;
        }

        .story_main .story_text {
            max-width: 600px;
        }

        .story_main .story_text h1 {
            color: #d1b272;
            font-size: 55px;
            margin-bottom: 15px;
        }

        .story_main .story_text h3 {
            font-size: 28px;
            margin-bottom: 25px;
        }

        .story_main .story_text p {
            text-align: justify;
            line-height: 1.8;
        }

        .story_btn {
            background: #d1b272;
            padding: 12px 25px;
            text-decoration: none;
            color: black;
            display: block;
            width: fit-content;
            margin: 30px auto 0;
            border-radius: 5px;
            transition: 0.3s;
        }

        .story_btn:hover {
            background: #bfa05a;
            box-shadow: 0 0 10px #d1b272;
        }

        /* CHARACTERS SECTION */

        .characters {
            width: 100%;
            padding: 80px 0;
        }

        .characters h1 {
            color: #d1b272;
            font-size: 55px;
            text-align: center;
            margin-bottom: 40px;
        }

        .character_container {
            width: 95%;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .character_box {
            box-shadow: 0 0 10px white;
            border-radius: 8px;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.6);
            transition: 0.3s;
        }

        .character_box:hover {
            transform: translateY(-5px);
        }

        .character_image img {
            width: 100%;
            height: 340px;
            object-fit: cover;
        }

        .character_info h2 {
            color: white;
            text-align: center;
            margin: 15px 0;
        }

        .character_btn {
            display: flex;
            justify-content: center;
            background: #d1b272;
            text-decoration: none;
            color: black;
            padding: 8px 15px;
            margin: 0 70px 20px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .character_btn:hover {
            background: #bfa05a;
        }

        /* SPELL SECTION */

        .spell {
            width: 100%;
            padding: 80px 0;
        }

        .spell h1 {
            color: #d1b272;
            font-size: 55px;
            text-align: center;
            margin-bottom: 40px;
        }

        .spell_container {
            width: 95%;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .spell_box {
            box-shadow: 0 0 10px white;
            border-radius: 5px;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.6);
            transition: 0.3s;
        }

        .spell_box:hover {
            transform: translateY(-5px);
        }

        .spell_image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .spell_info h2 {
            color: white;
            text-align: center;
            padding: 15px 0;
        }

        /* HOUSES SECTION */

        .houses {
            width: 100%;
            padding: 80px 0;
        }

        .houses h1 {
            color: #d1b272;
            font-size: 55px;
            text-align: center;
            margin-bottom: 50px;
        }

        .houses_image_box {
            width: 95%;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .houses_image {
            position: relative;
            overflow: hidden;
            background: black;
            text-align: center;
            border-radius: 5px;
        }

        .houses_image img {
            width: 100%;
            transition: 0.4s;
        }

        .houses_image:hover img {
            opacity: 0.3;
            transform: scale(1.05);
        }

        .houses_image h3 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #d1b272;
            font-size: 30px;
            opacity: 0;
            transition: 0.3s;
            text-align: center;
            width: 90%;
        }

        .houses_image p {
            position: absolute;
            bottom: 90px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            width: 80%;
            opacity: 0;
            font-size: 16px;
            transition: 0.3s;
        }

        .houses_btn {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            opacity: 0;
            color: black;
            background: #d1b272;
            padding: 8px 25px;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
        }

        .houses_image:hover h3,
        .houses_image:hover p,
        .houses_image:hover .houses_btn {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* FOOTER */

        footer {
            background-color: #111;
            color: #d1b272;
            font-size: 16px;
        }

        /* RESPONSIVE */

        @media (max-width: 992px) {
            .sectionOne {
                flex-direction: column;
                text-align: center;
                height: auto;
                padding: 100px 30px;
            }

            .border {
                order: -1;
                margin-bottom: 20px;
            }

            .firstSection h3 {
                font-size: 45px;
            }

            .firstSection p {
                font-size: 18px;
            }

            .stats {
                justify-content: center;
            }
        }

        @media (max-width: 600px) {
            .firstSection h3 {
                font-size: 36px;
            }

            .songolt1,
            .songolt2 {
                width: 100%;
                margin: 5px 0;
                text-align: center;
            }

            .border img {
                width: 100%;
            }

            .stat-number {
                font-size: 28px;
            }

            .stat-label {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <!-- ======= HEADER ======= -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand text-warning fw-bold" href="#">Wizarding World</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span><i class="fa-solid fa-bars" style="color: white;"></i></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-3">
                <li class="nav-item"><a class="nav-link active text-warning" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#Story">Story</a></li>
                <li class="nav-item"><a class="nav-link" href="#Characters">Characters</a></li>
                <li class="nav-item"><a class="nav-link" href="#Spell">Spell</a></li>
                <li class="nav-item"><a class="nav-link" href="#Houses">Houses</a></li>
            </ul>

            <!-- Админ товч – шинэ цонх нээнэ -->
            <a href="admin_login.php" target="_blank" class="btn btn-warning ms-3">
                Admin
            </a>
        </div>
    </div>
</nav>

    <!-- ======= HOME SECTION ======= -->
    <section class="sectionOne">
        <div class="firstSection">
            <h3>Welcome to the Wizarding World</h3>
            <p>
                Here, a world of wonder awaits you where you are a magnificent wizard, surrounded by magical adventures,
                mysterious legends, and enchanting journeys.
            </p>

            <nav class="songolt">
                <a class="songolt1" href="#Spell">Explore spells</a>
                <a class="songolt2" href="#Characters">Meet the Wizard</a>
            </nav>

            <div class="stats">
                <div class="stat">
                    <div class="stat-number">4</div>
                    <div class="stat-label">Houses</div>
                </div>
                <div class="stat">
                    <div class="stat-number">220+</div>
                    <div class="stat-label">Spells</div>
                </div>
                <div class="stat">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Characters</div>
                </div>
            </div>
        </div>

        <div class="hero-image">
            <img src="image/nuur.jpg" alt="Wizarding Image">
        </div>
    </section>

    <!-- ======= STORY SECTION ======= -->
    <div class="story" id="Story">
        <div class="story_main">
            <div class="image">
                <img src="image/story.png" alt="story image">
            </div>
            <div class="story_text">
                <h1>Story</h1>
                <h3>The Tale of the Three Brothers</h3>
                <p>
                    Long ago, when three brothers came face to face with Death, he granted them three magical objects:
                    an unbeatable wand, a stone that could call back the dead, and a cloak of invisibility.
                    Yet, violence and foolish desire led two of the brothers to ruin. Only the youngest, the wisest of
                    them,
                    was able to trick Death for many years with the cloak. In the end, he passed the cloak down to his
                    son
                    and met Death as an old friend, departing peacefully.
                </p>
            </div>
        </div>
        <a href="#" class="story_btn">Read More</a>
    </div>

    <!-- ======= CHARACTERS SECTION ======= -->
    <div class="characters" id="Characters">
    <h1>Character Highlight</h1>

    <div class="character_container">
        <?php
        $sql = "SELECT * FROM characters";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Хамгаалалттай хэвлэх
                $name  = htmlspecialchars($row['name']);
                $image = htmlspecialchars($row['image']);

                echo '<div class="character_box">';
                echo '  <div class="character_image">';
                echo '    <img src="image/' . $image . '" alt="' . $name . '">';
                echo '  </div>';
                echo '  <div class="character_info">';
                echo '    <h2>' . $name . '</h2>';
                echo '    <a href="#" class="character_btn">View Profile</a>';
                echo '  </div>';
                echo '</div>';
            }
        } else {
            echo '<p class="text-center text-light">No characters found.</p>';
        }
        ?>
    </div>
</div>

    <!-- ======= SPELL SECTION ======= -->
    <div class="spell" id="Spell">
        <h1>Master the Spell</h1>
        <div class="spell_container">
            <div class="spell_box">
                <div class="spell_image"><img src="image/shid1.png" alt="Lumos spell"></div>
                <div class="spell_info">
                    <h2>Lumos</h2>
                </div>
            </div>
            <div class="spell_box">
                <div class="spell_image"><img src="image/shid2.png" alt="Expelliarmus spell"></div>
                <div class="spell_info">
                    <h2>Expelliarmus</h2>
                </div>
            </div>
            <div class="spell_box">
                <div class="spell_image"><img src="image/shid3.png" alt="Stupefy spell"></div>
                <div class="spell_info">
                    <h2>Stupefy</h2>
                </div>
            </div>
            <div class="spell_box">
                <div class="spell_image"><img src="image/shid4.png" alt="Avada Kedavra spell"></div>
                <div class="spell_info">
                    <h2>Avada Kedavra</h2>
                </div>
            </div>
            <div class="spell_box">
                <div class="spell_image"><img src="image/shid5.png" alt="Wingardium spell"></div>
                <div class="spell_info">
                    <h2>Wingardium</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= HOUSES SECTION ======= -->
    <div class="houses" id="Houses">
        <h1>Hogwarts Houses</h1>
        <div class="houses_image_box">
            <div class="houses_image">
                <img src="image/house1.png" alt="Gryffindor">
                <h3>Gryffindor</h3>
                <p>Brave, courageous, daring students face challenges fearlessly and always stand up for justice.</p>
                <a href="#" class="houses_btn">See More</a>
            </div>
            <div class="houses_image">
                <img src="image/house2.png" alt="Slytherin">
                <h3>Slytherin</h3>
                <p>Ambitious, cunning, resourceful students seek power and achieve their goals cleverly.</p>
                <a href="#" class="houses_btn">See More</a>
            </div>
            <div class="houses_image">
                <img src="image/house3.png" alt="Hufflepuff">
                <h3>Hufflepuff</h3>
                <p>Loyal, hardworking, fair students value honesty, friendship, and patience.</p>
                <a href="#" class="houses_btn">See More</a>
            </div>
            <div class="houses_image">
                <img src="image/house4.png" alt="Ravenclaw">
                <h3>Ravenclaw</h3>
                <p>Intelligent, creative, wise students love learning and exploring knowledge.</p>
                <a href="#" class="houses_btn">See More</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap Footer -->
    <footer class="bg-dark text-light text-center py-4 mt-5">
        <div class="container">
            <div class="mb-3">
                <a href="#" class="text-warning mx-2"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-warning mx-2"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-warning mx-2"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-warning mx-2"><i class="fab fa-youtube"></i></a>
            </div>
            <p class="mb-0">&copy; 2025 Wizarding World. All rights reserved.</p>
            <small class="text-secondary">Crafted with magic &amp; Bootstrap ✨</small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>