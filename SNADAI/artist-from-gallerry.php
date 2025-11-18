<?php $head_title="Artist From Gallerry || SNADAI"?>
<?php require_once('parts/layout/top-layout.php'); ?>
<?php require_once('parts/header/header4.php'); ?>
<?php
$page_title = "Artist From Gallerry";

?>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
    color: #333;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

/* Page Sections */
.top-gallery-section {
    display: flex;
    gap: 40px;
    align-items: center;
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.top-gallery-section .gallery-image {
    flex-basis: 60%;
}

.top-gallery-section .gallery-image img {
    width: 100%;
    height: auto;
    border-radius: 8px;
}

.gallery-details {
    flex-basis: 40%;
    text-align: right;
}

.gallery-details h2 {
    font-size: 2.5em;
    font-weight: 300;
    margin-top: 0;
}

.current-show {
    margin: 20px 0;
}

.current-show p:first-child {
    font-size: 0.9em;
    color: #666;
}

.current-show p strong {
    font-size: 1.1em;
    color: #000;
}

.view-artists-btn {
    display: inline-block;
    background: #222869;
    color: #fff;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
}


.view-artists-btn:hover, .view-details-btn:hover {
    background-color: #D19223

;
}

/* Browse Galleries Section */
.browse-section {
    margin-top: 40px;
}

.browse-section h2 {
    font-size: 2em;
    font-weight: bold;
    margin-bottom: 20px;
}

.browse-galleries-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.gallery-card {
    background-color: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.gallery-card img {
    width: 100%;
    height: auto;
    margin: 15px 0;
    border-radius: 5px;
}

.gallery-card h3 {
    font-size: 1.2em;
    margin: 0;
}

.gallery-card p {
    font-size: 0.9em;
    color: #666;
    margin-bottom: 10px;
}

.card-buttons {
    display: flex;
    justify-content: space-between;
}
</style>

 
        <section class="top-gallery-section">
            <div class="gallery-image">
                <img src="assets/img/gallery/1.jpg" alt="Limkokwing Gallery Interior">
            </div>
            <div class="gallery-details">
                <h2>Limkokwing Gallerry</h2>
                <div class="current-show">
                    <p>Current Show</p>
                    <p><strong>Limkokwing Gallerry with SNADAI Website - Cambodia</strong></p>
                    <p>Phnom Penh, Nov 01 - Nov 07</p>
                </div>

            </div>
        </section>

        <section class="browse-section container">
            <h2>Browse Galleries</h2>
            <div class="browse-galleries-grid">
                <div class="gallery-card">
                    <img src="uploads/111.jpg" alt="Popo and Kupa Gallery Interior">
                    <h3>Artist A</h3>
                    <p>Cambodia since 2018</p>
                    <div class="card-buttons">
                      
                      <button class="view-artists-btn" onclick="window.location.href='artist-details.php'" title="View this artist's details">
    View Artist
</button>


                    </div>
                </div>

                <div class="gallery-card">
                    <img src="uploads/222.jpg" alt="Popo and Kupa Gallery Interior">
                    <h3>Artist B</h3>
                    <p>Cambodia since 2018</p>
                    <div class="card-buttons">
                        
                      <button class="view-artists-btn" onclick="window.location.href='artist-details1.php'" title="View this artist's details">
    View Artist
</button>                    </div>
                </div>

                <div class="gallery-card">
                    <img src="uploads/222.jpg" alt="Popo and Kupa Gallery Interior">
                    <h3>Artist C</h3>
                    <p>Cambodia since 2018</p>
                    <div class="card-buttons">
                       
                      <button class="view-artists-btn" onclick="window.location.href='artist-details2.php'" title="View this artist's details">
    View Artist
</button>                    </div>
                </div>
                <div class="gallery-card">
                    <img src="uploads/222.jpg" alt="Popo and Kupa Gallery Interior">
                    <h3>Artist D</h3>
                    <p>Cambodia since 2018</p>
                    <div class="card-buttons">
                        
                      <button class="view-artists-btn" onclick="window.location.href='artist-details3.php'" title="View this artist's details">
    View Artist
</button>                    </div>
                </div>
                <div class="gallery-card">
                    <img src="uploads/222.jpg" alt="Popo and Kupa Gallery Interior">
                    <h3>Artist E</h3>
                    <p>Cambodia since 2018</p>
                    <div class="card-buttons">
                        
                      <button class="view-artists-btn" onclick="window.location.href='artist-details4.php'" title="View this artist's details">
    View Artist
</button>                    </div>
                </div>
                <div class="gallery-card">
                    <img src="uploads/222.jpg" alt="Popo and Kupa Gallery Interior">
                    <h3>Artist F</h3>
                    <p>Cambodia since 2018</p>
                    <div class="card-buttons">
                       
                      <button class="view-artists-btn" onclick="window.location.href='artist-details5.php'" title="View this artist's details">
    View Artist
</button>                    </div>
                </div>

            </div>
        </section>
    

<?php require_once('parts/footer/footer.php'); ?>
<?php require_once('parts/layout/bottom-layout.php'); ?>