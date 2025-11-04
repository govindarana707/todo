<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🌟 NeoTask PRO – Smart Productivity Dashboard</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
:root {
  --primary-color: #4f46e5;
  --secondary-color: #10b981;
  --tertiary-color: #f59e0b;
  --danger-color: #ef4444;
  --bg-light: #f9fafb;
  --bg-dark: #0f172a;
  --card-bg-light: #ffffff;
  --card-bg-dark: #1e293b;
  --text-light: #f1f5f9;
  --text-dark: #111827;
  --border-radius: 0.75rem;
  --transition: 0.3s ease;
  --shadow-light: 0 6px 18px rgba(0,0,0,0.08);
  --shadow-dark: 0 8px 25px rgba(0,0,0,0.4);
  --font-family: 'Inter', sans-serif;
}

/* Body */
body { font-family: var(--font-family); background: var(--bg-light); color: var(--text-dark); margin:0; display:flex; overflow:hidden; height:100vh; transition: background-color var(--transition), color var(--transition);}
body.dark-mode { background: var(--bg-dark); color: var(--text-light); }

/* Sidebar */
#sidebar { width:280px; background: var(--card-bg-light); box-shadow: var(--shadow-light); height:100vh; display:flex; flex-direction:column; padding:2rem 1.5rem; border-right:1px solid #e5e7eb; transition: all 0.4s; }
body.dark-mode #sidebar { background: var(--card-bg-dark); border-right-color: #334155; box-shadow: var(--shadow-dark); }
#sidebar .logo { font-weight:700; font-size:1.75rem; display:flex; align-items:center; gap:0.5rem; color: var(--primary-color); margin-bottom:2.5rem; }
#sidebar nav ul { list-style:none; padding:0; margin:0; }
#sidebar nav ul li { margin-bottom:1rem; }
#sidebar nav ul li button { width:100%; padding:0.6rem 1rem; border:none; border-radius:var(--border-radius); background:transparent; font-weight:600; text-align:left; display:flex; align-items:center; gap:1rem; cursor:pointer; transition:all 0.3s ease;}
#sidebar nav ul li button.active, #sidebar nav ul li button:hover { background: linear-gradient(120deg, var(--primary-color), var(--secondary-color)); color:#fff; transform:translateX(3px); box-shadow:0 6px 20px rgba(79,70,229,0.35); }

/* Main Content */
#main-content { flex-grow:1; padding:2rem; overflow-y:auto; background: var(--bg-light); transition: background-color var(--transition);}
body.dark-mode #main-content { background: var(--card-bg-dark); }

/* Header */
#mainHeader { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:2rem; }
#mainHeader h2 { font-weight:700; margin:0; }
#mainHeader p { margin:0; color:#6b7280; }
body.dark-mode #mainHeader p { color:#d1d5db; }
#currentDateTime { font-weight:600; color:#4b5563; }
body.dark-mode #currentDateTime { color:#d1d5db; }

