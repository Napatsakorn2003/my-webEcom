<?php
session_start();
include 'condb.php';

// Handle Add, Edit, Delete, and Toggle is_active actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $discountCode = $_POST['discount_code'];
        $discountType = $_POST['discount_type'];
        $discountValue = $_POST['discount_value'];
        $startDate = $_POST['start_date'];
        $endDate = $_POST['end_date'];

        $sql = "INSERT INTO discount_code (discount_code, discount_type, discount_value, start_date, end_date, is_active)
                VALUES ('$discountCode', '$discountType', '$discountValue', '$startDate', '$endDate', TRUE)";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Discount code added successfully!";
        } else {
            $_SESSION['error'] = "Error adding discount code.";
        }
    }

    if (isset($_POST['edit'])) {
        $discountID = $_POST['discount_id'];
        $discountCode = $_POST['discount_code'];
        $discountType = $_POST['discount_type'];
        $discountValue = $_POST['discount_value'];
        $startDate = $_POST['start_date'];
        $endDate = $_POST['end_date'];

        $sql = "UPDATE discount_code 
                SET discount_code='$discountCode', discount_type='$discountType', discount_value='$discountValue', start_date='$startDate', end_date='$endDate'
                WHERE discount_id='$discountID'";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Discount code updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating discount code.";
        }
    }

    if (isset($_POST['delete'])) {
        $discountID = $_POST['discount_id'];

        $deleteOrderSQL = "DELETE FROM tb_order WHERE discount_id='$discountID'";
        mysqli_query($conn, $deleteOrderSQL);

        $sql = "DELETE FROM discount_code WHERE discount_id='$discountID'";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Discount code deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting discount code.";
        }
    }

    // Toggle is_active
    if (isset($_POST['toggle_active'])) {
        $discountID = $_POST['discount_id'];
        $currentStatus = $_POST['is_active'];

        $newStatus = $currentStatus ? 0 : 1;

        $sql = "UPDATE discount_code SET is_active='$newStatus' WHERE discount_id='$discountID'";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Discount code status updated successfully!";
        } else {
            $_SESSION['error'] = "Error updating discount code status.";
        }
    }
}

$discounts = mysqli_query($conn, "SELECT * FROM discount_code");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discount_Code</title>
    <link rel="icon" type="image/x-icon" href="./img/logo2.png">
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body, .navbar-nav .nav-link, .navbar-brand, h5, h6, b {
    font-family: 'Kanit', sans-serif;
}

/* Card และ Form */
.card {
    border-radius: 12px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}
.card-body {
    padding: 20px;
}
input.form-control, select.form-select {
    border-radius: 8px;
    padding: 8px 12px;
    margin-bottom: 12px;
}
button.btn-primary, button.btn-warning, button.btn-success, button.btn-secondary {
    border-radius: 8px;
    transition: all 0.3s ease;
}
button.btn-primary:hover {
    background-color: #0d6efd;
    color: #fff;
}
button.btn-warning:hover {
    background-color: #ffc107;
    color: #212529;
}
button.btn-success:hover {
    background-color: #198754;
}
button.btn-secondary:hover {
    background-color: #6c757d;
}

/* ตาราง */
.table-hover tbody tr:nth-child(even) {
    background-color: #f8f9fa;
}
.table-hover tbody tr:hover {
    background-color: #e9ecef;
    transition: 0.3s;
}

/* Modal */
.modal-content {
    border-radius: 12px;
}
.modal-header {
    border-bottom: 1px solid #dee2e6;
}
.modal-title {
    font-weight: 600;
}

/* Responsive */
@media (max-width: 768px) {
    .table-responsive {
        overflow-x: auto;
    }
    .btn {
        margin-bottom: 8px;
        width: 100%;
    }
}
</style>

</head>
<body>

