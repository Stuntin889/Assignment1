<?php $title = "Dashboard"; require __DIR__ . "/partials/header.php"; ?>
<div class="card">
  <h2>Students</h2>
  <a class="btn" href="index.php?action=student_create">+ Add Student</a>

  <table style="margin-top:14px;">
    <thead>
      <tr>
        <th>Name</th>
        <th>Student ID</th>
        <th>Email</th>
        <th style="width:120px;">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($students)): ?>
        <tr><td colspan="4" class="muted">No students yet.</td></tr>
      <?php else: ?>
        <?php foreach ($students as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s["name"]) ?></td>
            <td><?= htmlspecialchars($s["student_id"]) ?></td>
            <td><?= htmlspecialchars($s["email"]) ?></td>
            <td>
              <a class="btn" href="index.php?action=student_delete&id=<?= (int)$s["id"] ?>"
                 onclick="return confirm('Delete this student?');">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . "/partials/footer.php"; ?>