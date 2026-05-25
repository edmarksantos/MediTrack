<?php
session_start();
include('includes/db_conn.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Medical Staff') {
    header("Location: index.php");
    exit();
}

$pending_count_query = "SELECT COUNT(*) as total FROM submissions WHERE status = 'Pending'";
$p_result = $conn->query($pending_count_query);
$p_data = $p_result->fetch_assoc();

$query = "SELECT s.*, u.fullname, u.course_year 
          FROM submissions s 
          JOIN users u ON s.student_id = u.id 
          WHERE s.status = 'Pending' 
          ORDER BY s.uploaded_at ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard | MediTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; padding-bottom: 90px; }
        .staff-header { background: #198754; color: white; padding: 20px; border-radius: 0 0 20px 20px; }
        .request-card { border: none; border-radius: 15px; transition: 0.3s; margin-bottom: 10px; }
        .indicator { width: 8px; height: 40px; border-radius: 4px; margin-right: 12px; }
    </style>
</head>
<body>

    <div class="staff-header shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="m-0">Staff Portal</h5>
                <small class="opacity-75">Medical Reviewer Mode</small>
            </div>
            <div class="badge bg-white text-success p-2 rounded-circle">
                <i class="fas fa-user-md fa-lg"></i>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row g-2 mb-4 text-center">
            <div class="col-6">
                <div class="card border-0 shadow-sm p-3 rounded-4">
                    <h3 class="fw-bold text-success m-0"><?php echo $p_data['total']; ?></h3>
                    <small class="text-muted">Pending</small>
                </div>
            </div>
            <div class="col-6">
                <a href="emergency_override.php" class="text-decoration-none">
                    <div class="card border-0 shadow-sm p-3 rounded-4 bg-danger text-white">
                        <i class="fas fa-bolt mb-1"></i>
                        <small class="d-block">Emergency</small>
                    </div>
                </a>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold m-0">Recent Submissions</h6>
            <a href="batch_approval.php" class="small text-decoration-none">Batch Mode</a>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="card request-card shadow-sm">
                    <div class="card-body d-flex align-items-center">
                        <div class="indicator bg-warning"></div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0"><?php echo $row['fullname']; ?></h6>
                            <small class="text-muted"><?php echo $row['document_type']; ?> • <?php echo $row['course_year']; ?></small>
                        </div>
                        <a href="review_document.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-success btn-sm rounded-pill px-3">
                            Review
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-check-circle fa-3x text-muted mb-3"></i>
                <p class="text-muted">All caught up! No pending records.</p>
            </div>
        <?php endif; ?>
    </div>

    <nav class="fixed-bottom bg-white border-top shadow-sm">
        <div class="row g-0 text-center py-2">
            <a href="staff_dashboard.php" class="col text-decoration-none text-success">
                <i class="fas fa-clipboard-list d-block mb-1"></i>
                <small style="font-size: 10px;">Requests</small>
            </a>
            <a href="batch_approval.php" class="col text-decoration-none text-muted">
                <i class="fas fa-layer-group d-block mb-1"></i>
                <small style="font-size: 10px;">Batch</small>
            </a>
            <a href="emergency_override.php" class="col text-decoration-none text-muted">
                <i class="fas fa-shield-alt d-block mb-1"></i>
                <small style="font-size: 10px;">Emergency</small>
            </a>
            <a href="profile.php" class="col text-decoration-none text-muted">
                <i class="fas fa-user-circle d-block mb-1"></i>
                <small style="font-size: 10px;">Profile</small>
            </a>
        </div>
    </nav>

</body>
</html>