<?php
include "db.php";
session_start();

// Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if (mysqli_query($con,"DELETE FROM students WHERE id=$id")) {
        header("Location: student_records.php?deleted=1");
    } else {
        header("Location: student_records.php?error=1");
    }
    // exit();
}

// Field selection
if (isset($_POST['show_fields']) && !empty($_POST['fields'])) {
    $_SESSION['selected_fields'] = $_POST['fields'];
}
$selected_fields = $_SESSION['selected_fields'] ?? [];

// Filter
$where = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($con,$_GET['search']);
    $where = "WHERE name LIKE '%$search%' OR enroll_no LIKE '%$search%' OR degree LIKE '%$search%'";
}
$query = "SELECT * FROM students $where ORDER BY id DESC";
$students = mysqli_query($con,$query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Records</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="style.css">

</head>
<body>
  <div class="card">
    <h2>Student Records</h2>
    <div class="card" style="margin-bottom:20px;">
      <h2>Select Fields</h2>
      <form method="POST" class="field-form">
        <div class="checkbox-grid">
          <?php foreach (['id','name','enroll_no','degree','mo_no','hostel','pre_degree','pre_school'] as $field): ?>
            <label><input type="checkbox" name="fields[]" value="<?= $field ?>" <?= in_array($field,$selected_fields) ? "checked":"" ?>> <?= ucfirst(str_replace("_"," ",$field)) ?></label>
          <?php endforeach; ?>
        </div>
        <div style="margin-top:20px;"><button type="submit" name="show_fields">Show Data</button></div>
      </form>
    </div>
    <div class="card" style="margin-bottom:20px;">
      <h2>Filter Students</h2>
      <form method="GET" class="field-form" id="searchForm">
        <input type="text" name="search" id="searchBox" placeholder="🔍 Search by name, enroll no, degree" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
      </form>
    </div>
    <?php if (!empty($selected_fields)): ?>
      <div class="table-container">
        <table>
          <tr>
            <?php foreach ($selected_fields as $field): ?><th><?= ucfirst(str_replace("_"," ",$field)) ?></th><?php endforeach; ?>
            <th>Actions</th>
          </tr>
          <?php while($row=mysqli_fetch_assoc($students)): ?>
            <tr>
              <?php foreach ($selected_fields as $field): ?><td><?= $row[$field] ?></td><?php endforeach; ?>
              <td>
                <a href="student_register.php?e_id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                <a href="student_records.php?delete=<?= $row['id'] ?>" class="delete-btn">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </table>
      </div>
    <?php else: ?>
      <p style="text-align:center;">👆 Select fields above to view data.</p>
    <?php endif; ?>
    <div style="text-align:center;margin-top:20px;">
      <a href="student_register.php" style="color:#f9d423;font-weight:600;">➕ Register Student</a>
    </div>
  </div>

<script>
  const searchBox=document.getElementById('searchBox');
  const searchForm=document.getElementById('searchForm');
  searchBox.addEventListener("input",function(){clearTimeout(this.delay);this.delay=setTimeout(()=>{searchForm.submit();},500);});
  function showToast(msg,type='success'){const t=document.createElement('div');t.className=`toast ${type}`;t.innerText=msg;document.body.appendChild(t);setTimeout(()=>t.classList.add('show'),100);setTimeout(()=>{t.classList.remove('show');setTimeout(()=>document.body.removeChild(t),300);},3000);}
</script>
<?php if(isset($_GET['success'])): ?><script>showToast('Student registered 🎉');</script>
<?php elseif(isset($_GET['edited'])): ?><script>showToast('Student updated ✏️');</script>
<?php elseif(isset($_GET['deleted'])): ?><script>showToast('Student deleted 🗑️');</script>
<?php endif; ?>
</body>
</html>
