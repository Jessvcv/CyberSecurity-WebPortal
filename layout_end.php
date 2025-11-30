      </section>
    </main>
  </div> <!-- app-container -->

  <script>
    (function() {
      const btn = document.getElementById('themeToggle');
      const pref = localStorage.getItem('securecourse_theme') || 'light';
      if (pref === 'dark') document.body.classList.add('dark');

      btn?.addEventListener('click', () => {
        document.body.classList.toggle('dark');
        const mode = document.body.classList.contains('dark') ? 'dark' : 'light';
        localStorage.setItem('securecourse_theme', mode);
      });
    })();
  </script>

</body>
</html>
