<?php
require_once 'includes/functions.php';
setFlash('success', 'Anda telah berhasil logout.');
destroySession();
header("Location: index.php");
exit;
?>
