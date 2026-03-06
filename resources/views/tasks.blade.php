<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Task List</h1>

    <form id="createTaskForm">
        <input type="text" id="title" placeholder="Task title" required>
        <textarea id="description" placeholder="Description"></textarea>
        <button type="submit">Add Task</button>
    </form>

    <ul id="taskList"></ul>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        function fetchTasks() {
            axios.get('/api/tasks')
                .then(res => {
                    const list = document.getElementById('taskList');
                    list.innerHTML = '';
                    res.data.data.forEach(task => {
                        const li = document.createElement('li');
                        li.innerHTML = `
                            ${task.title} - ${task.is_completed ? 'Completed' : 'Pending'}
                            <button onclick="deleteTask(${task.id})">Delete</button>
                        `;
                        list.appendChild(li);
                    });
                });
        }

        function deleteTask(id) {
            axios.delete(`/api/tasks/${id}`, { headers: { 'X-CSRF-TOKEN': csrfToken }})
                 .then(fetchTasks);
        }

        document.getElementById('createTaskForm').addEventListener('submit', function(e) {
            e.preventDefault();
            axios.post('/api/tasks', {
                title: document.getElementById('title').value,
                description: document.getElementById('description').value
            }, { headers: { 'X-CSRF-TOKEN': csrfToken }})
            .then(() => {
                document.getElementById('title').value = '';
                document.getElementById('description').value = '';
                fetchTasks();
            });
        });

        fetchTasks();
    </script>
</body>
</html>