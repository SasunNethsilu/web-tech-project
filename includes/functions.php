<?php
// includes/functions.php - small helpers shared by several pages

// MariaDB stores created_at in local time, so PHP must read it in the same timezone.
date_default_timezone_set('Asia/Colombo');


function time_ago(string $datetime): string {
    $diff = time() - strtotime($datetime);

    if ($diff < 60)      return 'just now';
    if ($diff < 3600)    return floor($diff / 60) . ' min ago';
    if ($diff < 86400)   return floor($diff / 3600) . ' hrs ago';
    if ($diff < 2592000) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', strtotime($datetime));
}

