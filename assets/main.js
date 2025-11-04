(() => {
  const sidebar = document.getElementById('sidebar');
  const sidebarToggle = document.getElementById('sidebarToggle');
  const buttons = sidebar.querySelectorAll('nav ul li button');
  const sections = ['today', 'upcoming', 'backlog'];
  const searchInput = document.getElementById('taskSearch');
  const addTaskBtn = document.getElementById('addTaskBtn');
  const taskModalEl = document.getElementById('taskModal');
  const modal = new bootstrap.Modal(taskModalEl);
  const taskForm = document.getElementById('taskForm');
  const modalModeText = document.getElementById('modalMode');
  const themeToggle = document.getElementById('themeToggle');
  const toastContainer = $('#toast-container');
  const progressBar = document.getElementById('progress-bar');

  let tasks = JSON.parse(localStorage.getItem('tasks') || '[]');
  let editingTaskId = null;
  let currentSection = 'today';

  function applyTheme(dark) {
    if(dark) document.body.classList.add('dark-mode');
    else document.body.classList.remove('dark-mode');
    localStorage.setItem('darkMode', dark);
    themeToggle.innerHTML = dark ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-stars-fill"></i>';
  }
  applyTheme(localStorage.getItem('darkMode') === 'true');

  sidebarToggle.addEventListener('click', ()=> sidebar.classList.toggle('active'));
  sidebarToggle.addEventListener('keydown', e => { if(e.key==='Enter'||e.key===' ') sidebarToggle.click(); });

  buttons.forEach(btn=>{
    btn.addEventListener('click', ()=>{
      buttons.forEach(b=>{ b.classList.remove('active'); document.getElementById(b.dataset.target).hidden=true; b.setAttribute('aria-current','false'); });
      btn.classList.add('active');
      document.getElementById(btn.dataset.target).hidden=false;
      btn.setAttribute('aria-current','page');
      currentSection = btn.dataset.target;
      renderAll(searchInput.value);
      if(sidebar.classList.contains('active')) sidebar.classList.remove('active');
    });
  });

  function toast(message){
    const id = `t${Date.now()}`;
    const $toast = $(`<div id="${id}" class="toast bg-primary text-white align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">${message}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>`);
    toastContainer.append($toast);
    new bootstrap.Toast($toast[0], {delay:3000}).show();
    setTimeout(()=> $toast.remove(),3500);
  }

  function saveTasks(){ localStorage.setItem('tasks',JSON.stringify(tasks)); }

  function splitTasks(){
    const todayISO = new Date().toISOString().split('T')[0];
    return {
      todayTasks: tasks.filter(t=>!t.done && t.due===todayISO),
      upcomingTasks: tasks.filter(t=>!t.done && t.due>todayISO),
      backlogTasks: tasks.filter(t=>!t.done && (!t.due || t.due<todayISO || t.due==='No due date')),
      completedTasks: tasks.filter(t=>t.done)
    };
  }

  function renderStats(){
    const {completedTasks} = splitTasks();
    const total = tasks.length;
    const done = completedTasks.length;
    const pending = total - done;
    $('#total-count').text(total);
    $('#completed-count').text(done);
    $('#pending-count').text(pending);
    progressBar.style.width = total ? `${(done/total)*100}%` : '0%';
  }

  function renderTasks(containerId, taskList, searchTerm){
    const container = document.getElementById(containerId);
    container.innerHTML = '';
    const filtered = taskList.filter(t=>(t.title+t.desc+t.subject).toLowerCase().includes(searchTerm.toLowerCase()));
    if(!filtered.length){ container.innerHTML='<p class="text-muted fst-italic">No tasks here.</p>'; return; }

    // group by subject
    const grouped = {};
    filtered.forEach(t=>{ if(!grouped[t.subject]) grouped[t.subject]=[]; grouped[t.subject].push(t); });

    Object.keys(grouped).forEach(subject=>{
      const subjectDiv = document.createElement('div'); subjectDiv.className='task-subject-group mb-3';
      const subjectTitle = document.createElement('h5'); subjectTitle.className='fw-bold text-primary'; subjectTitle.textContent=subject;
      subjectDiv.appendChild(subjectTitle);
      const ol = document.createElement('ol');

      grouped[subject].forEach(t=>{
        const li = document.createElement('li'); li.className='task-card mb-2'; li.setAttribute('data-id',t.id);

        const infoDiv = document.createElement('div');
        infoDiv.innerHTML=`<strong>${t.title}</strong>${t.desc?`<br><small>${t.desc}</small>`:''}`;
        li.appendChild(infoDiv);

        const actionsDiv = document.createElement('div'); actionsDiv.className='task-actions d-flex flex-column gap-1';

        const doneBtn = document.createElement('button'); doneBtn.className=`done-toggle ${t.done?'done':''}`; doneBtn.title=t.done?'Mark as undone':'Mark as done';
        doneBtn.innerHTML=`<i class="bi ${t.done?'bi-check-circle-fill':'bi-check-circle'}"></i>`;
        doneBtn.addEventListener('click',()=>toggleDone(t.id));
        actionsDiv.appendChild(doneBtn);

        const editBtn = document.createElement('button'); editBtn.title='Edit task'; editBtn.innerHTML='<i class="bi bi-pencil"></i>';
        editBtn.addEventListener('click',()=>openEditModal(t.id));
        actionsDiv.appendChild(editBtn);

        const deleteBtn = document.createElement('button'); deleteBtn.title='Delete task'; deleteBtn.innerHTML='<i class="bi bi-trash"></i>';
        deleteBtn.addEventListener('click',()=>deleteTask(t.id));
        actionsDiv.appendChild(deleteBtn);

        li.appendChild(actionsDiv);
        ol.appendChild(li);
      });

      subjectDiv.appendChild(ol);
      container.appendChild(subjectDiv);
    });
  }

  function renderAll(searchTerm=''){ 
    const {todayTasks, upcomingTasks, backlogTasks} = splitTasks();
    renderTasks('today-list', todayTasks, searchTerm);
    renderTasks('upcoming-list', upcomingTasks, searchTerm);
    renderTasks('backlog-list', backlogTasks, searchTerm);
    renderStats();
    notifyOverdue();
  }

  function toggleDone(id){ tasks = tasks.map(t=>t.id===id?{...t, done:!t.done}:t); saveTasks(); renderAll(searchInput.value); toast('Task status updated!'); }
  function deleteTask(id){ if(confirm('Delete this task?')){ tasks=tasks.filter(t=>t.id!==id); saveTasks(); renderAll(searchInput.value); toast('Task deleted!'); } }

  function openEditModal(id){
    const task = tasks.find(t=>t.id===id); if(!task) return;
    editingTaskId = id;
    modalModeText.textContent='Edit Task';
    taskForm.taskId.value = task.id;
    taskForm.taskTitle.value = task.title;
    taskForm.taskSubject.value = task.subject;
    taskForm.taskPriority.value = task.priority;
    taskForm.taskDue.value = task.due==='No due date'?'':task.due;
    taskForm.taskDesc.value = task.desc;
    modal.show();
    taskForm.taskTitle.focus();
  }

  function resetModal(){ editingTaskId=null; modalModeText.textContent='Add New Task'; taskForm.reset(); }

  taskForm.addEventListener('submit', e=>{
    e.preventDefault();
    if(!taskForm.checkValidity()){ taskForm.classList.add('was-validated'); return; }
    const newTask={
      id: editingTaskId || Date.now(),
      title: taskForm.taskTitle.value.trim(),
      subject: taskForm.taskSubject.value.trim() || 'General',
      priority: taskForm.taskPriority.value,
      due: taskForm.taskDue.value || 'No due date',
      desc: taskForm.taskDesc.value.trim(),
      done: editingTaskId?tasks.find(t=>t.id===editingTaskId).done:false
    };
    if(editingTaskId){ tasks = tasks.map(t=>t.id===editingTaskId?newTask:t); toast('Task updated!'); } 
    else{ tasks.push(newTask); toast('Task added!'); }
    saveTasks(); renderAll(searchInput.value); modal.hide(); resetModal();
  });

  addTaskBtn.addEventListener('click',()=>{ resetModal(); modal.show(); taskForm.taskTitle.focus(); });
  searchInput.addEventListener('input', e=>renderAll(e.target.value.trim()));

  function notifyOverdue(){
    const todayISO = new Date().toISOString().split('T')[0];
    const overdueCount = tasks.filter(t=>!t.done && t.due!=='No due date' && t.due<todayISO).length;
    if(overdueCount>0) themeToggle.classList.add('text-danger'); else themeToggle.classList.remove('text-danger');
  }

  themeToggle.addEventListener('click', ()=> applyTheme(!document.body.classList.contains('dark-mode')));

  function initSortable(){
    sections.forEach(sectionId=>{
      const el=document.getElementById(sectionId+'-list'); if(!el) return;
      new Sortable(el,{animation:150, ghostClass:"dragging",
        onEnd: evt=>{
          const idsInOrder = Array.from(evt.to.querySelectorAll('li')).map(li=>Number(li.getAttribute('data-id')));
          const {todayTasks, upcomingTasks, backlogTasks} = splitTasks();
          let subset=[];
          if(evt.to.id==='today-list') subset=todayTasks;
          else if(evt.to.id==='upcoming-list') subset=upcomingTasks;
          else if(evt.to.id==='backlog-list') subset=backlogTasks;
          const reordered = idsInOrder.map(id=>subset.find(t=>t.id===id));
          tasks = tasks.filter(t=>!subset.find(ts=>ts.id===t.id)).concat(reordered);
          saveTasks(); renderAll(searchInput.value);
        }
      });
    });
  }

  renderAll(); initSortable();
})();
