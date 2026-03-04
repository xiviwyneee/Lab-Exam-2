<?php
require_once 'connection.php';
require_once 'Enrollment.php';

$message  = '';
$msgType  = '';
$editData = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $fn = trim($_POST['FirstName']      ?? '');
        $ln = trim($_POST['LastName']       ?? '');
        $em = trim($_POST['Email']          ?? '');
        $co = trim($_POST['CourseName']     ?? '');
        $dt = trim($_POST['EnrollmentDate'] ?? '');

        if ($fn && $ln && $em && $co && $dt) {
            $student    = new Student($fn, $ln, $em);
            $enrollment = new Enrollment($student, $co, $dt);
            if ($enrollment->create()) {
                $message = "Student enrolled successfully.";
                $msgType = 'success';
            } else {
                $message = 'Insert failed. Email may already be in use.';
                $msgType = 'error';
            }
        } else {
            $message = 'All fields are required.';
            $msgType = 'error';
        }

    } elseif ($action === 'update') {
        $sid = (int)($_POST['StudentId']     ?? 0);
        $fn  = trim($_POST['FirstName']      ?? '');
        $ln  = trim($_POST['LastName']       ?? '');
        $em  = trim($_POST['Email']          ?? '');
        $co  = trim($_POST['CourseName']     ?? '');
        $dt  = trim($_POST['EnrollmentDate'] ?? '');

        if ($sid && $fn && $ln && $em && $co && $dt) {
            $existing = Enrollment::readOne($sid);
            if ($existing) {
                $student    = new Student($fn, $ln, $em, $sid);
                $enrollment = new Enrollment($student, $co, $dt, (int)$existing['EnrollmentId']);
                if ($enrollment->update()) {
                    $message = "Record updated successfully.";
                    $msgType = 'success';
                } else {
                    $message = 'Update failed.';
                    $msgType = 'error';
                }
            }
        } else {
            $message = 'All fields are required.';
            $msgType = 'error';
        }

    } elseif ($action === 'delete') {
        $sid = (int)($_POST['StudentId'] ?? 0);
        if ($sid && Enrollment::delete($sid)) {
            $message = "Record deleted successfully.";
            $msgType = 'success';
        } else {
            $message = 'Delete failed.';
            $msgType = 'error';
        }
    }
}

if (isset($_GET['edit'])) {
    $editData = Enrollment::readOne((int)$_GET['edit']);
}

$records = Enrollment::readAll();

$courses = [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">

    <div class="form-panel">
        <div class="form-title">
            <h2><?= $editData ? 'Edit Student' : 'Enroll Student' ?></h2>
        </div>

        <?php if ($message): ?>
            <div class="alert <?= $msgType ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <input type="hidden" name="action" value="<?= $editData ? 'update' : 'create' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="StudentId" value="<?= (int)$editData['StudentId'] ?>">
            <?php endif; ?>

            <div class="field">
                <label>First Name</label>
                <input type="text" name="FirstName"
                       value="<?= htmlspecialchars($editData['FirstName'] ?? '') ?>"
                       placeholder="First Name" required>
            </div>

            <div class="field">
                <label>Last Name</label>
                <input type="text" name="LastName"
                       value="<?= htmlspecialchars($editData['LastName'] ?? '') ?>"
                       placeholder="Last Name" required>
            </div>

            <div class="field">
                <label>Email Address</label>
                <input type="email" name="Email"
                       value="<?= htmlspecialchars($editData['Email'] ?? '') ?>"
                       placeholder="Email Address" required>
            </div>

            <div class="field">
                <label>Course</label>
                <input type="text" name="CourseName"
                       value="<?= htmlspecialchars($editData['CourseName'] ?? '') ?>"
                       placeholder="Enter course name" required>
            </div>

            <div class="field">
                <label>Enrollment Date</label>
                <input type="datetime-local" name="EnrollmentDate"
                       value="<?= htmlspecialchars(isset($editData['EnrollmentDate']) ? date('Y-m-d\TH:i', strtotime($editData['EnrollmentDate'])) : date('Y-m-d\TH:i')) ?>"
                       required>
            </div>

            <div class="form-btns">
                <?php if ($editData): ?>
                    <button type="submit" class="btn-main">Save Changes</button>
                    <a href="index.php" class="btn-cancel">Cancel</a>
                <?php else: ?>
                    <button type="submit" class="btn-main">Complete Enrollment</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="table-panel">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr>
                        <td colspan="4" class="empty">No students enrolled yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($records as $row): ?>
                    <tr>
                        <td class="td-name">
                            <div class="name">
                                <?= htmlspecialchars(strtoupper($row['FirstName'] . ' ' . $row['LastName'])) ?>
                            </div>
                            <div class="email">
                                <?= htmlspecialchars($row['Email']) ?>
                            </div>
                        </td>
                        <td>
                            <span class="course-badge">
                                <?= htmlspecialchars($row['CourseName']) ?>
                            </span>
                        </td>
                        <td class="td-date">
                            <?= $row['EnrollmentDate'] ? date('M d, Y', strtotime($row['EnrollmentDate'])) : '—' ?>
                        </td>
                        <td>
                            <a href="index.php?edit=<?= (int)$row['StudentId'] ?>" class="act-edit">Edit</a>
                            <form method="POST" action="index.php" style="display:inline"
                                  onsubmit="return confirm('Delete this record?')">
                                <input type="hidden" name="action"    value="delete">
                                <input type="hidden" name="StudentId" value="<?= (int)$row['StudentId'] ?>">
                                <button type="submit" class="act-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>