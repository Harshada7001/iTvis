<!--<script src="https://cdn.tailwindcss.com"></script>-->
    <style>
  /* ==== GALLERY ==== */
.gallery-item-one {
    position: relative;
    overflow: hidden;
    /*border-radius: 12px;*/
    /*box-shadow: 0 6px 15px rgba(0,0,0,0.15);*/
}

.gallery-img {
    width: 100%;
    height: 550px;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.gallery-item-one:hover .gallery-img {
    transform: scale(1.08);
}

/* Overlay */
.gallery-overlay {
    position: absolute;
    inset: 0;
    background: rgba(40, 20, 70, 0.75);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    opacity: 0;
    transition: opacity 0.4s ease;
}

.gallery-item-one:hover .gallery-overlay {
    opacity: 1;
}

.gallery-content {
    position: absolute;
    bottom: 20px; /* place content at bottom */
    left: 50%;
    transform: translateX(-50%);
    text-align: center;
    color: #fff;
    width: 100%;
    padding: 0 10px;
}

.gallery-arrow {
    font-size: 24px;
    margin-bottom: 8px;
    cursor: pointer;
    display: inline-block;
    transform: rotate(-15deg);
    transition: transform 0.3s ease, color 0.3s ease;
}

.gallery-arrow:hover {
    transform: rotate(0deg) scale(1.2);
    color: #ffcc00;
}

.gallery-title {
    background: rgba(111, 98, 184, 0.9); /* purple bar */
    color: #fff;
    padding: 8px 16px;
    font-size: 18px;
    font-weight: 600;
    margin: 0 auto 8px auto;
    border-radius: 4px;
    display: inline-block;
    white-space: nowrap;
}

.gallery-btn {
    background: #000;
    color: #fff;
    border: none;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    margin: 0 auto;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.gallery-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}


/* ==== POPUP MODAL ==== */
.popup-modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.9);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 20px;
}

.popup-modal.show {
    display: flex;
}

.popup-content {
    max-width: 85%;
    max-height: 80vh;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    transition: transform 0.3s ease;
}

.popup-close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.3s ease;
}
.popup-close:hover { color: #f00; }

/* Popup Arrows */
.popup-prev,
.popup-next {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    font-size: 50px;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    padding: 12px;
    border-radius: 50%;
    background: rgba(0,0,0,0.4);
    transition: background 0.3s ease, transform 0.3s ease;
}

.popup-prev:hover,
.popup-next:hover {
    background: rgba(255,255,255,0.25);
    transform: translateY(-50%) scale(1.2);
}

.popup-prev { left: 40px; }
.popup-next { right: 40px; }

/* Responsive Grid */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(1, 1fr);
    /*gap: 18px;*/
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 15px;
}
.gallery-company {
    font-size: 14px;
    color: #f1f1f1;
    margin-top: 5px;
}
@media (min-width: 640px) {
    .gallery-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (min-width: 1024px) {
    .gallery-grid { grid-template-columns: repeat(3, 1fr); }
}

    </style>

<div class="gallery-grid">
    <?php foreach($gallery as $project): ?>
        <?php if (empty($project['images'])) continue; ?>
        <div class="gallery-item-one" onclick="openGallery(<?= $project['id']; ?>, 0)">
            <img src="<?= base_url('uploads/gallery/'.$project['images'][0]['image']); ?>" 
                 alt="<?= $project['title']; ?>" class="gallery-img">
            <div class="gallery-overlay">
                <div class="gallery-content">
                    
                    <!-- Top Left Arrow -->
                    <div class="gallery-arrow">↗</div>

                    <!-- Middle Title + Company -->
                    <div>
                        <h3 class="gallery-title"><?= $project['title']; ?></h3>
                        <?php //if (!empty($project['company_name'])): ?>
                            <!--<p class="gallery-company"><?//= $project['company_name']; ?></p>-->
                        <?php //endif; ?>
                    </div>

                    <!-- Bottom Center Button -->
                    <button class="gallery-btn">View More</button>

                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>



<!-- Popup -->
<div id="popup-modal" class="popup-modal">
    <span class="popup-close" onclick="closePopup()">&times;</span>
    <span class="popup-prev" onclick="changeSlide(-1)">&#10094;</span>
    <img id="popup-img" class="popup-content">
    <span class="popup-next" onclick="changeSlide(1)">&#10095;</span>
</div>

<script>
   var galleries = <?= json_encode(array_column($gallery, 'images', 'id')); ?>;
var currentProject = null;
var currentIndex = 0;

function openGallery(projectId, index) {
    currentProject = galleries[projectId];
    currentIndex = index;
    showImage();
    document.getElementById("popup-modal").classList.add("show");
}

function showImage() {
    if (!currentProject || !currentProject[currentIndex]) return;
    document.getElementById("popup-img").src =
        "<?= base_url('uploads/gallery/'); ?>" + currentProject[currentIndex].image;
}

function changeSlide(step) {
    if (!currentProject) return;
    currentIndex += step;
    if (currentIndex < 0) currentIndex = currentProject.length - 1;
    if (currentIndex >= currentProject.length) currentIndex = 0;
    showImage();
}

function closePopup() {
    document.getElementById("popup-modal").classList.remove("show");
}

// keyboard navigation
document.addEventListener("keydown", function(e) {
    if (document.getElementById("popup-modal").classList.contains("show")) {
        if (e.key === "ArrowLeft") changeSlide(-1);
        if (e.key === "ArrowRight") changeSlide(1);
        if (e.key === "Escape") closePopup();
    }
});

</script>

