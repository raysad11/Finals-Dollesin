


<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

require_once 'functions.php';


$from_date = $_GET['from_date'] ?? null;
$to_date   = $_GET['to_date'] ?? null;
$name      = $_GET['search_name'] ?? null;


if ($from_date || $to_date || $name) {
   
    if ($from_date && $to_date) {
        $today_visitors = getVisitors($from_date, $to_date, $name);
    } else {
        
        $today_visitors = getVisitors(null, null, $name);
    }
} else {
   
    $today_visitors = getVisitors();
}


$stats = getStats();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #ffe8d6, #ffe6f2, #e0f7ff);
            background-size: 400% 400%;
            animation: bgShift 12s ease infinite;
            font-family: "Segoe UI", sans-serif;
        }

        @keyframes bgShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* HEADER */
        .topbar {
            background: linear-gradient(135deg, #ff9a8b, #ff6a88, #ff99ac);
            padding: 20px 25px;
            border-radius: 18px;
            margin-bottom: 25px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            color: white;
        }

        .topbar h3 {
            font-weight: 700;
        }

        .btn-logout {
            background: #ff4757;
            color: white;
            border-radius: 12px;
            padding: 8px 22px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
        }
        .btn-logout:hover {
            background: #e84141;
        }

        /* NEW VISITOR BUTTON */
        .btn-new {
            background: linear-gradient(135deg, #70e1f5, #ffd194);
            border: none;
            border-radius: 14px;
            padding: 12px 20px;
            font-weight: 700;
            color: #4d3d26;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .btn-new:hover {
            opacity: 0.9;
        }

        /* FILTER CARD */
        .filter-card {
            border-radius: 20px;
            background: white;
            padding: 28px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.10);
            border-left: 8px solid #ff6b81;
        }

        .filter-card label {
            font-weight: 600;
            color: #444;
        }

        .btn-filter {
            background: #1dd1a1;
            border-radius: 10px;
            color: white;
            font-weight: 700;
            border: none;
        }
        .btn-filter:hover {
            background: #10ac84;
        }

        .btn-reset {
            background: #576574;
            border-radius: 10px;
            color: white;
            font-weight: 700;
            border: none;
        }
        .btn-reset:hover {
            background: #434f56;
        }

        /* TABLE */
        .table-wrapper {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.10);
            border-top: 8px solid #54a0ff;
        }

        thead {
            background: linear-gradient(135deg, #54a0ff, #5f27cd);
            color: white;
        }
        thead th {
            border: none;
            font-weight: 600;
        }

        tbody tr:hover {
            background: #f0f8ff;
            transition: 0.2s;
        }

        .btn-del {
            background: #e84118;
            border-radius: 8px;
            padding: 6px 13px;
            color: white;
            font-size: 0.85rem;
            border: none;
        }
        .btn-del:hover {
            background: #c23616;
        }

        /* STATS */
        .stats-box {
            background: white;
            padding: 30px 10px;
            border-radius: 20px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.10);
            transition: transform 0.25s;
        }

        .stats-box:hover {
            transform: translateY(-5px);
        }

        .stats-title {
            font-weight: 700;
            color: #6c6c6c;
            letter-spacing: 1px;
        }

        .stats-number {
            font-size: 2.6rem;
            font-weight: 900;
        }

        .stats-today { color: #ff6b81; }
        .stats-exam { color: #1e90ff; }
        .stats-others { color: #ff4757; }

    </style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="topbar d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Welcome, <?= $_SESSION['fullname']; ?>!</h3>
        <a href="logout.php" class="btn btn-logout">Logout</a>
    </div>

    <!-- ADD VISITOR BUTTON -->
    <a href="add.php" class="btn btn-new">+ Add Visitor</a>

    <!-- FILTER CARD -->
    <div class="filter-card mb-4">
        <h5 class="fw-bold mb-3">Search & Filter Visitors</h5>

        <form method="GET" class="row g-3">

            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date" class="form-control"
                       value="<?= htmlspecialchars($from_date); ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date" class="form-control"
                       value="<?= htmlspecialchars($to_date); ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">Search Visitor Name</label>
                <input type="text" name="search_name" class="form-control"
                       placeholder="Enter last name or first name"
                       value="<?= htmlspecialchars($name); ?>">
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-filter w-50">Filter</button>
                <a href="dashboard.php" class="btn btn-reset w-50">Reset</a>
            </div>

        </form>
    </div>

    <!-- VISITOR LIST TABLE -->
    <div class="table-wrapper">
        <h5 class="fw-bold mb-3">
            Visitor List
            <?php if ($from_date && $to_date): ?>
                <small class="text-muted">(<?= $from_date ?> to <?= $to_date ?>)</small>
            <?php endif; ?>
        </h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Last Name</th>
                    <th>First Name</th>
                    <th>Contact</th>
                    <th>Address</th>
                    <th>School/Office</th>
                    <th>Purpose</th>
                    <th>Time</th>
                    <th width="90">Action</th>
                </tr>
                </thead>

                <tbody>
                <?php if (empty($today_visitors)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-3">
                            No visitors found.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($today_visitors as $v): ?>
                    <tr>
                        <td><?= date("d M Y", strtotime($v['visit_date'])); ?></td>
                        <td><?= $v['last_name']; ?></td>
                        <td><?= $v['first_name']; ?></td>
                        <td><?= $v['contact']; ?></td>
                        <td><?= $v['address']; ?></td>
                        <td><?= $v['school_office']; ?></td>
                        <td><?= ucfirst($v['purpose']); ?></td>
                        <td><?= date("h:i A", strtotime($v['visit_time'])); ?></td>
                        <td class="text-center">
                            <a href="delete.php?id=<?= $v['id']; ?>"
                               onclick="return confirm('Delete this visitor record?');"
                               class="btn btn-del btn-sm">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>

    <!-- STATS -->
    <div class="row text-center mt-4 g-3">

        <div class="col-md-4">
            <div class="stats-box">
                <div class="stats-title">TODAY</div>
                <div class="stats-number stats-today"><?= $stats['total']; ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stats-box">
                <div class="stats-title">EXAM</div>
                <div class="stats-number stats-exam"><?= $stats['exam']; ?></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stats-box">
                <div class="stats-title">OTHERS</div>
                <div class="stats-number stats-others"><?= $stats['others']; ?></div>
            </div>
        </div>

    </div>

</div>
</body>
</html>
