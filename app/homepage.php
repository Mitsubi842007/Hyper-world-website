<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hyper World - Home</title>

    <!-- The same icon library as in your old code. -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="settings.css">
</head>

<body>

    <!-- SIDEBAR: active means the sidebar starts closed. -->
    <div class="sidebar active" id="sidebar">
        <button id="btn" type="button" aria-label="Menu openen of sluiten" aria-controls="sidebar"
            aria-expanded="false">
            <i class="bx bx-menu" aria-hidden="true"></i>
        </button>

        <div class="logo-content">
            <div class="logo">
                <i class="bx bx-star" aria-hidden="true"></i>
                <div class="logo-name">Hyper world<small>MENU</small></div>
            </div>
        </div>

        <!-- here is every menu names / links -->
        <ul class="navList" aria-label="Menu">
            <li>
                <a href="homepage.php" class="selected" aria-label="Home" aria-current="page">
                    <i class="bx bxs-home" aria-hidden="true"></i>
                    <span class="links_name">TOP</span>
                </a>
            </li>
            <li>
                <button type="button" disabled aria-label="Galerij - nog niet beschikbaar">
                    <i class="bx bx-grid-alt" aria-hidden="true"></i>
                    <span class="links_name">Gallery</span>
                </button>
            </li>
            <li>
                <button type="button" disabled aria-label="Personages - nog niet beschikbaar">
                    <i class="bx bx-group" aria-hidden="true"></i>
                    <span class="links_name">Characters</span>
                </button>
            </li>
        </ul>

        <!-- my social media links. -->
        <div class="sidebar-bottom">
            <div class="sidebar-text">
                <h2>my social links.</h2>
                <p>check them out!.</p>
            </div>
            <div class="social-boxes">
                <a class="social-box" href="https://discord.com/users/844851964620832781" aria-label="Discord">
                    <i class="bx bxl-discord-alt" aria-hidden="true"></i>
                </a>
                <a class="social-box" href="https://www.youtube.com/@hyper_alexyt19" aria-label="YouTube">
                    <i class="bx bxl-youtube" aria-hidden="true"></i>
                </a>
                <a class="social-box" href="https://www.tiktok.com/@hyper_alexyt19" aria-label="TikTok">
                    <i class="bx bxl-tiktok" aria-hidden="true"></i>
                </a>
                <a class="social-box" href="https://github.com/Mitsubi842007" aria-label="GitHub">
                    <i class="bx bxl-github" aria-hidden="true"></i>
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
            <p class="intro-text">Every characters on one page.</p>

            <!-- BANNER: text on the left and three fixed images on the right. -->
            <section class="character-banner" aria-labelledby="banner-title">
                <div class="banner-text">
                    <p class="small-title">HYPER WORLD COLLECTION</p>
                    <h2 id="banner-title">character<br>banner.</span></h2>
                    <p>each character.<br>lays a new story to tell.</p>
                </div>
                <!--here comes the characters on the banner also known as the Top checkpoint-->
                <!--will make a character's carousell -->
                <!--every 3 characters will be shown here and will change every 15 seconds refreshing with new characters with new javascript-->
                <div class="banner-characters">
                    <img class="character-left" src="afbeeldingen/darkzhen.png" alt="Darkzhen">
                    <img class="character-middle" src="afbeeldingen/suit mitsubi.png" alt="Mitsubi">
                    <img class="character-right" src="afbeeldingen/street clothes kai.png" alt="kai">
                </div>
            </section>
        </main>
    </div>
    <!--here comes the gallery checkpoint-->
    <div class="gallery">
        <div class="gallery-title">
            <h1>Gallery</h1>

            <div class="gallery-subTitle">
                <h2>All characters are shown here!</h2>
            </div>
        </div>
        <form class="search-bar" role="search">
            <button type="submit">Search</button>
            <input type="search" id="searchInput" placeholder="Search..." aria-label="Search">
        </form>
        <div class="filter-characters">
            <select id="character" name="character-list">
                <option value="name">All characters shown</option>
                <option value="test1">test1</option>
                <option value="test2">test2</option>
                <option value="test3">test3</option>
            </select>
        </div>
        <div class="filter-category">
            <select id="character" name="character-list">
                <option value="name">All category shown</option>
                <option value="test1">test1</option>
                <option value="test2">test2</option>
                <option value="test3">test3</option>
            </select>
        </div>
        <div class="filter-teams">
            <select id="character" name="character-list">
                <option value="name">All teams shown</option>
                <option value="test1">test1</option>
                <option value="test2">test2</option>
                <option value="test3">test3</option>
            </select>
        </div>
        <div class="add-new-character">
            <button type="button" aria-label="Add new character">
                <i class="bx bx-plus" aria-hidden="true"></i>
                <span class="links_name">Add Character</span>
            </button>
        </div>
        <div class="gallery-grid" id="galleryGrid">
            <!--here comes the characters in the gallery-->
        </div>


    </div>
    <!-- this javascript loads before the html/css is fully loaded -->
    <script src="javascript.js"></script>
</body>

</html>