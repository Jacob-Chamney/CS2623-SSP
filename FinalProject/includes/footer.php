<?php

//declare(strict_types=1);

$footer_year = (new DateTime("now", new DateTimeZone("America/Chicago")))->format("Y");
?>
        <footer>
            <p>&copy; <?php e($footer_year); ?> CS2623 Final Project</p>
        </footer>
    </body>
</html>
