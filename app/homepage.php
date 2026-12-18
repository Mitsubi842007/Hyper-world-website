<?php
include 'database.php';
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hyper World - Home</title>


    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="settings.css">
</head>

<body>
    <?php
    echo "Database connected!";
    ?>
    <!-- SIDEBAR: active means the sidebar starts closed. -->
    <div class="sidebar active" id="sidebar">
        <button id="btn" type="button" aria-label="Toggle menu">
            <i class="bx bx-menu"></i>
        </button>
        <div class="logo-content">
            <div class="logo">
                <i class="bx bx-star"></i>
                <div class="logo-name">Hyper world<small>MENU</small></div>
            </div>
        </div>
        <!-- here is every menu names / links -->
        <ul class="navList">
            <li>
                <a href="homepage.php" class="selected">
                    <i class="bx bxs-home"></i>
                    <span class="links_name">TOP</span>
                </a>
            </li>
            <li>
                <a href="#gallery">
                    <i class="bx bx-grid-alt"></i>
                    <span class="links_name">Gallery</span>
                </a>
            </li>
            <li>
                <button type="button" disabled>
                    <i class="bx bx-group"></i>
                    <span class="links_name">Characters</span>
                </button>
            </li>
        </ul>
        <!-- my social media links. -->
        <div class="sidebar-bottom">
            <div class="sidebar-text">
                <h2>my social links.</h2>
                <p>check them out!</p>
            </div>
            <div class="social-boxes">
                <a class="social-box" href="https://discord.com/users/844851964620832781" aria-label="Discord">
                    <i class="bx bxl-discord-alt"></i>
                </a>
                <a class="social-box" href="https://www.youtube.com/@hyper_alexyt19" aria-label="YouTube">
                    <i class="bx bxl-youtube"></i>
                </a>
                <a class="social-box" href="https://www.tiktok.com/@hyper_alexyt19" aria-label="TikTok">
                    <i class="bx bxl-tiktok"></i>
                </a>
                <a class="social-box" href="https://github.com/Mitsubi842007" aria-label="GitHub">
                    <i class="bx bxl-github"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- PAGE: keep the top bar and banner inside home_content. -->
    <div class="home_content">
        <div class="top-bar">
            <p>Hyper World <span>/ Art Studio</span></p>
        </div>
        <main class="page-content">
            <p class="small-title">Hyper@team</p>
            <h1>Characters page<span>.</span></h1>
            <p class="intro-text">Every character on one page.</p>
            <!-- BANNER: text on the left and three fixed images on the right. -->
            <section class="character-banner">
                <div class="banner-text">
                    <p class="small-title">HYPER WORLD COLLECTION</p>
                    <h2 id="banner-title">character<br>banner.</h2>
                    <p>Each character.<br>A new story to tell.</p>
                </div>
                <!--here comes the characters on the banner also known as the Top checkpoint-->
                <!--will make a character's carousell -->
                <!--every 3 characters will be shown here and will change every 15 seconds refreshing with new characters with new javascript-->
                <div class="banner-characters">
                    <img class="character-left" src="afbeeldingen/darkzhen.png" alt="Darkzhen">
                    <img class="character-middle" src="afbeeldingen/suit mitsubi.png" alt="Mitsubi">
                    <img class="character-right" src="afbeeldingen/street clothes kai.png" alt="Kai">
                </div>
            </section>
        </main>
        <div class="button-links">
            <button class="button-background" type="button" onclick="window.location.href='homepage.php';">READ
                CHAPTERS</button>
            <button class="button-background" type="button"
                onclick="window.location.href='homepage.php';">INFORMATION</button>
        </div>
        <div class="space-between">
        </div>
        <!-- Gallery -->
        <section class="gallery" id="gallery">
            <div class="gallery-title">
                <h1>Gallery</h1>
                <h2>All characters are shown here!</h2>
            </div>
            <!-- filter options -->
            <div class="gallery-controls">
                <div class="search-bar">
                    <input type="search" id="searchInput" placeholder="Search..." aria-label="Search">
                    <button type="button">Search</button>
                </div>
                <!-- filter character -->
                <select id="character" name="character-list" aria-label="Character">
                    <option value="all">All characters</option>
                    <option value="mitsubi">Mitsubi</option>
                    <option value="darkzhen">Darkzhen</option>
                </select>
                <!-- filter category -->
                <select id="category" name="category-list" aria-label="Category">
                    <option value="all">All categories</option>
                    <option value="clothes">Clothes</option>
                    <option value="armor">Armor</option>
                </select>
                <!-- filter teams -->
                <select id="team" name="team-list" aria-label="Team">
                    <option value="all">All teams</option>
                    <option value="hyper">Hyper World</option>
                </select>
                <!-- add character -->
                <button class="add-character" type="button">
                    <i class="bx bx-plus"></i>
                    Add Character
                </button>
            </div>
            <!-- the cards from the characters -->
            <!-- a row shows 4 characters   -->
            <div class="gallery-grid" id="galleryGrid">
                <button class="character-card" commandfor="mitsubi" command="show-modal">
                    <img class="card-image" src="afbeeldingen/placeholder.jpg" alt="">
                    <span class="card-name">test name</span>
                    <span class="card-outfit">test outfit</span>
                </button>
            </div>

    </div>
    <!-- this javascript loads before the html/css is fully loaded -->
    <script src="javascript.js"></script>
</body>

</html>
</body>

</html>