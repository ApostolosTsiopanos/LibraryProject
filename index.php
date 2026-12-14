<?php
$pageTitle = 'Library - Home';
$pageStyles = ['styles.css', 'index.css'];
$pageScripts = ['main.js'];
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
<?php require __DIR__ . '/frontend/pages/shared/footer.php'; ?>