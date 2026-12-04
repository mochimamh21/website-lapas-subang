<?php
/**
 * Keluar dari CMS.
 */
require_once dirname(__DIR__) . '/config/config.php';

session_start_safe();
auth_logout();

session_start_safe();
flash('success', 'Anda telah keluar dari CMS.');
redirect('admin/login.php');
