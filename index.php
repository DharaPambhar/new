<?php include_once 'layout.php';?>
<?php
$is_homepage = true;
?>

<!-- Homepage Carousel -->
<div id="perfumeCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#perfumeCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#perfumeCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#perfumeCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/blue_ice.webp" class="d-block w-100 carousel-img" alt="Luxury Perfume 1">
      <div class="carousel-caption d-none d-md-block caption-overlay">
        <h5>Elegant Essence</h5>
        <p>Discover the timeless fragrance that captivates every moment.</p>
        <a href="shop.php" class="btn btn-warning mt-2">Shop Now</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images/love_yourself.webp" class="d-block w-100 carousel-img" alt="Luxury Perfume 2">
      <div class="carousel-caption d-none d-md-block caption-overlay">
        <h5>Luxury in a Bottle</h5>
        <p>Experience sophistication with every spray.</p>
        <a href="shop.php" class="btn btn-warning mt-2">Shop Now</a>
      </div>
    </div>
    <div class="carousel-item">
      <img src="images/brand.jpg" class="d-block w-100 carousel-img" alt="Luxury Perfume 3">
      <div class="carousel-caption d-none d-md-block caption-overlay">
        <h5>Signature Scent</h5>
        <p>Make your presence unforgettable.</p>
        <a href="shop.php" class="btn btn-warning mt-2">Shop Now</a>
      </div>
    </div>
  </div>

  <button class="carousel-control-prev" type="button" data-bs-target="#perfumeCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#perfumeCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<style>
#perfumeCarousel {
  max-height: 500px;
  overflow: hidden;
  border-radius: 15px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
  margin-top: 20px;
}
.carousel-img {
  height: 500px;
  object-fit: cover;
  width: 100%;
}
.caption-overlay {
  background: rgba(0,0,0,0.4);
  padding: 0.8rem 1rem;
  border-radius: 10px;
  font-size: 1rem;
}
@media (max-width: 768px) {
  #perfumeCarousel { max-height: 400px; }
  .carousel-img { height: 400px; }
}
@media (max-width: 480px) {
  #perfumeCarousel { max-height: 300px; }
  .carousel-img { height: 300px; }
}
</style>

<?php include 'footer.php'; ?>