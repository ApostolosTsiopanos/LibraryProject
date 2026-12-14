<?php
$pageTitle = 'Library - Home';
$pageStyles = ['styles.css', 'index.css'];
$pageScripts = ['main.js', 'index.js'];
require __DIR__ . '/frontend/pages/shared/header.php';
?>
    <main class="home-page">

        <!-- -->
        <section class="home-hero" aria-labelledby="hero-title">
            <div class="home-hero__copy">

                <p class="eyebrow">A place for your next chapter</p>
                <h1 id="hero-title">Find your next favorite place.</h1>

                <p class="home-hero__description">
                    Settle into a story, discover a fresh perspective, and make room for the small moments that stay with you.
                </p>

                <p class="home-hero__note">Come curious. Leave with a story to tell.</p>

            </div>

            <img class="home-hero__image" src="<?= BASE_URL ?>imgs/cozy-winter-library.avif" alt="Cozy winter library reading room">
        </section>

        <section class="community-section" aria-labelledby="community-title">
            <div class="community-section__inner">
                <img class="community-section__image" src="<?= BASE_URL ?>imgs/christmas-book-tree.webp" alt="A Christmas tree made from books">
                
                <div class="community-section__copy">
                    
                    <p class="eyebrow">More than books</p>
                    <h2 id="community-title">A little room to belong.</h2>
                    <p>Bring a question, a recommendation, or just a little time. There is always room for a good story and the people who share it.</p>
                
                </div>
            </div>
        </section>

        <section class="visit-section" aria-labelledby="visit-title">
            <div class="section-inner">
                <p class="eyebrow">Come as you are</p>
                <h2 id="visit-title">Find your way to a local library.</h2>
                <div class="visit-section__content">
                    <div class="visit-section__details">
                        <h3>Public Central Library of Larissa</h3>
                        <p>“Konstantinos Koumas”</p>
                        <address>28ης Οκτωβρίου 9<br>Larissa, Greece</address>
                        <a class="map-link" href="https://www.openstreetmap.org/?mlat=39.63804&amp;mlon=22.42068#map=17/39.63804/22.42068" target="_blank" rel="noopener noreferrer">Open directions <span aria-hidden="true">↗</span></a>
                    </div>
                    <div id="library-map" class="map-frame" role="region" aria-label="Map showing the Public Central Library of Larissa"></div>
                </div>
            </div>
        </section>
    </main>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<?php require __DIR__ . '/frontend/pages/shared/footer.php'; ?>