
<?php // includes/footer.php ?>

<footer class="footer">

  <div class="container footer-content">

    <!-- Project Information -->
    <div>
      <h3>
        <i class="fa-solid fa-droplet"></i>
        BloodConnect
      </h3>

      <p>
        Emergency Blood Network – A Blood Donation Management
        System designed to connect blood donors with patients.
      </p>

      <p>
        <i class="fa-solid fa-heart" style="color:#ef4444;"></i>
        Donate Blood, Save Lives.
      </p>
    </div>

<!-- Quick Links -->
<div>
    <h3>Quick Links</h3>

    <ul style="list-style: none; padding: 0; margin: 0;">

        <li style="margin-bottom: 8px;">
            <a href="<?= SITE_URL ?>/index.php">
                <i class="fa-solid fa-house"></i> Home
            </a>
        </li>

        <li style="margin-bottom: 8px;">
            <a href="<?= SITE_URL ?>/about.php">
                <i class="fa-solid fa-circle-info"></i> About Us
            </a>
        </li>

        <li style="margin-bottom: 8px;">
            <a href="<?= SITE_URL ?>/login.php">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </a>
        </li>

        <li style="margin-bottom: 8px;">
            <a href="<?= SITE_URL ?>/register.php">
                <i class="fa-solid fa-user-plus"></i> Register as Donor
            </a>
        </li>

        <li style="margin-bottom: 8px;">
            <a href="<?= SITE_URL ?>/patient_register.php">
                <i class="fa-solid fa-hospital-user"></i> Register as Patient
            </a>
        </li>

    </ul>
</div>

    
    <!-- Our Services -->
    <div>
      <h3>Our Services</h3>

      <p>Donor Registration</p>
      <p>Patient Registration</p>
      <p>Blood Donor Search</p>
      <p>Blood Request Management</p>
    </div>

    <!-- Social Media -->
    <div>
      <h3>Connect With Us</h3>

      <div class="footer-links">
        <a href="#" aria-label="Facebook">
          <i class="fa-brands fa-facebook-f"></i>
        </a>

        <a href="#" aria-label="Instagram">
          <i class="fa-brands fa-instagram"></i>
        </a>

        <a href="#" aria-label="X">
          <i class="fa-brands fa-x-twitter"></i>
        </a>

        <a href="#" aria-label="LinkedIn">
          <i class="fa-brands fa-linkedin-in"></i>
        </a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">

    <p>
      &copy; <?= date('Y') ?>
      BloodConnect – Emergency Blood Network.
      All Rights Reserved.
    </p>

    

  </div>

</footer>

<?php
if (isset($extraJS)) {
    echo $extraJS;
}
?>

<script src="<?= SITE_URL ?>/js/script.js"></script>

</body>
</html>
