<?php
$jsVersion = @filemtime(__DIR__ . '/../js/script.js') ?: time();
?>
    </div>
    <script src="js/script.js?v=<?php echo $jsVersion; ?>"></script>
</body>
</html>

