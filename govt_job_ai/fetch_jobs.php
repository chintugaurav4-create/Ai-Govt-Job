<?php
include "db.php";

// WEBSITE URL
$url = "xxxxxxxxxxxxxxx";

// FETCH WEBSITE
$html = file_get_contents($url);

if(!$html){
    die("❌ Website not opening");
}

// LOAD HTML
libxml_use_internal_errors(true);

$dom = new DOMDocument();
$dom->loadHTML($html);

$xpath = new DOMXPath($dom);

// GET ALL LINKS
$links = $xpath->query("//a");

$count = 0;

foreach($links as $link){

    $title = trim($link->nodeValue);

    $href = $link->getAttribute("href");

    // FIX EMPTY LINKS
    if(empty($href)){
        continue;
    }

    // FIX RELATIVE LINKS
    if(strpos($href, "http") === false){
        $href = "xxxxxxxxxxxxx".$href;
    }

    // FILTER JOB TITLES
    if(
        strlen($title) > 10 &&
        (
            strpos(strtolower($title), "job") !== false ||
            strpos(strtolower($title), "recruitment") !== false ||
            strpos(strtolower($title), "vacancy") !== false
        )
    ){

        // ESCAPE DATA
        $safe_title = mysqli_real_escape_string($conn, $title);
        $safe_link = mysqli_real_escape_string($conn, $href);

        // CHECK DUPLICATE
        $check = mysqli_query($conn,
        "SELECT * FROM jobs
        WHERE job_name='$safe_title'");

        if(mysqli_num_rows($check) == 0){

            // INSERT JOB
            mysqli_query($conn,

            "INSERT INTO jobs(

            job_name,
            qualification,
            state,
            category,
            cutoff,
            fees,
            last_date,
            link,
            syllabus,
            age_limit,
            vacancy,
            source

            ) VALUES(

            '$safe_title',
            'Degree',
            'All India',
            'General',
            '50',
            'Check Official Website',
            'Latest Update',
            '$safe_link',
            'General Aptitude',
            '30',
            '100',
            'Scraped Website'

            )");

            $count++;
        }
    }
}

echo "<h2>✅ Latest Jobs Added: ".$count."</h2>";

echo "<br><a href='view_jobs.php'>➡ View Jobs</a>";
?>