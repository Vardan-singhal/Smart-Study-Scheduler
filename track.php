<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle actions (complete/delete)
if (isset($_GET['action'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] === "delete") {
        $conn->query("DELETE FROM study_schedule WHERE id=$id AND user_id=$user_id");
    } elseif ($_GET['action'] === "complete") {
        $conn->query("UPDATE study_schedule SET status='Completed' WHERE id=$id AND user_id=$user_id");
    }
    header("Location: track.php");
    exit();
}

// Fetch schedules
$sql = "SELECT * FROM study_schedule WHERE user_id = ? ORDER BY start_date ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Calculate total hours studied
$totalHours = 0;
while ($rowCalc = $result->fetch_assoc()) {
    if ($rowCalc['status'] === 'Completed' && !empty($rowCalc['estimated_duration'])) {
        // assuming duration is like "2 hours" or "30 mins"
        preg_match('/(\d+)/', $rowCalc['estimated_duration'], $matches);
        if (!empty($matches[1])) {
            $totalHours += $matches[1];
        }
    }
}
// Reset result pointer to fetch again
$result->data_seek(0);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track My Schedule | Smart Study Scheduler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">📚 Smart Study Scheduler</a>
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

    <div class="container mt-5 pt-4">
        <h2 class="mb-4 text-center text-md-start">📊 Your Study Progress</h2>

        <!-- Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card shadow-sm text-center p-3">
                    <h5>Total Tasks</h5>
                    <p class="fs-4"><?php echo $result->num_rows; ?></p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card shadow-sm text-center p-3">
                    <h5>Completed Tasks</h5>
                    <?php
                    $completedCount = $conn->query("SELECT COUNT(*) as cnt FROM study_schedule WHERE user_id=$user_id AND status='Completed'");
                    $completedCount = $completedCount->fetch_assoc()['cnt'];
                    ?>
                    <p class="fs-4"><?php echo $completedCount; ?></p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card shadow-sm text-center p-3">
                    <h5>Total Hours Studied</h5>
                    <p class="fs-4"><?php echo $totalHours; ?> hrs</p>
                </div>
            </div>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered shadow">
                    <thead class="table-dark">
                        <tr>
                            <th>Subject</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Time</th>
                            <th>Priority</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                <td><?php echo $row['start_date']; ?></td>
                                <td><?php echo $row['end_date']; ?></td>
                                <td><?php echo $row['start_time'] . ' - ' . $row['end_time']; ?></td>
                                <td><?php echo $row['priority']; ?></td>
                                <td><?php echo $row['mode']; ?></td>
                                <td>
                                    <?php if ($row['status'] === 'Completed'): ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php else:
                                        $today = date("Y-m-d");
                                        if ($today > $row['end_date']) {
                                            echo '<span class="badge bg-danger">Overdue</span>';
                                        } else {
                                            echo '<span class="badge bg-warning text-dark">Pending</span>';
                                        }
                                    endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $totalDays = (strtotime($row['end_date']) - strtotime($row['start_date'])) / (60 * 60 * 24) + 1;
                                    $daysPassed = (strtotime(date("Y-m-d")) - strtotime($row['start_date'])) / (60 * 60 * 24);
                                    $progress = ($totalDays > 0) ? min(100, max(0, round(($daysPassed / $totalDays) * 100))) : 0;
                                    ?>
                                    <div class="progress">
                                        <div class="progress-bar <?php echo ($row['status'] == 'Completed') ? 'bg-success' : 'bg-info'; ?>" role="progressbar"
                                            style="width: <?php echo ($row['status'] == 'Completed') ? 100 : $progress; ?>%">
                                            <?php echo ($row['status'] == 'Completed') ? '100%' : $progress . '%'; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($row['status'] !== 'Completed'): ?>
                                        <a href="track.php?action=complete&id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm mb-1"><i class="bi bi-check2-circle"></i></a>
                                    <?php endif; ?>
                                    <a href="track.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?');"><i class="bi bi-trash-fill"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No schedules found. Add some from the dashboard!</div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>