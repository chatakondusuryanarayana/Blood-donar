<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Roboto:wght@400;500;600&display=swap" rel="stylesheet">
    <title>Blood Bank</title>
</head>
<body>
<header>
    <nav>
      <table width="100%">
        <tr align="center">
          <b><td colspan="2" width="20%">
            <a href="index.php">
              <img src="logo.png" alt="Logo" width="150px" height="60px">
              <span class="text-after-image">HOME</span>
            </a>
          </td>
          <td><a href="#service">FIND DONOR</a></td>
          <td><a href="aboutus.php">ABOUT US </a></td>
          <td><a href="#footer">CONTACT US</a></td>
          <?php if (isset($_SESSION["email"])): ?>
            <td><a href="logout.php">LOGOUT</a></td>
          <?php else: ?>
            <td><a href="registration.php">REGISTER</a></td>
          <?php endif; ?></b>
        </tr>
      </table>
    </nav>
</header>
