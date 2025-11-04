$(document).ready(function() {
  loadTasks();

  // Add task
  $('#addTaskForm').submit(function(e) {
    e.preventDefault();
    $.post('ajax/add_task.php', $(this).serialize(), function() {
      $('#addTaskForm')[0].reset();
      loadTasks();
    });
  });

  // Search and filter
  $('#searchInput, #filterSelect').on('input change', function() {
    loadTasks();
  });

  // Load tasks dynamically
  function loadTasks() {
    const search = $('#searchInput').val();
    const filter = $('#filterSelect').val();

    $.get('ajax/fetch_tasks.php', { search, filter }, function(data) {
      $('#taskContainer').html(data);
    });
  }

  // Delegate actions for dynamic elements
  $('#taskContainer').on('click', '.btn-delete', function() {
    if (confirm('Delete this task?')) {
      $.get('ajax/delete_task.php', { id: $(this).data('id') }, loadTasks);
    }
  });

  $('#taskContainer').on('click', '.btn-toggle', function() {
    $.get('ajax/toggle_task.php', { id: $(this).data('id') }, loadTasks);
  });
});
