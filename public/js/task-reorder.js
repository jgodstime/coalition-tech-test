// Drag and drop reordering for the task list.
(function () {
    const list = document.getElementById('task-list');

    if (!list) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let draggedItem = null;

    list.addEventListener('dragstart', (event) => {
        draggedItem = event.target.closest('.task');
        draggedItem.classList.add('dragging');
        event.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragover', (event) => {
        event.preventDefault();

        const target = event.target.closest('.task');

        if (!target || target === draggedItem) {
            return;
        }

        const { top, height } = target.getBoundingClientRect();
        const isBelowMiddle = event.clientY > top + height / 2;

        list.insertBefore(draggedItem, isBelowMiddle ? target.nextSibling : target);
    });

    list.addEventListener('dragend', () => {
        draggedItem.classList.remove('dragging');
        draggedItem = null;
        saveOrder();
    });

    function saveOrder() {
        const items = [...list.querySelectorAll('.task')];
        const priorities = items
            .map((item) => Number(item.querySelector('.priority').textContent.slice(1)))
            .sort((a, b) => a - b);

        fetch(list.dataset.reorderUrl, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ tasks: items.map((item) => Number(item.dataset.taskId)) }),
        })
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Could not save the new order.');
                }

                items.forEach((item, index) => {
                    item.querySelector('.priority').textContent = '#' + priorities[index];
                });
            })
            .catch((error) => {
                alert(error.message);
                window.location.reload();
            });
    }
})();
