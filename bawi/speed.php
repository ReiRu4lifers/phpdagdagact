<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Speeding Fine Calculator</title>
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
  </style>
</head>
<body>

  <div class="container vh-100 d-flex justify-content-center align-items-center">
    <form class="p-4 border rounded shadow-sm bg-white" style="min-width: 320px; max-width: 400px; width: 100%;" method="POST" action="fine.php">
      
      <div class="logo">
        SPEEDING FINE CALCULATOR
      </div>
      <div class="mb-3 row">
        <label for="driverName" class="col-sm-4 col-form-label">Name:</label>
        <div class="col-sm-8">
          <input type="text" class="form-control" id="driver" name="driver" placeholder="Enter your name" required />
        </div>
      </div>
      <div class="mb-3 row">
        <label for="speed" class="col-sm-4 col-form-label">Speed (km/h):</label>
        <div class="col-sm-8">
          <input type="number" class="form-control" id="speed" name="speed" min="0" max="300" placeholder="Enter your speed" required />
        </div>
      </div>
      
      <button type="submit" class="btn btn-primary w-100">Calculate Fine</button>
    </form>
  </div>

  <!-- Bootstrap JS Bundle CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
