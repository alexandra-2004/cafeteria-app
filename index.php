<?php
require 'includes/auth.php';
requireLogin();
header('Location: ' . (role() === 'gerant' ? 'dashboard.php' : (role() === 'caissier' ? 'vente_nouvelle.php' : 'menu.php')));
exit;
