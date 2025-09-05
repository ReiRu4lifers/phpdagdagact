<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Speeding Fine Receipt</title>
  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    .logo {
      font-weight: 700;
      font-size: 1.8rem;
      color: #5a143bff;
      text-align: center;
      margin-bottom: 25px;
      letter-spacing: 1.5px;
      user-select: none;
    }
    .receipt {
      max-width: 400px;
      margin: auto;
      background: white;
      padding: 25px 30px;
      border-radius: 10px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body style="background: #f4f7fa;">

  <div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="receipt text-center">

      <div class="logo">
        SPEEDING FINE RECEIPT
      </div>

      <?php

      if ($_SERVER ['REQUEST_METHOD'] == "POST") {

        $driver = $_POST['driver'];
        $speed = $_POST['speed'];

        $speedlimit = 60;

        if ($speed <= 60) {
        $good = "You're within the speed limit. Drive safely!";
        $fine = 0;
      } else {
        $overspeed = $speed - $speedlimit;

        $good = "You are $overspeed km/h over the speed limit.";

        if ($overspeed <= 10) {
           $fine = 300;
        } elseif ($overspeed <= 20 AND $overspeed >= 11) {
           $fine = 800;
        } else {
           $fine = 1000;
        }
      }

      } else {
        echo"<div class='alert alert-danger'>NO DATA RECEIVED!</div>";
        exit;
      }

      ?>

      <p><strong>Name:</strong> <?php echo $driver; ?></p>
      <p><strong>Speed Recorded:</strong> <?php echo $speed; ?> km/h</p>
      <p><strong>Speed Limit:</strong> <?php echo $speedlimit; ?> km/h</p>
      <hr>
      <p> <?php echo $good; ?></p>
      <h4><span class="text-danger">₱<?php echo $fine; ?> </span></h4>

      <button onclick="window.print()" class="btn btn-success mt-3 me-2">Print Receipt</button>
      <a href="speed.php" class="btn btn-outline-primary mt-3">Calculate Again</a>
      
    </div>
  </div>

  <!-- Bootstrap JS Bundle CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
