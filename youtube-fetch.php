<?php
require_once "config.php";

$urls = explode("\n", trim($_POST['youtube_urls']));
$channelIds = [];

foreach ($urls as $url) {

    $url = trim($url);
    if (!$url)
        continue;

    if (preg_match("/youtube\.com\/@([a-zA-Z0-9_-]+)/", $url, $matches)) {

        $handle = $matches[1];

        // Fetch handle page
        $html = @file_get_contents("https://www.youtube.com/@" . $handle);

        if (!$html)
            continue;

        // Extract real channelId from canonical link
        if (preg_match('/rel="canonical" href="https:\/\/www.youtube.com\/channel\/(UC[a-zA-Z0-9_-]+)"/', $html, $match)) {

            $channelIds[] = $match[1];

        }
    }
}

$channels = [];

if (!empty($channelIds)) {

    $idString = implode(",", $channelIds);

    $api = "https://www.googleapis.com/youtube/v3/channels?part=snippet,statistics&id=$idString&key=" . YOUTUBE_API_KEY;

    $resp = file_get_contents($api);
    $data = json_decode($resp, true);

    if (!empty($data['items'])) {

        foreach ($data['items'] as $channel) {

            $title = $channel['snippet']['title'];
            $desc = $channel['snippet']['description'];

            $subs = number_format($channel['statistics']['subscriberCount']);
            $videos = number_format($channel['statistics']['videoCount']);

            // Extract email from description
            preg_match_all("/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-z]{2,}/", $desc, $emails);
            $email = $emails[0][0] ?? "";

            // Try to detect owner name
            preg_match("/[A-Z][a-z]+ [A-Z][a-z]+/", $desc, $nameMatch);
            $owner = $nameMatch[0] ?? $title;

            $channels[] = [
                "name" => $owner,
                "channel" => $title,
                "subs" => $subs,
                "videos" => $videos,
                "email" => $email
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>YouTube Creator Leads</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: #f4f6fb;
            font-family: system-ui;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .main-card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .table td {
            vertical-align: middle;
        }

        textarea {
            border-radius: 8px;
            resize: vertical;
        }

        .generate-btn {
            padding: 12px 24px;
            font-weight: 600;
            border-radius: 10px;
            font-size: 16px;
        }
    </style>

</head>

<body>

    <?php include 'components/navbar.php' ?>


    <div class="container mt-5">

        <div class="main-card">

            <h3 class="mb-4">
                <i class="fa-brands fa-youtube text-danger"></i>
                YouTube Creator Leads
            </h3>

            <form action="generate.php" method="POST">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th>Creator</th>
                                <th>Channel</th>
                                <th>Subscribers</th>
                                <th>Videos</th>
                                <th>Email</th>
                                <th>Email Prompt</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            foreach ($channels as $i => $c) {

                                echo "<tr>";

                                echo "<td>" . ($i + 1) . "</td>";

                                echo "<td>
<input type='text' class='form-control'
value='" . htmlspecialchars($c['name']) . "'>

<input type='hidden' name='name[]'
value='" . htmlspecialchars($c['name']) . "'>
</td>";

                                echo "<td>
<input type='text' class='form-control'
value='" . htmlspecialchars($c['channel']) . "'>
</td>";

                                echo "<td>{$c['subs']}</td>";

                                echo "<td>{$c['videos']}</td>";

                                echo "<td>
<input type='email'
name='email[]'
class='form-control'
value='" . htmlspecialchars($c['email']) . "'>
</td>";

                                echo "<td>
<textarea
name='prompt[]'
class='form-control'
rows='3'>Write a friendly collaboration email to {$c['name']}, owner of the YouTube channel {$c['channel']} with {$c['subs']} subscribers. Mention their content and propose a collaboration.</textarea>
</td>";

                                echo "</tr>";

                            }

                            ?>

                        </tbody>

                    </table>

                </div>

                <div class="text-center mt-4">

                    <button class="btn btn-success generate-btn">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                        Generate Emails
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>

</html>