document.getElementById("addTaskForm").addEventListener("submit", function (e) {
    e.preventDefault();

    // ✅ Send form data properly
    let formdata = new FormData(this);

    fetch("actions/add.php", {
        method: "POST",
        body: formdata
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let list = document.querySelector(".list-group");

            // ✅ Create a new <li> instead of grabbing an existing one
            let newitem = document.createElement("li");
            newitem.className = "list-group-item d-flex justify-content-between align-items-center";
            newitem.innerHTML = `
                <div>${data.task.title}</div>
                <div class="btn-group btn-group-sm" role="group">
                    <a href="actions/update.php?id=${data.task.id}" class="btn btn-outline-success">✅</a>
                    <a href="actions/delete.php?id=${data.task.id}" class="btn btn-outline-danger" onclick="return confirm('Delete this task?')">❌</a>
                </div>
            `;

            list.appendChild(newitem);
            this.reset();
        } else {
            alert(data.message || "Something went wrong!");
        }
    })
    .catch(err => console.error(err));
});
