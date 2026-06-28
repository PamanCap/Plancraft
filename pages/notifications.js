document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("notifModal");
    const openBtn = document.getElementById("openNotifBtn");
    const closeBtn = document.querySelector(".close-btn");
    const notifList = document.getElementById("notifList");

    openBtn.addEventListener("click", () => {
        fetch("../logic/get_notifications.php")
            .then(res => res.json())
            .then(data => {
                notifList.innerHTML = "";

                if (data.length === 0) {
                    notifList.innerHTML = "<li>No new notifications.</li>";
                } else {
                    data.forEach(notif => {
                        const li = document.createElement("li");
                        li.classList.add("notif-item");
                        li.innerHTML = `<a href="task_detail.php?id=${notif.id_target}" class="notif-link" data-id="${notif.id_notification}">
              ${notif.notif_message}
            </a>`;
                        notifList.appendChild(li);
                    });
                }

                modal.classList.add("show");
            });
    });

    closeBtn.addEventListener("click", () => modal.classList.remove("show"));

    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("notif-link")) {
            const notifId = e.target.getAttribute("data-id");
            fetch("../logic/mark_read.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id: notifId })
            });
        }
    });
});
