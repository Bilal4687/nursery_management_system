<?php
// Set the time zone to Asia/Kolkata
date_default_timezone_set('Asia/Kolkata');

// Function to calculate time elapsed
// function timeElapsed($datetime) {
//     $now = new DateTime();
//     $postDate = new DateTime($datetime);
//     $interval = $now->diff($postDate);

//     if ($interval->y > 0) {
//         return $interval->format('%y years ago');
//     } elseif ($interval->m > 0) {
//         return $interval->format('%m months ago');
//     } elseif ($interval->d > 0) {
//         return $interval->format('%d days ago');
//     } elseif ($interval->h > 0) {
//         return $interval->format('%h hours ago');
//     } elseif ($interval->i > 0) {
//         return $interval->format('%i minutes ago');
//     } else {
//         return 'Just now';
//     }
// }

function timeElapsed($datetime) {
    $now = new DateTime();
    $postDate = new DateTime($datetime);
    $interval = $now->diff($postDate);

    if ($interval->d > 0) {
        return ($interval->d + 1) . ' days ago';
    } elseif ($interval->h > 0) {
        return $interval->format('%h hours ago');
    } elseif ($interval->i > 0) {
        return $interval->format('%i minutes ago');
    } else {
        return 'Just now';
    }
}
function formatDate($date_str) {
    // Create a DateTime object from the input date string
    $date_obj = DateTime::createFromFormat('Y-m-d', $date_str);

    // Check if the date string is valid
    if (!$date_obj) {
        return "Invalid date format";
    }

    // Format the date to the desired format
    return $date_obj->format('d-M-Y');
}


function formatDateRange($date_range_str) {
    // Split the date range string into two dates
    $dates = explode(' - ', $date_range_str);

    if (count($dates) !== 2) {
        return "Invalid date range format";
    }

    // Try to create DateTime objects for both dates with 'Y-m-d' format
    $start_date_obj = DateTime::createFromFormat('Y-m-d', $dates[0]);
    $end_date_obj = DateTime::createFromFormat('Y-m-d', $dates[1]);

    // If the first format is invalid, try 'm/d/Y' format
    if (!$start_date_obj || !$end_date_obj) {
        $start_date_obj = DateTime::createFromFormat('m/d/Y', $dates[0]);
        $end_date_obj = DateTime::createFromFormat('m/d/Y', $dates[1]);

        // If still invalid, return an error message
        if (!$start_date_obj || !$end_date_obj) {
            return "Invalid date format";
        }
    }

    // Format both dates to the desired format
    $formatted_start_date = $start_date_obj->format('d-M-Y');
    $formatted_end_date = $end_date_obj->format('d-M-Y');

    // Return the formatted date range
    return $formatted_start_date . ' - ' . $formatted_end_date;
}
 ?>