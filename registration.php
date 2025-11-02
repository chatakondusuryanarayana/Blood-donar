<?php session_start(); ?>
<?php include 'header.php'; ?>

<section class="section hero" id="home">
  <div class="form-container" background:red>
    <div class="form-title">REGISTER HERE</div>
    <form action="process.php" method="POST">
      <div class="form-section">
        <div class="form-field">
          <label for="full-name">FULL NAME</label>
          <input type="text" id="regsitername" name="regsitername" required>
        </div>
        <div class="form-field">
          <label for="mobile">MOBILE NUMBER</label>
          <input type="text" id="registernumber" name="registernumber" required>
        </div>
        <div class="form-field">
          <label for="email">EMAIL</label>
          <input type="email" id="registeremail" name="registeremail" required>
        </div>
        <div class="form-field">
          <label for="password">PASSWORD</label>
          <input type="password" id="registerpassword" name="registerpassword" required>
        </div>
      </div>
      <div class="form-section">
        <div class="form-field">
          <label for="blood-group">BLOOD GROUP</label>
          <select id="registerbloodgroup" name="registerbloodgroup" required>
            <option value="" disabled selected>Select Blood Group</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
          </select>
        </div>
        <div class="form-field">
          <label for="birth-date">BIRTH DATE</label>
          <input type="date" id="registerbirthdate" name="registerbirthdate" required>
        </div>
        <div class="form-field">
          <label for="gender">GENDER</label>
          <select id="registergender" name="registergender" required>
            <option value="" disabled selected>Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="form-field">
          <label for="weight">WEIGHT</label>
          <input type="text" id="registerweight" name="registerweight" required>
        </div>
      </div>
      <div class="form-section">
        <div class="form-field">
          <label for="state">STATE</label>
          <input type="text" id="registerstate" name="registerstate" required>
        </div>
        <div class="form-field">
          <label for="district">DISTRICT</label>
          <input type="text" id="registerdistrict" name="registerdistrict" required>
        </div>
        <div class="form-field">
          <label for="zip-code">ZIP CODE</label>
          <input type="text" id="registerzipcode" name="registerzipcode" required>
        </div>
        <div class="form-field">
          <label for="area">AREA</label>
          <input type="text" id="registerarea" name="registerarea" required>
        </div>
      </div>
      <div class="form-field">
        <label for="area">Landmarks</label>
        <input type="text" id="registerlandmarks" name="registerlandmarks" required>
      </div>
      <button type="submit" name="submit" class="btn">Register</button>
    </form>
  </div>
</section>

<?php include 'footer.php'; ?>