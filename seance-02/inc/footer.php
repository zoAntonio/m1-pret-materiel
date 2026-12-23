  <footer class="border-top mt-5 py-3">
    <p class="text-center text-body-secondary small mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    const racine = document.documentElement;
    const bouton = document.getElementById('theme-toggle');

    racine.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light');

    bouton.addEventListener('click', () => {
    const suivant = racine.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    racine.setAttribute('data-bs-theme', suivant);
    localStorage.setItem('theme', suivant);
    });
    </script>

</body>
</html>
