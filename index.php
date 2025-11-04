<?php
include 'includes/db.php';
// Handle add task
if (isset($_POST['add_task'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $priority = $_POST['priority'];
    $due = $_POST['due_date'];

    $stmt = $conn->prepare("INSERT INTO tasks (title, description, priority, due_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $desc, $priority, $due);
    $stmt->execute();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id=$id");
    header("Location: index.php");
}

// Handle status toggle
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $conn->query("UPDATE tasks SET is_done = NOT is_done WHERE id=$id");
    header("Location: index.php");
}

// Handle search
$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'All';
$query = "SELECT * FROM tasks WHERE title LIKE '%$search%'";

if ($filter == 'Completed') $query .= " AND is_done=1";
elseif ($filter == 'Pending') $query .= " AND is_done=0";

$query .= " ORDER BY priority='High' DESC, due_date ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Advanced To-Do App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f6fa; }
    .done { text-decoration: line-through; color: gray; }
    .card { border-radius: 1rem; }
  </style>
</head>
<body>
<div class="container py-5">
  <h2 class="text-center mb-4">📝 Advanced To-Do Application</h2>

  <!-- Add Task Form -->
  <div class="card p-4 mb-4 shadow-sm">
    <form method="POST" class="row g-3">
      <div class="col-md-4">
        <input type="text" name="title" class="form-control" placeholder="Task title" required>
      </div>
      <div class="col-md-3">
        <select name="priority" class="form-select">
          <option>Low</option>
          <option>Medium</option>
          <option>High</option>
        </select>
      </div>
      <div class="col-md-3">
        <input type="date" name="due_date" class="form-control">
      </div>
      <div class="col-md-12">
        <textarea name="description" class="form-control" rows="2" placeholder="Task description (optional)"></textarea>
      </div>
      <div class="col-md-2">
        <button type="submit" name="add_task" class="btn btn-primary w-100">Add Task</button>
      </div>
    </form>
  </div>

  <!-- Search and Filter -->
  <form method="GET" class="d-flex mb-4 gap-2">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Search tasks...">
    <select name="filter" class="form-select">
      <option <?= $filter=='All'?'selected':'' ?>>All</option>
      <option <?= $filter=='Completed'?'selected':'' ?>>Completed</option>
      <option <?= $filter=='Pending'?'selected':'' ?>>Pending</option>
    </select>
    <button class="btn btn-secondary">Filter</button>
  </form>

  <!-- Task List -->
  <div class="card p-3 shadow-sm">
    <table class="table table-hover">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Task</th>
          <th>Priority</th>
          <th>Due Date</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): $i = 1; ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td class="<?= $row['is_done'] ? 'done' : '' ?>">
                <strong><?= htmlspecialchars($row['title']) ?></strong><br>
                <small><?= htmlspecialchars($row['description']) ?></small>
              </td>
              <td>
                <span class="badge bg-<?= $row['priority']=='High'?'danger':($row['priority']=='Medium'?'warning':'secondary') ?>">
                  <?= $row['priority'] ?>
                </span>
              </td>
              <td><?= $row['due_date'] ?></td>
              <td>
                <span class="badge bg-<?= $row['is_done']?'success':'info' ?>">
                  <?= $row['is_done'] ? 'Completed' : 'Pending' ?>
                </span>
              </td>
              <td>
                <a href="?toggle=<?= $row['id'] ?>" class="btn btn-sm btn-outline-success">Toggle</a>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this task?')" class="btn btn-sm btn-outline-danger">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center text-muted">No tasks found</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
