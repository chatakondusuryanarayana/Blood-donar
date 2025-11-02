<?php session_start(); ?>
<?php include 'header.php'; ?>

<div class="text-box2">
  <h1>WELCOME TO <span>BLOOD CONNECT</span></h1>
</div>
<br><br>
<div class="login">
  <form method="post" action="loginprocess.php" align="center">
    <span class="logindonor">DONOR </span><span class="logindonor2">LOGIN</span><br><br>
    <input type="text" name="loginusername"placeholder="Username" required><br><br>
    <input type="password" name="loginpassword"placeholder="Password"required><br><br>
    <button class="button" name="submit" value="login" id="z"><b>LOGIN</b></button><br>
    <span class="logindonor">OR</span><br>
    <a href="registration.php"><span class="logindonor">REGISTER </span><span class="logindonor2">HERE</span></a>
  </form>
</div>
<hr style="color: #11ABB0;">
<div class="section-service" id="service" aria-label="service">
<div class="form">
  <form method="post" class="donor-form" action="finddonor.php" >
    <h2 class="formhead">FIND DONOR FOR YOU</h2>
    <div class="form-group">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" required>
    </div>
    <div class="form-group">
      <label for="phone">Phone:</label>
      <input type="tel" id="phone" name="phone" required>
    </div>
    <div class="form-group">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="blood-type">Blood Type:</label>
      <select id="blood-type" name="bloodtype">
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
    <div class="form-group">
      <label for="city">City:</label>
      <input type="text" id="city" name="city" required>
    </div>
    <div class="form-group">
      <label for="state">State:</label>
      <input type="text" id="state" name="state" required>
    </div>
    <button type="submit" name="submit" class="btn">Find Donor</button>
  </form>
</div>
<div class="form">
  <img src="hero-banner.jpg" width="500px" height="560px" align="right">
</div>
</div>
<hr style="color: #11ABB0;">

<?php include 'footer.php'; ?>