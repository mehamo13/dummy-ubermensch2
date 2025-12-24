<?php
// Shared footer include
?>
<footer class="site-footer">
        <div class="container d-flex justify-content-between align-items-center">
                <div>© <?php echo date('Y'); ?> Übermensch</div>
                <div>
                        <a href="/ubermench/index.php">Home</a> ·
                        <a href="/ubermench/show_programs.php">Programs</a> ·
                        <a href="/ubermench/show_providers.php">Providers</a>
                </div>
        </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-XYZ" crossorigin="anonymous"></script>
<!-- Small script: add Bootstrap form-control class to inputs for instant polish -->
<script>
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('form').forEach(function(form){
        form.querySelectorAll('input[type=text], input[type=email], input[type=number], input[type=date], select, textarea').forEach(function(el){
            if(!el.classList.contains('form-control')) el.classList.add('form-control');
        });
        // make submit buttons look nicer
        form.querySelectorAll('input[type=submit], button[type=submit]').forEach(function(b){ b.classList.add('btn','btn-primary'); });
    });
});
</script>
