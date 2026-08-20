<?php
/**
 * Redirect old facilities.php to new gallery.php (Facilities section replaced by Gallery)
 */
header("HTTP/1.1 301 Moved Permanently");
header("Location: gallery.php");
exit;
?>
