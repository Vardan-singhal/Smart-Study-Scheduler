<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard | Smart Study Scheduler</title>
  <link rel="stylesheet" href="style.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">📖 Smart Study Scheduler</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <span class="navbar-text text-white me-3 mt-2 mt-lg-0">
          Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong>
        </span>
        <a href="logout.php" class="btn btn-danger d-flex align-items-center gap-2 mt-2 mt-lg-0">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </div>
    </div>
  </nav>

  <!-- Dashboard Content -->
  <div class="container mt-5 pt-4">
    <h2 class="mb-4 text-center text-md-start">📅 Your Dashboard</h2>
    <p class="text-muted text-center text-md-start">Plan and track your study schedule effectively.</p>

    <!-- Add Schedule Form -->
    <div class="card p-4 shadow-lg mb-4">
      <h4 class="mb-3 text-center text-md-start"><i class="bi bi-calendar-plus-fill text-primary"></i> Add Study Schedule</h4>
      <form method="POST" action="save_schedule.php">
        <div class="row g-3">
          <!-- Subject -->
          <div class="col-12 col-md-6">
            <label class="form-label">Subject</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-book-fill"></i></span>
              <input type="text" name="subject" class="form-control" placeholder="Enter subject" required>
            </div>
          </div>

          <!-- Start Date -->
          <div class="col-12 col-md-3">
            <label class="form-label">Start Date</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-calendar-event-fill"></i></span>
              <input type="date" name="start_date" class="form-control" required>
            </div>
          </div>

          <!-- End Date -->
          <div class="col-12 col-md-3">
            <label class="form-label">End Date</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-calendar-check-fill"></i></span>
              <input type="date" name="end_date" class="form-control" required>
            </div>
          </div>

          <!-- Day of the Week (auto-fill using JS) -->
          <div class="col-12 col-md-3">
            <label class="form-label">Day of the Week</label>
            <input type="text" name="day_of_week" id="dayOfWeek" class="form-control" readonly>
          </div>

          <!-- Start Time -->
          <div class="col-12 col-md-3">
            <label class="form-label">Start Time</label>
            <input type="time" name="start_time" class="form-control" required>
          </div>

          <!-- End Time -->
          <div class="col-12 col-md-3">
            <label class="form-label">End Time</label>
            <input type="time" name="end_time" class="form-control" required>
          </div>

          <!-- Recurring Task -->
          <div class="col-12 col-md-3">
            <label class="form-label">Recurring Task</label>
            <select name="recurring_task" class="form-select">
              <option value="">None</option>
              <option value="Daily">Daily</option>
              <option value="Weekly">Weekly</option>
              <option value="Custom">Custom</option>
            </select>
          </div>

          <!-- Priority -->
          <div class="col-12 col-md-3">
            <label class="form-label">Priority</label>
            <select name="priority" class="form-select">
              <option value="High">High</option>
              <option value="Medium" selected>Medium</option>
              <option value="Low">Low</option>
            </select>
          </div>

          <!-- Mode -->
          <div class="col-12 col-md-3">
            <label class="form-label">Mode</label>
            <select name="mode" class="form-select">
              <option value="Online">Online</option>
              <option value="Offline" selected>Offline</option>
              <option value="Book">Book</option>
              <option value="Video">Video</option>
            </select>
          </div>

          <!-- Location -->
          <div class="col-12 col-md-3">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" placeholder="Optional">
          </div>

          <!-- Goal / Target -->
          <div class="col-12">
            <label class="form-label">Goal / Target</label>
            <input type="text" name="goal" class="form-control" placeholder="Enter your study goal">
          </div>

          <!-- Notes -->
          <div class="col-12">
            <label class="form-label">Notes / Description</label>
            <textarea name="notes" class="form-control" rows="2" placeholder="Add notes or references"></textarea>
          </div>

          <!-- Estimated Duration -->
          <div class="col-12 col-md-3">
            <label class="form-label">Estimated Duration</label>
            <input type="text" name="estimated_duration" class="form-control" placeholder="e.g., 2 hours">
          </div>

          <!-- Reminder -->
          <div class="col-12 col-md-3">
            <label class="form-label">Reminder Time</label>
            <input type="time" name="reminder" class="form-control">
          </div>
        </div>

        <button type="submit" class="btn btn-primary mt-4 w-100 d-flex align-items-center justify-content-center gap-2">
          <i class="bi bi-plus-circle-fill"></i> Add Schedule
        </button>
      </form>
    </div>

    <!-- Navigation Buttons -->
    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center justify-content-md-start mb-4">
      <a href="dashboard.php" class="btn btn-outline-primary d-flex align-items-center gap-2 w-100 w-md-auto justify-content-center">
        <i class="bi bi-pencil-square"></i> Add Another
      </a>
      <a href="track.php" class="btn btn-success d-flex align-items-center gap-2 w-100 w-md-auto justify-content-center">
        <i class="bi bi-graph-up"></i> Track My Schedule
      </a>
    </div>
  </div>

  <script>
    // Auto-fill Day of the Week from start date
    const startDateInput = document.querySelector('input[name="start_date"]');
    const dayInput = document.getElementById('dayOfWeek');

    startDateInput.addEventListener('change', function() {
      const date = new Date(this.value);
      const options = {
        weekday: 'long'
      };
      dayInput.value = date.toLocaleDateString('en-US', options);
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>