<?php include 'menu1.php'; ?>
    
    <div class="container">
        <h1 class="mb-4">Manage Discount Codes</h1>
        
        <!-- Add Discount Code Form -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="post" action="discount_code.php">
                    <div class="mb-3">
                        <label for="discount_code" class="form-label">Discount Code</label>
                        <input type="text" class="form-control" id="discount_code" name="discount_code" required>
                    </div>
                    <div class="mb-3">
                        <label for="discount_type" class="form-label">Discount Type</label>
                        <select class="form-select" id="discount_type" name="discount_type" required>
                            <option value="Percentage">Percentage</option>
                            <option value="Fixed">Fixed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="discount_value" class="form-label">Discount Value</label>
                        <input type="number" step="0.01" class="form-control" id="discount_value" name="discount_value" required>
                    </div>
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" required>
                    </div>
                    <button type="submit" name="add" class="btn btn-primary">Add Discount Code</button>
                </form>
            </div>
        </div>

        <!-- Discount Code List -->
        <div class="card">
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($discounts)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['discount_id']) ?></td>
                            <td><?= htmlspecialchars($row['discount_code']) ?></td>
                            <td><?= htmlspecialchars($row['discount_type']) ?></td>
                            <td><?= htmlspecialchars($row['discount_value']) ?></td>
                            <td><?= htmlspecialchars($row['start_date']) ?></td>
                            <td><?= htmlspecialchars($row['end_date']) ?></td>
                            <td>
                                <form method="post" action="discount_code.php" style="display:inline;">
                                    <input type="hidden" name="discount_id" value="<?= $row['discount_id'] ?>">
                                    <input type="hidden" name="is_active" value="<?= $row['is_active'] ?>">
                                    <button type="submit" name="toggle_active" class="btn btn-<?= $row['is_active'] ? 'success' : 'secondary' ?> btn-sm">
                                        <?= $row['is_active'] ? 'Active' : 'Inactive' ?>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <!-- Edit Button -->
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['discount_id'] ?>">แก้ไข</button>

                                <!-- Delete Button -->
                                <!-- <form method="post" action="discount_code.php" style="display:inline;">
                                    <input type="hidden" name="discount_id" value="<?= $row['discount_id'] ?>">
                                    <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                                </form> -->
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?= $row['discount_id'] ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editModalLabel">Edit Discount Code</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="post" action="discount_code.php">
                                            <input type="hidden" name="discount_id" value="<?= $row['discount_id'] ?>">
                                            <div class="mb-3">
                                                <label for="discount_code" class="form-label">Discount Code</label>
                                                <input type="text" class="form-control" id="discount_code" name="discount_code" value="<?= htmlspecialchars($row['discount_code']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="discount_type" class="form-label">Discount Type</label>
                                                <select class="form-select" id="discount_type" name="discount_type" required>
                                                    <option value="Percentage" <?= $row['discount_type'] == 'Percentage' ? 'selected' : '' ?>>Percentage</option>
                                                    <option value="Fixed" <?= $row['discount_type'] == 'Fixed' ? 'selected' : '' ?>>Fixed</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="discount_value" class="form-label">Discount Value</label>
                                                <input type="number" step="0.01" class="form-control" id="discount_value" name="discount_value" value="<?= htmlspecialchars($row['discount_value']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="start_date" class="form-label">Start Date</label>
                                                <input type="date" class="form-control" id="start_date" name="start_date" value="<?= htmlspecialchars($row['start_date']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="end_date" class="form-label">End Date</label>
                                                <input type="date" class="form-control" id="end_date" name="end_date" value="<?= htmlspecialchars($row['end_date']) ?>" required>
                                            </div>
                                            <button type="submit" name="edit" class="btn btn-primary">ยืนยัน</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <?php
    if (isset($_SESSION['success'])) { 
        echo "<script>
            Swal.fire({
                title: 'Success',
                text: '".$_SESSION['success']."',
                icon: 'success'
            });
        </script>";
        unset($_SESSION['success']);
    } elseif (isset($_SESSION['error'])) {
        echo "<script>
            Swal.fire({
                title: 'Error',
                text: '".$_SESSION['error']."',
                icon: 'error'
            });
        </script>";
        unset($_SESSION['error']);
    }
    ?>

</body>
</html>
