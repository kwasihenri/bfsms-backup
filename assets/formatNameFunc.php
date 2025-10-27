<?php

function formatSchoolName($fullName) {
    $words = preg_split('/\s+/', trim($fullName));
    $count = count($words);

    if ($count === 1) {
        $abbr = strtoupper($words[0]);
        $extension = "";
    } elseif ($count === 2) {
        $abbr = strtoupper(substr($words[0], 0, 3)) . ". "; // . strtoupper(substr($words[1], 0, 3)) . ".";
        $extension = strtoupper($words[1]);
    } else {
        $initials = "";
        for ($i = 0; $i < $count - 1; $i++) {
            $initials .= strtoupper($words[$i][0]);
        }
        $abbr = $initials;
        $extension = strtoupper($words[$count - 1]);
    }
    return [
        "formatted" => trim($abbr . " " . $extension),
        "schoolName" => $abbr,
        "schoolExtension" => $extension
    ];
}

?>