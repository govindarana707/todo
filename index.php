<?php
include 'includes/db.php';

// Add task
if (isset($_POST['add_task'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $priority = $_POST['priority'];
    $due = $_POST['due_date'];

    $stmt = $conn->prepare("INSERT INTO tasks (title, description, priority, due_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $desc, $priority, $due);
    $stmt->execute();
    header("Location: index.php");
}

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id=$id");
    header("Location: index.php");
}

// Toggle status
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $conn->query("UPDATE tasks SET is_done = NOT is_done WHERE id=$id");
    header("Location: index.php");
}

// Search + Filter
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
  <title>✨ Advanced To-Do App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
    }
    .main-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      box-shadow: 0 4px 30px rgba(0,0,0,0.1);
      backdrop-filter: blur(8px);
      padding: 2rem;
    }
    .done {
      text-decoration: line-through;
      color: #888;
    }
    .priority-high { border-left: 5px solid #dc3545; }
    .priority-medium { border-left: 5px solid #ffc107; }
    .priority-low { border-left: 5px solid #6c757d; }
    .btn-icon {
      border-radius: 50%;
      width: 34px; height: 34px;
      display: flex; align-items: center; justify-content: center;
      transition: all 0.3s;
    }
    .btn-icon:hover {
      transform: scale(1.1);
    }
    .overdue {
      background-color: #ffe3e3;
    }
    .table-hover tbody tr:hover {
      background-color: #f1f9ff;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="main-card mx-auto" style="max-width: 950px;">
      <h2 class="text-center fw-bold mb-4 text-primary">
        <i class="bi bi-check2-square"></i> Advanced To-Do Application
      </h2>

      <!-- Add Task Form -->
      <form method="POST" class="row g-3 mb-4">
        <div class="col-md-4">
          <input type="text" name="title" class="form-control form-control-lg" placeholder="Task title" required>
        </div>
        <div class="col-md-3">
          <select name="priority" class="form-select form-select-lg">
            <option>Low</option>
            <option>Medium</option>
            <option>High</option>
          </select>
        </div>
        <div class="col-md-3">
          <input type="date" name="due_date" class="form-control form-control-lg">
        </div>
        <div class="col-md-2 d-grid">
          <button type="submit" name="add_task" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle"></i> Add
          </button>
        </div>
        <div class="col-md-12">
          <textarea name="description" class="form-control" rows="2" placeholder="Task description (optional)"></textarea>
        </div>
      </form>

      <!-- Search and Filter -->
      <form method="GET" class="d-flex mb-4 gap-2">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="🔍 Search tasks...">
        <select name="filter" class="form-select">
          <option <?= $filter=='All'?'selected':'' ?>>All</option>
          <option <?= $filter=='Completed'?'selected':'' ?>>Completed</option>
          <option <?= $filter=='Pending'?'selected':'' ?>>Pending</option>
        </select>
        <button class="btn btn-secondary"><i class="bi bi-filter"></i></button>
      </form>

      <!-- Task Table -->
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-primary text-center">
            <tr>
              <th>#</th>
              <th>Task</th>
              <th>Priority</th>
              <th>Due Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody class="text-center">
            <?php if ($result->num_rows > 0): $i = 1; ?>
              <?php while ($row = $result->fetch_assoc()):
                $priorityClass = strtolower($row['priority']);
                $dueClass = ($row['due_date'] && $row['due_date'] < date('Y-m-d') && !$row['is_done']) ? 'overdue' : '';
              ?>
                <tr class="priority-<?= $priorityClass ?> <?= $dueClass ?>">
                  <td><?= $i++ ?></td>
                  <td class="text-start <?= $row['is_done'] ? 'done' : '' ?>">
                    <strong><?= htmlspecialchars($row['title']) ?></strong><br>
                    <small class="text-muted"><?= htmlspecialchars($row['description']) ?></small>
                  </td>
                  <td>
                    <span class="badge bg-<?= $row['priority']=='High'?'danger':($row['priority']=='Medium'?'warning text-dark':'secondary') ?>">
                      <?= $row['priority'] ?>
                    </span>
                  </td>
                  <td><?= $row['due_date'] ?: '-' ?></td>
                  <td>
                    <span class="badge bg-<?= $row['is_done']?'success':'info' ?>">
                      <?= $row['is_done'] ? 'Completed' : 'Pending' ?>
                    </span>
                  </td>
                  <td>
                    <a href="?toggle=<?= $row['id'] ?>" class="btn btn-icon btn-outline-success" title="Toggle Status">
                      <i class="bi bi-arrow-repeat"></i>
                    </a>
                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this task?')" class="btn btn-icon btn-outline-danger" title="Delete Task">
                      <i class="bi bi-trash3"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-muted text-center py-4">✨ No tasks found</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
