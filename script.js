// Small client-side enhancements and form validation.
document.addEventListener("DOMContentLoaded", () => {
    const taskForm = document.querySelector("#taskForm");
    if (taskForm) {
        taskForm.addEventListener("submit", (event) => {
            const title = taskForm.querySelector('input[name="title"]');
            if (!title.value.trim()) {
                event.preventDefault();
                alert("Please enter a task title.");
                title.focus();
            }
        });
    }
});
