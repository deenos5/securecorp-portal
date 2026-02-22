
<?php
session_start();
require 'header.php';

// intentionally vulnerable for LFI demo (we will fix later)
$page = $_GET['page'] ?? 'pages/home.php';
include($page);

require 'footer.php';

