<?php
// includes/functions.php - small helpers shared by several pages

// MariaDB stores created_at in local time, so PHP must read it in the same timezone.
date_default_timezone_set('Asia/Colombo');

// "2 hrs ago" style text from a DB datetime string
function time_ago(string $datetime): string {
    $diff = time() - strtotime($datetime);

    if ($diff < 60)      return 'just now';
    if ($diff < 3600)    return floor($diff / 60) . ' min ago';
    if ($diff < 86400)   return floor($diff / 3600) . ' hrs ago';
    if ($diff < 2592000) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', strtotime($datetime));
}

// Link to another page of results, keeping the current search/filter/sort
function page_url(int $page): string {
    $params = $_GET;
    $params['page'] = $page;
    return '/?' . http_build_query($params);
}