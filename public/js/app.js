'use strict';

document.addEventListener('DOMContentLoaded', function () {
    var taskForm = document.querySelector('[data-task-form]');
    var titleInput = document.querySelector('[data-title-input]');
    var submitButton = document.querySelector('[data-submit-button]');

    function updateSubmitState() {
        if (titleInput && submitButton) {
            submitButton.disabled = titleInput.value.trim() === '';
        }
    }

    if (taskForm && titleInput && submitButton) {
        titleInput.addEventListener('input', updateSubmitState);
        updateSubmitState();
    }

    document.querySelectorAll('[data-delete-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Voulez-vous vraiment supprimer cette tâche ?')) {
                event.preventDefault();
            }
        });
    });

    var filterButtons = document.querySelectorAll('[data-filter]');
    var taskItems = document.querySelectorAll('[data-task-item]');
    var filterEmpty = document.querySelector('[data-filter-empty]');

    filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var filter = button.getAttribute('data-filter');
            var visibleCount = 0;

            filterButtons.forEach(function (filterButton) {
                var active = filterButton === button;
                filterButton.classList.toggle('is-active', active);
                filterButton.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            taskItems.forEach(function (item) {
                var done = item.getAttribute('data-done') === '1';
                var visible = filter === 'all' || (filter === 'done' && done) || (filter === 'active' && !done);
                item.hidden = !visible;
                if (visible) {
                    visibleCount += 1;
                }
            });

            if (filterEmpty) {
                filterEmpty.hidden = visibleCount > 0;
            }
        });
    });
});
