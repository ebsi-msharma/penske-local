<!-- FOOTER -->
<footer>
© 2026 Penske. All Rights Reserved.
</footer>

<!-- Accordion JS -->
<script>
 document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.accordion-header').forEach(function(header) {
      header.addEventListener('click', function() {
        this.parentElement.classList.toggle('active');
      });
    });
  });
</script>
<?php wp_footer(); ?>

</body>
</html>