// script.js
// يتعامل مع ضغط زر "Toggle" ويحدّث الحالة في قاعدة البيانات
// ثم يغيّر شكل الصف في الجدول مباشرة بدون تحديث الصفحة (AJAX)

document.addEventListener("DOMContentLoaded", function () {
    const table = document.getElementById("dataTable");

    table.addEventListener("click", function (e) {
        if (!e.target.classList.contains("btn-toggle")) return;

        const button = e.target;
        const row = button.closest("tr");
        const id = button.getAttribute("data-id");

        button.disabled = true;
        button.textContent = "...";

        const formData = new FormData();
        formData.append("id", id);

        fetch("toggle.php", {
            method: "POST",
            body: formData
        })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    const badge = row.querySelector(".status-badge");
                    if (data.new_status == 1) {
                        badge.textContent = "مفعل (1)";
                        badge.classList.remove("status-inactive");
                        badge.classList.add("status-active");
                    } else {
                        badge.textContent = "غير مفعل (0)";
                        badge.classList.remove("status-active");
                        badge.classList.add("status-inactive");
                    }
                } else {
                    alert("خطأ: " + data.message);
                }
            })
            .catch((err) => {
                alert("تعذر الاتصال بالخادم.");
                console.error(err);
            })
            .finally(() => {
                button.disabled = false;
                button.textContent = "Toggle";
            });
    });
});
