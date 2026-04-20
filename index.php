<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>JOYNIFY</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/EMicon.webp" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

<style>
.btnReg{   
   background: 
 color-mix(in srgb, var(--accent-color), transparent 90%);
    border: 1px solid
 color-mix(in srgb, var(--accent-color), transparent 70%);
    border-radius: 12px;
    padding: 12px 16px;
    color: var(--accent-color);
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
    align-self: flex-start;
	}
	.upcoming-event-box {
  border: 2px solid var(--accent-color);
  border-radius: 16px;
  padding: 25px 30px 30px;
  margin-bottom: 30px;
  background: color-mix(in srgb, var(--accent-color), transparent 94%);
  max-width: 520px;
  margin-left: auto;
  margin-right: auto;
  position: relative;
  animation: glowBorder 2.5s ease-in-out infinite;
}

.upcoming-event-box legend {
  font-size: 16px;
  font-weight: 600;
  color: var(--accent-color);
  padding: 0 12px;
  display: flex;
  align-items: center;
  gap: 6px;
}

.upcoming-event-box legend i {
  font-size: 18px;
}

@keyframes glowBorder {
  0% { box-shadow: 0 0 0 rgba(0,0,0,0); }
  50% { box-shadow: 0 0 14px color-mix(in srgb, var(--accent-color), transparent 60%); }
  100% { box-shadow: 0 0 0 rgba(0,0,0,0); }
}

/* Mobile optimization */
@media (max-width: 576px) {
  .upcoming-event-box {
    padding: 20px;
    max-width: 100%;
  }
}

.countdown-wrapper {
  margin-top: 20px;
}

.countdown {
  display: flex;
  align-items: center;
}

.countdown .count-box {
  text-align: center;
  min-width: 70px;
}

.countdown h3 {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 2px;
}

.countdown h4 {
  font-size: 13px;
  font-weight: 500;
  margin: 0;
}
.count-box {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 10px;
  padding: 12px 14px;
  min-width: 70px;
  text-align: center;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
}

.count-box h3 {
  font-size: 26px;
  font-weight: 700;
  margin-bottom: 2px;
  color: #000;
}

