</main>
<footer>
    <div class="footer-inner">
        <a class="footer-brand" href="index.php">Explore Kurdistan</a>
        <p>Discover culture, history, and nature across Kurdistan.</p>
        <p>&copy; <?= date("Y") ?> Explore Kurdistan</p>
    </div>
</footer>
<script>
const search = document.getElementById("search");
if (search) {
    search.addEventListener("input", function () {
        const query = this.value.trim().toLowerCase();
        document.querySelectorAll(".card").forEach(card => {
            card.hidden = !card.innerText.toLowerCase().includes(query);
        });
    });
}
</script>
</body>
</html>