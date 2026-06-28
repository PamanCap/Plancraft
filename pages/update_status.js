  document.addEventListener("DOMContentLoaded", function () {
      const checkboxes = document.querySelectorAll(".task-checkbox");
    
      checkboxes.forEach((checkbox) => {
        checkbox.addEventListener("change", function () {
          const taskId = this.getAttribute("data-id");
          const status = this.checked ? "selesai" : "belum selesai";
          fetch("../logic/update_status.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
            },
            body: JSON.stringify({ id: taskId, status: status }),
          })
            .then((response) => response.json())
            .then((data) => {
              if (data.success) {
                if (status === "selesai") {
                  this.closest(".task").remove();
                }
              } else {
                alert("Gagal memperbarui status tugas.");
              }
            })
            .catch((error) => {
              console.error("Error:", error);
            });
        });
      });
    });