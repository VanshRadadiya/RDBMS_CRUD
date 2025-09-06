<?php
include "db.php";
session_start();

// Fetch existing student for edit
if (isset($_GET['e_id'])) {
    $id = intval($_GET['e_id']);
    $select_single = "SELECT * FROM students WHERE id = '$id'";
    $u_data = mysqli_query($con, $select_single);
    $u_row = mysqli_fetch_assoc($u_data);
}

// Insert / Update
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $enroll_no = trim($_POST['enroll_no']);
    $degree = trim($_POST['degree']);
    $pre_degree = trim($_POST['pre_degree']);
    $pre_school = trim($_POST['pre_school']);
    $mo_no = trim($_POST['mo_no']);
    $hostel = isset($_POST['hostel']) ? 1 : 0;

    $old_values = compact('name','enroll_no','degree','pre_degree','pre_school','mo_no','hostel');

    // Validation
    if (!preg_match("/^[a-zA-Z\s]{3,}$/", $name)) {
        $errors['name'] = "Name must be at least 3 letters long.";
    }
    if (!preg_match("/^[a-zA-Z0-9]{5,}$/", $enroll_no)) {
        $errors['enroll_no'] = "Enroll No must be at least 5 characters.";
    }

    // Unique check
    $check_query = "SELECT id FROM students WHERE enroll_no = '$enroll_no'";
    if (isset($_GET['e_id'])) {
        $check_query .= " AND id != '$id'";
    }
    $check_result = mysqli_query($con, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        $errors['enroll_no'] = "This Enroll No is already registered.";
    }

    if (strlen($degree) < 2) {
        $errors['degree'] = "Please enter a valid Degree.";
    }
    if (strlen($pre_degree) < 2) {
        $errors['pre_degree'] = "Please enter a valid Previous Degree.";
    }
    if (!preg_match("/^[0-9]{10}$/", $mo_no)) {
        $errors['mo_no'] = "Mobile number must be 10 digits.";
    }

    // If valid → insert or update
    if (empty($errors)) {
        if (isset($_GET['e_id'])) {
            $query = "UPDATE students SET 
                        name='$name', enroll_no='$enroll_no', degree='$degree',
                        pre_degree='$pre_degree', pre_school='$pre_school',
                        mo_no='$mo_no', hostel='$hostel'
                      WHERE id='$id'";
            if (mysqli_query($con, $query)) {
                header("Location: student_records.php?edited=1");
                // exit();
            }
        } else {
            $query = "INSERT INTO students (name,enroll_no,degree,pre_degree,pre_school,mo_no,hostel) 
                      VALUES ('$name','$enroll_no','$degree','$pre_degree','$pre_school','$mo_no','$hostel')";
            if (mysqli_query($con, $query)) {
                header("Location: student_records.php?success=1");
                // exit();
            }
        }
        $errors['general'] = "Something went wrong!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Registration</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card1">
    <h1><?= isset($_GET['e_id']) ? "Edit Student" : "Student Registration" ?></h1>
    <form method="POST">
      <!-- Fields (same as before) -->
      <div class="form-group"><i>👤</i>
        <input type="text" name="name" placeholder=" " value="<?= htmlspecialchars($old_values['name'] ?? @$u_row['name'] ?? '') ?>" required>
        <label>Name</label>
        <?php if(isset($errors['name'])): ?><small style="color:#ffb3b3;"><?= $errors['name'] ?></small><?php endif; ?>
      </div>
      <div class="form-group"><i>🆔</i>
        <input type="text" name="enroll_no" placeholder=" " value="<?= htmlspecialchars($old_values['enroll_no'] ?? @$u_row['enroll_no'] ?? '') ?>" required>
        <label>Enroll No</label>
        <?php if(isset($errors['enroll_no'])): ?><small style="color:#ffb3b3;"><?= $errors['enroll_no'] ?></small><?php endif; ?>
      </div>
      <div class="form-group"><i>🎓</i>
        <input type="text" name="degree" placeholder=" " value="<?= htmlspecialchars($old_values['degree'] ?? @$u_row['degree'] ?? '') ?>" required>
        <label>Degree</label>
        <?php if(isset($errors['degree'])): ?><small style="color:#ffb3b3;"><?= $errors['degree'] ?></small><?php endif; ?>
      </div>
      <div class="form-group"><i>📜</i>
        <input type="text" name="pre_degree" placeholder=" " value="<?= htmlspecialchars($old_values['pre_degree'] ?? @$u_row['pre_degree'] ?? '') ?>" required>
        <label>Previous Degree</label>
        <?php if(isset($errors['pre_degree'])): ?><small style="color:#ffb3b3;"><?= $errors['pre_degree'] ?></small><?php endif; ?>
      </div>
      <div class="form-group"><i>🏫</i>
        <input type="text" name="pre_school" placeholder=" " value="<?= htmlspecialchars($old_values['pre_school'] ?? @$u_row['pre_school'] ?? '') ?>">
        <label>Previous School</label>
      </div>
      <div class="form-group"><i>📞</i>
        <input type="number" name="mo_no" placeholder=" " value="<?= htmlspecialchars($old_values['mo_no'] ?? @$u_row['mo_no'] ?? '') ?>" required>
        <label>Mobile No</label>
        <?php if(isset($errors['mo_no'])): ?><small style="color:#ffb3b3;"><?= $errors['mo_no'] ?></small><?php endif; ?>
      </div>
      <div class="checkbox-row">
        <input type="checkbox" id="hostel" name="hostel" <?= ((isset($old_values['hostel']) && $old_values['hostel']) || @$u_row['hostel']=="1") ? "checked" : "" ?>>
        <label for="hostel">Require Hostel</label>
      </div>
      <div class="actions">
        <button type="reset" class="ghost">Reset</button>
        <button type="submit" name="submit" class="primary"><?= isset($_GET['e_id']) ? "Update" : "Submit" ?></button>
      </div>
    </form>
    <div style="text-align:center;margin-top:20px;">
      <a href="student_records.php" style="color:#f9d423;font-weight:600;">⬅ Back to Records</a>
    </div>
  </div>
</body>
</html>
