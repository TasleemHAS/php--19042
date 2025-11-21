<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>SIWS College</title>

<!-- Custom CSS -->
<link rel="stylesheet" href="/CollegeWebsite/assets/css/style.css" />

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
  integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />

<style>
/* Slider Styles */
.slider-container {
  position: relative;
  max-width: 100%;
  height: 450px;
  overflow: hidden;
  border-radius: 15px;
  box-shadow: 0px 4px 15px rgba(0,0,0,0.3);
}

.slider-container img {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}

.slider-container img.active {
  opacity: 1;
}
</style>
</head>
<body>

<?php include 'partials/_header.php'; ?>

<div class="container-fluid my-4">
  <div class="slider-container" id="slider">
    <img src="/CollegeWebsite/assets/images/s1.jpg" class="active" alt="Slide 1">
    <img src="/CollegeWebsite/assets/images/s2.png" alt="Slide 2">
    <img src="/CollegeWebsite/assets/images/s3.png" alt="Slide 3">
  </div>
</div>

<?php include 'loginpage.php'; ?>
<?php include 'partials/_footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-MrcW6ZMFYd+0QgsHA+6bMJL2b4e3OY5qnj7lL9e95kK7lUOFt1k9jaXO0LY6zS6m"
  crossorigin="anonymous"></script>

<script>
// Continuous slideshow logic
let currentIndex = 0;
const slides = document.querySelectorAll("#slider img");
const totalSlides = slides.length;

function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.classList.toggle("active", i === index);
  });
}

function nextSlide() {
  currentIndex = (currentIndex + 1) % totalSlides;
  showSlide(currentIndex);
}

// Change slide every 3 seconds without pause
setInterval(nextSlide, 4000);
</script>

</body>
</html>
