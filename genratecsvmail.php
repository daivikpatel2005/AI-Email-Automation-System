<?php

$headers = $_POST['header'] ?? [];
$rawData = $_POST['data'] ?? [];

$data = [];

foreach ($rawData as $row) {
    $data[] = json_decode($row, true);
}

$templateFile = "mail/" . $_POST['mail_template'];
$template = file_exists($templateFile) ? file_get_contents($templateFile) : "";

function generateMail($template, $headers, $row)
{
    $mail = $template;

    foreach ($headers as $index => $col) {
        $key = strtolower($col);
        $value = trim($row[$index] ?? "");

        $mail = str_replace("[$key]", $value ?: "[$key]", $mail);
    }

    return $mail;
}

?>

<!DOCTYPE html>
<html>

<head>
    <?php include 'components/navbar.php' ?>


    <title>Generated Mail Preview</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6fb;
            font-family: system-ui;
        }

        .main-card {
            background: white;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .mail-preview {
            white-space: pre-line;
            border: 1px solid #eee;
            padding: 15px;
            border-radius: 8px;
            background: #fafafa;
        }
    </style>

    <script>

        let template = <?php echo json_encode($template); ?>;

        function updatePreview(rowId) {

            let row = document.querySelector("#row-" + rowId);

            let inputs = row.querySelectorAll("input[data-key]");
            let preview = row.querySelector(".mail-preview");
            let contentHolder = row.querySelector(".content-holder");

            let mail = template;

            inputs.forEach(input => {
                let key = input.dataset.key.toLowerCase();
                let value = input.value.trim();

                mail = mail.replaceAll("[" + key + "]", value || "[" + key + "]");
            });

            preview.innerHTML = mail;
            contentHolder.value = mail;

            // STRICT detection
            let nameInput = null;
            let emailInput = null;

            inputs.forEach(input => {
                let key = input.dataset.key.toLowerCase();

                if (key === "name" || key === "full name") {
                    nameInput = input;
                }

                if (
                    key === "email" ||
                    key === "email address" ||
                    key === "email_address" ||
                    key === "mail"
                ) {
                    emailInput = input;
                }
            });

            if (nameInput) {
                row.querySelector(".name-holder").value = nameInput.value;
            }

            if (emailInput) {
                row.querySelector(".email-holder").value = emailInput.value;
            }
        }

        function updateAllPreviews() {
            document.querySelectorAll("tr[id^='row-']").forEach(row => {
                let id = row.id.split("-")[1];
                updatePreview(id);
            });
        }

        window.onload = updateAllPreviews;

    </script>

</head>

<body>

    <div class="container mt-5">
        <div class="main-card">

            <h3>Generated Mail Preview</h3>

            <form action="final_preview.php" method="POST" onsubmit="updateAllPreviews(); return true;">

                <table class="table table-bordered">

                    <tr>
                        <th>#</th>
                        <th style="width:40%">CSV Data</th>
                        <th>Email Preview</th>
                    </tr>

                    <?php

                    $i = 1;

                    foreach ($data as $row) {

                        $mail = generateMail($template, $headers, $row);

                        $name = "";
                        $email = "";

                        foreach ($headers as $index => $col) {

                            $lower = strtolower($col);
                            $value = trim($row[$index] ?? "");

                            if ($value == "")
                                continue;

                            // STRICT NAME
                            if ($lower === "name" || $lower === "full name") {
                                $name = htmlspecialchars($value);
                            }

                            // STRICT EMAIL (NO OVERWRITE)
                            if (
                                $lower === "email" ||
                                $lower === "email address" ||
                                $lower === "email_address" ||
                                $lower === "mail"
                            ) {
                                $email = htmlspecialchars($value);
                                break; // 🔥 VERY IMPORTANT
                            }
                        }

                        ?>

                        <tr id="row-<?php echo $i ?>">

                            <td>
                                <?php echo $i ?>
                            </td>

                            <td>
                                <?php
                                foreach ($row as $index => $cell) {

                                    if (!isset($headers[$index]))
                                        continue;

                                    $col = $headers[$index];
                                    $value = htmlspecialchars($cell);

                                    echo "
    <div class='mb-2'>
        <label class='small fw-semibold'>$col</label>
        <input type='text'
            class='form-control form-control-sm'
            data-key='$col'
            value='$value'
            oninput='updatePreview($i)'>
    </div>";
                                }
                                ?>
                            </td>

                            <td>
                                <div class="mail-preview">
                                    <?php echo $mail ?>
                                </div>
                            </td>

                            <td style="display:none;">
                                <input type="hidden" name="name[]" class="name-holder" value="<?php echo $name ?>">
                                <input type="hidden" name="email[]" class="email-holder" value="<?php echo $email ?>">
                                <textarea name="content[]"
                                    class="content-holder"><?php echo htmlspecialchars($mail) ?></textarea>
                            </td>

                        </tr>

                        <?php $i++;
                    } ?>

                </table>

                <div class="text-center mt-4">
                    <button class="btn btn-success btn-lg">Check All Emails</button>
                </div>

            </form>

        </div>
    </div>

</body>

</html>