.count-box h4 {
  font-size: 12px;
  font-weight: 500;
  margin: 0;
  color: #555;
}
.about .image-wrapper .floating-card {
  top: 2rem !important;
  left: 2rem !important;
  bottom: auto !important;
  right: auto !important;
}
.gradient-text {
  font-size: 3rem;
  font-weight: 800;
  background: linear-gradient(90deg, var(--accent-color), #6f42c1);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.highlight {
  color: var(--accent-color);
  background: none;
  -webkit-text-fill-color: initial;
}

.stylish-subtitle {
  font-size: 1.15rem;
  font-weight: 500;
  color: color-mix(in srgb, var(--default-color), transparent 30%);
  margin-top: 10px;
  letter-spacing: 0.5px;
}

.hero-tagline {
  font-size: 1.05rem;
  font-weight: 500;
  color: var(--accent-color);
  margin-top: 8px;
  position: relative;
}

.hero-tagline::before {
  content: "";
  width: 40px;
  height: 3px;
  background: var(--accent-color);
  display: inline-block;
  margin-right: 10px;
  vertical-align: middle;
  border-radius: 2px;
}
.modern-title {
  font-size: 3rem;
  font-weight: 800;
  color: #1f2937; /* Deep slate / modern dark */
}

.modern-subtitle {
  font-size: 1.15rem;
  font-weight: 500;
  color: #6366f1; /* Indigo */
  margin-top: 8px;
}

.modern-tagline {
  font-size: 1.05rem;
  font-weight: 500;
  color: #14b8a6;
  margin-top: 10px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.modern-tagline::before,
.modern-tagline::after {
  content: "";
  width: 40px;   /* same short length as before */
  height: 3px;
  background: #14b8a6;
  border-radius: 2px;
}
</style>
</head>
<?php 
include 'includes/db.php';
?>
<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.php" class="logo d-flex align-items-center">
        <h1>Joynify</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="index.php" class="active">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#about">Upcoming Event</a></li>
          <li><a href="#speakers">Schedule</a></li>

          <!--li><a href="#">Contact</a></li-->
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="admin/login.php">Login</a>

    </div>
  </header>

  <main class="main">
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
			  <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
				  <h1 class="hero-title modern-title">Welcome to JOYNIFY</h1>
				  <p class="hero-subtitle modern-subtitle">Join the joy. Celebrate every event!</p>
				  <p class="hero-tagline modern-tagline">Simplifying Events. Connecting People.</p>
				</div>

          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
            <div class="hero-image-wrapper">
              <img src="assets/img/events/gallery-7.webp" alt="Global Tech Summit" class="img-fluid hero-image">
              <div class="floating-badges">
                <div class="badge-item" data-aos="zoom-in" data-aos-delay="600">
                  <i class="bi bi-award"></i>
                  <span>Workshops</span>
                </div>
                <div class="badge-item" data-aos="zoom-in" data-aos-delay="650">
                  <i class="bi bi-wifi"></i>
                  <span>Live Streaming</span>
                </div>
                <div class="badge-item" data-aos="zoom-in" data-aos-delay="700">
                  <i class="bi bi-gift"></i>
                  <span>Networking Events</span>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section>
    <!-- ======= About EMS Section ======= -->
<section id="about" class="about section">

  <div class="container section-title" data-aos="fade-up">
    <h2>About Joynify</h2>
    <p>Overview of the Joynify</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-center">

      <!-- About Text -->
      <div class="col-lg-6">
        <h3 class="mb-3">Joynify</h3>

        <p style="text-align: justify;">
          The <strong>Joynify</strong> is a role-based, web-based
          event managment system designed to efficiently manage academic and institutional events.
          The system supports <strong>two distinct types of users: Students and
          Administrators</strong>, each with clearly defined roles and permissions.
        </p>

        <p style="text-align: justify;">
          EMS provides a centralized platform where administrators can create, publish,
          manage, and analyze events, while students can view available events, register
          before the registration deadline, and track their registrations through a
          personalized dashboard.
        </p>

        <ul class="list-unstyled mt-3">
          <li>
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Role-based access for Students and Administrators
          </li>
          <li>
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Secure event registration before event deadline
          </li>
          <li>
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            Admin dashboard with analytics and reports
          </li>
        </ul>
      </div>

      <!-- About Image -->
      <div class="col-lg-6 text-center">
        <img src="assets/img/events/em.avif"
             alt="About Event Management System"
             class="img-fluid rounded shadow"
             data-aos="zoom-in"
             data-aos-delay="200">
      </div>

    </div>
  </div>

</section>
<!-- ======= End About EMS Section ======= -->
 <section id="about" class="about section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Upcoming Event</h2>
    <p>Register yourself before deadline..</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-center">

      <div class="col-lg-6">
        <div class="image-wrapper" data-aos="zoom-in" data-aos-delay="300">
          <img src="assets/img/events/coding.jpg" alt="Event showcase" class="img-fluid">

          <div class="floating-card" data-aos="fade-up" data-aos-delay="600">
            <div class="card-icon">
              <i class="bi bi-people"></i>
            </div>
            <div class="card-content">
              <?php
              include 'includes/db.php';
              date_default_timezone_set('Asia/Kolkata');
              $today = date('Y-m-d');

              // PostgreSQL version
              $sql = "SELECT event_id, event_name, start_time, end_time,
                             venue, capacity, event_descp, event_date
                      FROM events
                      WHERE event_date >= CURRENT_DATE
                      ORDER BY event_date ASC
                      LIMIT 1";

              $stmt = $conn->prepare($sql);
              $stmt->execute();
              $event = $stmt->fetch(PDO::FETCH_ASSOC);

              $registration_over = false;
              if ($event) {
                  $event_date = date('Y-m-d', strtotime($event['event_date']));
                  if ($today > $event_date) {
                      $registration_over = true;
                  }
              }
              ?>

              <?php if($event): ?>
                <h4><?php echo htmlspecialchars($event['event_name']); ?></h4>
                <p>Connect with students of branch..</p>
              <?php else: ?>
                <h4>No upcoming events</h4>
                <p>Check back later for upcoming events!</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <?php if($event): ?>
      <fieldset class="upcoming-event-box">
        <legend>
          <i class="bi bi-calendar-event"></i>
          <?php echo htmlspecialchars($event['event_name']); ?>
        </legend>

        <p class="hero-description">
          <?php echo htmlspecialchars($event['event_descp']); ?>
        </p>

        <div class="event-details mb-4">
          <div class="detail-item" data-aos="fade-up" data-aos-delay="300">
            <i class="bi bi-calendar-event"></i>
            <span>
              <?php
              echo date('M d, Y', strtotime($event['event_date'])) . ' ' .
                   $event['start_time'] . ' to ' . $event['end_time'];
              ?>
            </span>
          </div>

          <div class="detail-item" data-aos="fade-up" data-aos-delay="350">
            <i class="bi bi-geo-alt"></i>
            <span><?php echo htmlspecialchars($event['venue']); ?></span>
          </div>

          <div class="detail-item" data-aos="fade-up" data-aos-delay="400">
            <i class="bi bi-people"></i>
            <span><?php echo htmlspecialchars($event['capacity']); ?>+ Attendees Expected</span>
          </div>
        </div>

        <div class="countdown-wrapper mt-4" data-aos="fade-up" data-aos-delay="500">
          <h5 class="countdown-title">Event Starts In:</h5>
          <div class="countdown d-flex justify-content-start gap-3"
               data-count="<?php
                 echo date(
                   'Y-m-d H:i:s',
                   strtotime($event['event_date'] . ' ' . $event['start_time'])
                 );
               ?>">
            <div class="count-box">
              <h3 class="count-days">0</h3>
              <h4>Days</h4>
            </div>
            <div class="count-box">
              <h3 class="count-hours">0</h3>
              <h4>Hours</h4>
            </div>
            <div class="count-box">
              <h3 class="count-minutes">0</h3>
              <h4>Minutes</h4>
            </div>
            <div class="count-box">
              <h3 class="count-seconds">0</h3>
              <h4>Seconds</h4>
            </div>
          </div>
        </div>

        <div class="hero-actions mt-4 text-center">
          <?php if($registration_over): ?>
            <button class="btn btn-secondary btn-lg" disabled>
              Registration date over
            </button>
          <?php else: ?>
            <a href="register.php?event_id=<?php echo $event['event_id']; ?>"
               class="btn btn-primary btn-lg me-2">
               Register Now
            </a>
          <?php endif; ?>
          <a href="schedule.html" class="btn btn-outline-primary btn-lg">
            View Schedule
          </a>
        </div>
      </fieldset>
      <?php endif; ?>

    </div>
  </div>
</section>


<section id="speakers" class="speakers section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Event Schedule</h2>
    <p>Join the Joy. Celebrate every event!</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-4">

      <?php
      date_default_timezone_set('Asia/Kolkata');

      $sql = "
        SELECT event_id, event_name, event_date, venue,
               start_time, end_time, capacity, event_descp
        FROM events
        ORDER BY event_date ASC
      ";

      $stmt = $conn->prepare($sql);
      $stmt->execute();

      $count = 1;
      $images = [
               
        "assets/img/events/techevent1.jpg",
        "assets/img/events/farewell.jpg",
         "assets/img/events/hackthon.png",
        "assets/img/events/coding.jpg",
        "assets/img/events/dance.png",
        // "assets/img/events/dance.png",
        // "assets/img/events/farewell.jpg",
        // "assets/img/events/hackthon.png",
        // "assets/img/events/techevent.jpg",
        // "assets/img/events/farewell.jpg",
       
      ];

      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
        $event_ts = strtotime(
          $row['event_date'] . ' ' . ($row['start_time'] ?? '00:00:00')
        );
        $registration_over = $event_ts && time() >= $event_ts;
      ?>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="speaker-card">

          <div class="speaker-image">
            <img src="<?php echo $images[($count - 1) % count($images)]; ?>"
                 alt="Event Image" class="img-fluid">
            <div class="speaker-overlay"></div>
          </div>

          <div class="speaker-content">
            <div class="speaker-badge">Event <?php echo $count; ?></div>

            <h4><?php echo htmlspecialchars($row['event_name']); ?></h4>
            <p class="speaker-bio"><?php echo htmlspecialchars($row['event_descp'] ?? ''); ?></p>

            <p><i class="bi bi-calendar-event me-1"></i>
              <strong>Date:</strong>
              <?php echo date('M d, Y', strtotime($row['event_date'])); ?>
            </p>

            <p><i class="bi bi-clock me-1"></i>
              <strong>Start:</strong>
              <?php echo htmlspecialchars($row['start_time'] ?? ''); ?>
            </p>

            <p><i class="bi bi-clock-history me-1"></i>
              <strong>End:</strong>
              <?php echo htmlspecialchars($row['end_time'] ?? ''); ?>
            </p>

            <p><i class="bi bi-geo-alt me-1"></i>
              <strong>Venue:</strong>
              <?php echo htmlspecialchars($row['venue'] ?? ''); ?>
            </p>

            <p><i class="bi bi-people me-1"></i>
              <strong>Capacity:</strong>
              <?php echo htmlspecialchars($row['capacity'] ?? ''); ?>
            </p>

            <div class="speaker-session">
              <?php if ($registration_over): ?>
                <button class="btnReg" disabled style="color:red; border-color:red;">
                  Registration date is over
                </button>
              <?php else: ?>
                <a href="register.php?event_id=<?php echo $row['event_id']; ?>">
                  <button class="btnReg">
                    <i class="bi bi-calendar-plus"></i> Register
                  </button>
                </a>
              <?php endif; ?>
            </div>

          </div>
        </div>
      </div>

      <?php
        $count++;
      endwhile;
      ?>

    </div>
  </div>
</section>
 </main>

  <footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="">Joynify</span>
          </a>
          <div class="footer-contact pt-3">
            
            <p class="mt-3"><strong>Phone:</strong> <span>+919263661264</span></p>
            <p><strong>Email:</strong> <span>k4khushi@gmail.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#about">About us</a></li>
            
          </ul>
        </div>


      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 ">EMS</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="#">Khushi,Computer Application dept.RWC,JH</a>
      </div>
    </div>

  </footer>
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const countdownEl = document.querySelector('.countdown');
  if(!countdownEl) return;

  const eventDate = new Date(countdownEl.getAttribute('data-count')).getTime();

  function updateCountdown() {
    const now = new Date().getTime();
    let distance = eventDate - now;

    if(distance <= 0) {
      // Stop countdown
      distance = 0;

      // Show message
      countdownEl.innerHTML = '<p class="text-danger fw-bold">Registration date over</p>';

      // Disable Register button
      const btn = document.querySelector('.hero-actions .btn-primary');
      if(btn) {
        btn.innerText = 'Registration date over';
        btn.disabled = true;
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-secondary');
      }

      clearInterval(interval);
      return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    countdownEl.querySelector('.count-days').innerText = days;
    countdownEl.querySelector('.count-hours').innerText = hours;
    countdownEl.querySelector('.count-minutes').innerText = minutes;
    countdownEl.querySelector('.count-seconds').innerText = seconds;
  }

  updateCountdown();
  const interval = setInterval(updateCountdown, 1000);
});
</script>
</body>

</html>