/* Stats */
#stats { display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:2rem; }
.stat-card { flex:1; min-width:140px; padding:1rem; border-radius:var(--border-radius); font-weight:600; display:flex; justify-content:space-between; align-items:center; box-shadow:var(--shadow-light); background:var(--card-bg-light);}
body.dark-mode .stat-card { background: var(--card-bg-dark); box-shadow: var(--shadow-dark);}
.stat-card.completed { background: var(--secondary-color); color:#fff; }
.stat-card.pending { background: var(--tertiary-color); color:#fff; }

/* Task Cards */
.subject-card { background: var(--card-bg-light); border-radius: var(--border-radius); box-shadow: var(--shadow-light); margin-bottom:1rem; padding:1rem; transition: all 0.3s ease;}
body.dark-mode .subject-card { background: var(--card-bg-dark); box-shadow: var(--shadow-dark);}
.subject-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;}
.subject-tasks { list-style:none; padding:0; margin:0;}
.task-card { display:flex; justify-content:space-between; align-items:center; gap:0.5rem; padding:0.75rem; border-radius:var(--border-radius); box-shadow: var(--shadow-light); margin-bottom:0.5rem; transition:all 0.3s ease; cursor:grab; background:#f0f4ff;}
body.dark-mode .task-card { box-shadow: var(--shadow-dark); background:#1f2937;}
.task-card.done .task-title { text-decoration: line-through; color:#9ca3af;}
.task-status { font-size:0.8rem; font-weight:600; margin-left:0.5rem; }
.task-info span { margin-right:0.5rem; }

/* Badges */
.badge-priority-high { background: var(--danger-color); color:#fff; padding:0.2rem 0.5rem; border-radius:var(--border-radius); }
.badge-priority-medium { background: var(--tertiary-color); color:#fff; padding:0.2rem 0.5rem; border-radius:var(--border-radius); }
.badge-priority-low { background: #6b7280; color:#fff; padding:0.2rem 0.5rem; border-radius:var(--border-radius); }

/* Task Actions */
.task-actions button { margin-left:3px; }

/* Floating Add Task Button */
#addTaskBtn { position:fixed; bottom:32px; right:32px; width:60px; height:60px; border-radius:50%; background:var(--primary-color); color:#fff; border:none; font-size:1.8rem; display:flex; justify-content:center; align-items:center; cursor:pointer; box-shadow:0 8px 18px rgba(79,70,229,0.5); transition: transform 0.25s ease;}
#addTaskBtn:hover { transform: scale(1.15); }

/* Progress */
.subject-progress { background:#e0e7ff; border-radius:6px; height:6px; margin-top:6px; overflow:hidden;}
.subject-progress .progress-bar { height:100%; background:#4f46e5;}

/* Responsive */
@media(max-width:900px){
  #sidebar{position:fixed; left:-280px; top:0; height:100vh; z-index:1600;}
  #sidebar.active{left:0;}
}
</style>
</head>
<body>

<!-- Sidebar -->
<aside id="sidebar">
  <div class="logo"><i class="bi bi-kanban-fill"></i> NeoTask PRO</div>
  <nav>
    <ul>
      <li><button class="active" data-tab="today"><i class="bi bi-calendar-day"></i> Today</button></li>
      <li><button data-tab="upcoming"><i class="bi bi-calendar3"></i> Upcoming</button></li>
      <li><button data-tab="backlog"><i class="bi bi-journal-text"></i> Backlog</button></li>
      <li><button data-tab="completed"><i class="bi bi-check2-circle"></i> Completed</button></li>
    </ul>
  </nav>
</aside>

<!-- Main Content -->
<main id="main-content">
  <header id="mainHeader">
    <div>
      <h2>NeoTask PRO Dashboard</h2>
      <p id="currentDateTime">Loading date...</p>
    </div>
    <div class="header-actions d-flex gap-2">
      <input type="date" id="filterDate" class="form-control form-control-sm">
      <button class="theme-toggle btn btn-outline-secondary" id="themeToggle"><i class="bi bi-moon-stars-fill"></i></button>
      <div class="user-profile" style="background-image:url('https://i.pravatar.cc/40'); width:40px;height:40px;border-radius:50%;"></div>
    </div>
  </header>

  <!-- Stats -->
  <section id="stats">
    <div class="stat-card total">Total: <span id="total-count">0</span></div>
    <div class="stat-card completed">Completed: <span id="completed-count">0</span></div>
    <div class="stat-card pending">Pending: <span id="pending-count">0</span></div>
  </section>

  <!-- Tasks -->
  <section id="tasks-section"></section>
</main>

<!-- Add Task Button -->
<button id="addTaskBtn" title="Add Task"><i class="bi bi-plus-lg"></i></button>

<!-- Task Modal -->
<div class="modal fade" id="taskModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title"><i class="bi bi-pencil-square"></i> <span id="modalMode">Add Task</span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="taskForm">
        <input type="hidden" id="taskId">
        <div class="mb-3">
          <label class="form-label">Subject *</label>
          <select class="form-select" id="taskSubject"></select>
        </div>
        <div class="mb-3">
          <label class="form-label">Task Title *</label>
          <input type="text" class="form-control" id="taskTitle" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Priority</label>
          <select class="form-select" id="taskPriority">
            <option value="Low">Low</option>
            <option value="Medium" selected>Medium</option>
            <option value="High">High</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Due Date</label>
          <input type="date" class="form-control" id="taskDueDate" required>
        </div>
        <div class="mb-3 text-end">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// --- State ---
let tasks = JSON.parse(localStorage.getItem('tasks')) || [];
let subjects = ["Mathematics","Science","English"];
let editTaskId = null;
let currentTab = 'today';

const tasksSection = document.getElementById('tasks-section');
const taskSubject = document.getElementById('taskSubject');
const taskTitle = document.getElementById('taskTitle');
const taskPriority = document.getElementById('taskPriority');
const taskForm = document.getElementById('taskForm');
const addTaskBtn = document.getElementById('addTaskBtn');
const taskDueDate = document.getElementById('taskDueDate');
const filterDate = document.getElementById('filterDate');

// --- Functions ---
function saveTasks() { localStorage.setItem('tasks', JSON.stringify(tasks)); renderTasks(); updateStats(); }
function updateStats() {
  document.getElementById('total-count').textContent = tasks.length;
  document.getElementById('completed-count').textContent = tasks.filter(t=>t.completed).length;
  document.getElementById('pending-count').textContent = tasks.filter(t=>!t.completed).length;
}

// Render Tasks
function renderTasks(){
  tasksSection.innerHTML = '';
  const selectedDate = filterDate.value ? new Date(filterDate.value) : new Date();
  
  subjects.forEach(subj => {
    let subjTasks = tasks.filter(t => t.subject === subj);

    if(currentTab === 'today') subjTasks = subjTasks.filter(t => new Date(t.due).toDateString() === selectedDate.toDateString());
    if(currentTab === 'upcoming') subjTasks = subjTasks.filter(t => new Date(t.due) > new Date());
    if(currentTab === 'completed') subjTasks = subjTasks.filter(t => t.completed);
    if(currentTab === 'backlog') subjTasks = subjTasks.filter(t => !t.completed && new Date(t.due) < new Date());
    if(subjTasks.length === 0) return;

    const card = document.createElement('div'); card.className='subject-card';
    card.innerHTML = `
      <div class="subject-header d-flex justify-content-between align-items-center">
        <h5>${subj}</h5>
      </div>
      <ul class="subject-tasks list-group list-group-flush"></ul>
    `;
    const ul = card.querySelector('.subject-tasks');

    subjTasks.forEach(t => {
      const li = document.createElement('li'); li.className = 'task-card list-group-item'+(t.completed?' done':'');
      const now = new Date();
      const dueDate = new Date(t.due);
      const status = t.completed ? 'Completed' : (t.started ? 'In Progress' : (dueDate < now ? 'Overdue':'Pending'));
      const timeRem = Math.max(0,dueDate-now);
      const hours = Math.floor(timeRem/3600000), mins=Math.floor((timeRem%3600000)/60000);

      li.innerHTML = `
        <div class="task-info">
          <span class="task-title">${t.title}</span>
          <span class="badge badge-priority-${t.priority.toLowerCase()}">${t.priority}</span>
          <span class="task-status">${status}</span>
          <span class="text-muted" style="font-size:0.8rem;">Due: ${dueDate.toLocaleDateString()} 23:59</span>
          <span class="text-primary" style="font-size:0.8rem;">${!t.completed && status!=='Overdue' ? `Time left: ${hours}h ${mins}m`:""}</span>
        </div>
        <div class="task-actions btn-group">
          <button class="btn btn-success btn-sm start-task" title="Start"><i class="bi bi-play-fill"></i></button>
          <button class="btn btn-primary btn-sm edit-task" title="Edit"><i class="bi bi-pencil-fill"></i></button>
          <button class="btn btn-warning btn-sm complete-task" title="Complete"><i class="bi bi-check-circle-fill"></i></button>
          <button class="btn btn-danger btn-sm delete-task" title="Delete"><i class="bi bi-trash-fill"></i></button>
        </div>
      `;

      li.querySelector('.start-task').onclick = ()=>{ t.started=true; saveTasks(); };
      li.querySelector('.edit-task').onclick = ()=>{ editTaskId=t.id; taskSubject.value=t.subject; taskTitle.value=t.title; taskPriority.value=t.priority; taskDueDate.value=new Date(t.due).toISOString().slice(0,10); new bootstrap.Modal(taskModal).show(); };
      li.querySelector('.complete-task').onclick = ()=>{ t.completed=!t.completed; saveTasks(); };
      li.querySelector('.delete-task').onclick = ()=>{ if(confirm('Delete this task?')){ tasks=tasks.filter(x=>x.id!==t.id); saveTasks(); }};
      ul.appendChild(li);
    });

    // Progress
    const total=subjTasks.length;
    const completed=subjTasks.filter(t=>t.completed).length;
    const progressPercent=total?Math.round((completed/total)*100):0;
    const progressContainer=document.createElement('div'); progressContainer.className='subject-progress mt-2';
    progressContainer.innerHTML=`<div class="progress-bar" style="width:${progressPercent}%;"></div>`;
    card.appendChild(progressContainer);

    tasksSection.appendChild(card);
  });
}

// Populate subjects
taskSubject.innerHTML = subjects.map(s=>`<option value="${s}">${s}</option>`).join('');

// Events
addTaskBtn.onclick = ()=>{ editTaskId=null; taskTitle.value=''; taskPriority.value='Medium'; taskDueDate.value=new Date().toISOString().slice(0,10); new bootstrap.Modal(taskModal).show(); };
taskForm.onsubmit = e=>{
  e.preventDefault();
  const title = taskTitle.value.trim();
  const priority = taskPriority.value;
  const subject = taskSubject.value;
  const due = new Date(taskDueDate.value); due.setHours(23,59,0,0);
  if(!title) return;
  if(editTaskId){ const t=tasks.find(x=>x.id===editTaskId); t.title=title; t.priority=priority; t.subject=subject; t.due=due; editTaskId=null; }
  else tasks.push({id:Date.now(), title, priority, subject, completed:false, started:false, due});
  saveTasks(); bootstrap.Modal.getInstance(taskModal).hide();
};

// Tabs
document.querySelectorAll('#sidebar nav button[data-tab]').forEach(btn=>{
  btn.onclick=()=>{
    document.querySelectorAll('#sidebar nav button').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active'); currentTab=btn.dataset.tab; renderTasks();
  };
});

// Dark mode toggle
document.getElementById('themeToggle').onclick=()=>{ document.body.classList.toggle('dark-mode'); };

// Filter date
filterDate.onchange = ()=>{ renderTasks(); };

// Live date/time
function updateDateTime(){ const now=new Date(); document.getElementById('currentDateTime').textContent=now.toLocaleString(); }
setInterval(updateDateTime,1000); updateDateTime();

// Initial render
renderTasks();
updateStats();
</script>

</body>
</html>
