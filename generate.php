<?php

require_once "config.php";
require_once "gemini_service.php";

/**
 * Clean and normalize AI output
 */
function clean_generated_text($text)
{
    if ($text === null)
        return "";

    // Convert non-strings to string
    if (!is_string($text)) {
        $text = print_r($text, true);
    }

    // Trim and remove HTML tags just in case
    $text = trim(strip_tags($text));

    // Remove common unwanted AI preambles / options
    $text = preg_replace('/Here are.*?:/is', '', $text);
    $text = preg_replace('/Option\s*\d+:?/i', '', $text);
    $text = str_replace('---', "\n", $text);

    // Remove bold/markdown artifacts like **...**
    $text = preg_replace('/\*\*(.*?)\*\*/s', '$1', $text);

    // Collapse repeated blank lines to max two
    $text = preg_replace("/(\r?\n){3,}/", "\n\n", $text);

    // Trim again
    $text = trim($text);

    return $text;
}

/**
 * Helper: safe check for required POST arrays
 */
if (empty($_POST['name']) || empty($_POST['email'])) {
    // Minimal graceful error page (keeps site look)
    echo "<!doctype html><html><head><meta charset='utf-8'><title>Error</title>
    <meta name='viewport' content='width=device-width,initial-scale=1'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'></head>
    <body class='p-5'><div class='container'><div class='alert alert-danger'>No recipients provided. Go back and add at least one name & email.</div>
    <a href='inputmail.php' class='btn btn-primary'>Back</a></div></body></html>";
    exit;
}

$names = $_POST['name'];
$emails = $_POST['email'];

// Basic sanity: ensure counts match (trim extras)
$countNames = count($names);
$countEmails = count($emails);
$minCount = min($countNames, $countEmails);

// trim arrays to minCount to avoid stray inputs
$names = array_slice($names, 0, $minCount);
$emails = array_slice($emails, 0, $minCount);

$emailsGenerated = array_fill(0, $minCount, "");

/* ---------------------------
   CASE 1: per-row prompt[] (youtube-fetch.php)
----------------------------*/
if (isset($_POST['prompt']) && is_array($_POST['prompt'])) {

    // For each recipient call the AI with that recipient's prompt
    foreach ($names as $i => $name) {

        $prompt = trim($_POST['prompt'][$i] ?? "");

        if ($prompt === "") {
            $prompt = "Write ONE short professional collaboration email to $name.\nRules:\n- Only return the email text\n- No options\n- No explanations\n- No headings\n- Do not include separators like ---\nTone: friendly and professional.";
        } else {
            // Ensure strict rules appended so user prompt can't make model give options
            $prompt .= "\n\nSTRICT RULES:\n- Return ONLY one email message\n- Do NOT provide options or explanations\n- Do NOT include separators like ---\n- Output only the email body (you may include a short subject line optionally)";
        }

        // Call the generator — function may return string or array depending on implementation
        $generated = generateEmails([$name], $prompt);

        // Normalize
        if (is_array($generated)) {
            // if array, take first element safely
            $generatedText = isset($generated[0]) ? $generated[0] : "";
        } else {
            $generatedText = (string) $generated;
        }

        $clean = clean_generated_text($generatedText);

        // If the API returned an error string, don't lose it — show the error to user
        // We'll consider strings starting with "Error" or "API Error" as errors
        if (preg_match('/^(Error|API Error|Curl Error)/i', $clean)) {
            $emailsGenerated[$i] = $clean; // show raw error
        } else {
            $emailsGenerated[$i] = $clean;
        }

        // Optional small delay to be gentle on API / quota (uncomment if needed)
        // usleep(200000); // 200ms
    }

}

/* ---------------------------
   CASE 2: single prompt from inputmail.php
   We'll call generateEmails in batch (names array) if possible
----------------------------*/ else {

    $prompt = trim($_POST['prompt'] ?? "");

    if ($prompt === "") {
        $prompt = "Write ONE short professional collaboration email for each recipient.\nRules:\n- Return only emails\n- Separate each email with exactly three dashes on their own line: ---\n- Do NOT include options or extra explanations\n- Keep each email short and friendly";
    } else {
        $prompt .= "\n\nSTRICT RULES:\n- Write ONE email per recipient\n- Separate each email with a line containing exactly three dashes: ---\n- Do NOT include options or extra explanations\n- Return only the emails (and optional short subject lines)";
    }

    // Call once for all names (better for quota if your gemini_service supports batch)
    $generatedText = generateEmails($names, $prompt);

    // normalize: generatedText can be array or string
    if (is_array($generatedText)) {
        // If the service returned an array of email strings, use as-is
        $flatten = $generatedText;
        // If array length < recipients, join into one block and split by --- to be safe
        if (count($flatten) < $minCount) {
            $generatedStr = implode("\n---\n", $flatten);
            $parts = preg_split('/\s*---\s*/', $generatedStr);
        } else {
            // use array items directly (trim each)
            $parts = $flatten;
        }
    } else {
        $generatedStr = (string) $generatedText;
        // split using --- separator
        $parts = preg_split('/\s*---\s*/', $generatedStr);
    }

    // Assign cleaned parts to recipients
    for ($i = 0; $i < $minCount; $i++) {
        $part = $parts[$i] ?? "";
        $clean = clean_generated_text($part);
        $emailsGenerated[$i] = $clean;
    }
}

// Now render the HTML preview using the same UI style as other pages
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email Preview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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

        .send-btn {
            padding: 12px 28px;
            font-weight: 600;
            border-radius: 10px;
            font-size: 16px;
        }

        .small-error {
            color: #b91c1c;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <?php include 'components/navbar.php' ?>

    <div class="container mt-5">
        <div class="main-card">
            <h3 class="mb-4"><i class="fa-solid fa-envelope-open-text text-success"></i> Email Preview</h3>

            <form action="sendmail.php" method="POST">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width:6%">#</th>
                                <th style="width:18%">Name</th>
                                <th style="width:20%">Email</th>
                                <th>Email Content</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            for ($i = 0; $i < $minCount; $i++):
                                $content = $emailsGenerated[$i] ?? "";
                                ?>
                                <tr>
                                    <td>
                                        <?php echo $i + 1; ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($names[$i]); ?>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($emails[$i]); ?>
                                    </td>
                                    <td>
                                        <textarea name="content[]" class="form-control"
                                            rows="6"><?php echo htmlspecialchars($content); ?></textarea>
                                        <input type="hidden" name="name[]"
                                            value="<?php echo htmlspecialchars($names[$i]); ?>">
                                        <input type="hidden" name="email[]"
                                            value="<?php echo htmlspecialchars($emails[$i]); ?>">
                                        <?php if ($content === ""): ?>
                                            <div class="mt-1 small text-muted">No email generated — check AI response or prompt.
                                            </div>
                                        <?php elseif (preg_match('/^(Error|API Error|Curl Error|AI generation failed)/i', $content)): ?>
                                            <div class="mt-2 small-error">Generation error:
                                                <?php echo htmlspecialchars($content); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-success send-btn"><i class="fa-solid fa-paper-plane"></i> Send
                        Emails</button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>