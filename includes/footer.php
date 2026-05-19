<!-- FOOTER START -->
<footer class="text-center mt-5 p-3 bg-light">
    <p>BookShop Project © 2026</p>
</footer>

<!-- THEME SCRIPT -->
<script>
function toggleTheme(){
    document.body.classList.toggle("bg-dark");
    document.body.classList.toggle("text-white");

    localStorage.setItem("theme",
        document.body.classList.contains("bg-dark") ? "dark" : "light"
    );
}

window.onload = function(){
    if(localStorage.getItem("theme") === "dark"){
        document.body.classList.add("bg-dark");
        document.body.classList.add("text-white");
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>