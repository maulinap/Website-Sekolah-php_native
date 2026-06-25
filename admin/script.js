document.addEventListener("DOMContentLoaded", function () {
    var dropdowns = document.querySelectorAll(".dropdown");

    dropdowns.forEach(function (dropdown) {
        dropdown.addEventListener("click", function () {
            var content = this.querySelector(".dropdown-content");
            content.classList.toggle("show");
        });
    });

    // Klik di luar dropdown untuk menutupnya
    document.addEventListener("click", function (event) {
        if (!event.target.matches(".dropbtn")) {
            document.querySelectorAll(".dropdown-content").forEach(function (dropdown) {
                dropdown.classList.remove("show");
            });
        }
    });
});
