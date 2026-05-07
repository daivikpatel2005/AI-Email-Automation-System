<?php

include "mail_service.php";

$results = [];

/* ------------------------
LIMIT CONTROL (VERY IMPORTANT)
------------------------ */

$MAX_EMAILS_PER_RUN = 10; // 🔥 don't increase now

/* ------------------------
SUBJECT VARIATION
------------------------ */

$subjects = [
    "Quick thought",
    "Small idea",
    "Quick suggestion",
    "Feedback on your video",
    "Just a thought"
];

/* ------------------------
HUMAN CONTENT
------------------------ */

function humanizeContent($name, $content)
{
    $intros = [
        "Hey $name,",
        "Hi $name,",
        "Hello $name,"
    ];

    $outros = [
        "Let me know what you think.",
        "Happy to share more.",
        "Would love your thoughts."
    ];

    return $intros[array_rand($intros)] . "\n\n" .
        $content . "\n\n" .
        $outros[array_rand($outros)];
}

/* ------------------------
MAIN SEND LOGIC
------------------------ */

if (isset($_POST['email']) && is_array($_POST['email'])) {

    $names = $_POST['name'] ?? [];
    $emails = $_POST['email'] ?? [];
    $contents = $_POST['content'] ?? [];

    $count = 0;

    foreach ($emails as $i => $email) {

        if ($count >= $MAX_EMAILS_PER_RUN)
            break;

        $name = trim($names[$i] ?? "");
        $email = trim($email);
        $content = trim($contents[$i] ?? "");

        if (!$email || !$content)
            continue;

        // random subject
        $subject = $subjects[array_rand($subjects)];

        // humanized content
        $body = humanizeContent($name, $content);

        // send email
        $status = sendEmail($name, $email, $subject, $body);

        $results[] = [
            "name" => $name,
            "email" => $email,
            "status" => $status
        ];

        $count++;

        // 🔥 STRONG DELAY (anti-block)
        sleep(rand(25, 45));
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <?php include 'components/navbar.php' ?>

    <title>Email Sending Status</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6fb;
            font-family: system-ui;
        }

        .main-card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .status-success {
            color: #16a34a;
            font-weight: 600;
        }

        .status-fail {
            color: #dc2626;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="container mt-5" style="max-width:900px">

        <div class="main-card">

            <h3>Email Sending Status</h3>

            <table class="table table-bordered mt-4">

                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                </tr>

                <?php foreach ($results as $row) { ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($row['name']) ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($row['email']) ?>
                        </td>

                        <td>
                            <?php if ($row['status'] === "Sent") { ?>
                                <span class="status-success">✔ Sent</span>
                            <?php } else { ?>
                                <span class="status-fail">❌
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            <?php } ?>
                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </div>

</body>

</html>