<!DOCTYPE html>
<html>

<head>
    <title>CSV Email Import</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        .page-title {
            font-weight: 700;
            margin-bottom: 25px;
        }

        table {
            font-size: 14px;
        }
    </style>

</head>

<body>

    <?php include 'components/navbar.php' ?>

    <?php

    $csvHeader = [];
    $csvData = [];

    if (isset($_FILES['csv_file'])) {

        $file = $_FILES['csv_file']['tmp_name'];

        if (($handle = fopen($file, "r")) !== FALSE) {

            // ✅ READ HEADER
            $csvHeader = fgetcsv($handle);

            // ✅ FIX HEADER PROPERLY
            foreach ($csvHeader as $index => $h) {

                // Remove BOM only from first column
                if ($index === 0) {
                    $h = preg_replace('/^\xEF\xBB\xBF/', '', $h);
                }

                // Trim + remove hidden characters
                $h = trim($h);
                $h = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $h);

                // Normalize
                $h = strtolower($h);
                $h = str_replace(' ', '_', $h);

                $csvHeader[$index] = $h;
            }

            // ✅ READ ROWS SAFELY
            while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {

                // Trim all cells
                $row = array_map(function ($cell) {
                    return trim($cell);
                }, $row);

                // Fix column mismatch
                if (count($row) < count($csvHeader)) {
                    $row = array_pad($row, count($csvHeader), '');
                }

                if (count($row) > count($csvHeader)) {
                    $row = array_slice($row, 0, count($csvHeader));
                }

                $csvData[] = $row;
            }

            fclose($handle);
        }
    }

    // DEBUG (you can remove later)
    echo "<pre>";
    print_r($csvHeader);
    echo "</pre>";

    ?>

    <div class="container mt-5" style="max-width:1100px">

        <div class="main-card">

            <h3 class="page-title">
                <i class="fa-solid fa-file-csv"></i>
                CSV file input
            </h3>

            <form method="post" enctype="multipart/form-data">

                <label class="form-label fw-semibold">Upload CSV File</label>

                <input type="file" name="csv_file" class="form-control mb-3" required>

                <button class="btn btn-primary">
                    <i class="fa-solid fa-upload"></i>
                    Upload CSV
                </button>

            </form>

            <?php if (!empty($csvData)) { ?>

                <hr class="my-4">

                <h5 class="fw-semibold mb-3">
                    CSV Preview
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr>
                                <?php foreach ($csvHeader as $h) { ?>
                                    <th>
                                        <?php echo htmlspecialchars($h); ?>
                                    </th>
                                <?php } ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($csvData as $row) { ?>
                                <tr>
                                    <?php foreach ($csvHeader as $index => $h) { ?>
                                        <td>
                                            <?php echo htmlspecialchars($row[$index]); ?>
                                        </td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                        </tbody>

                    </table>

                </div>

                <hr class="my-4">

                <h5 class="fw-semibold mb-3">
                    Select Mail Template
                </h5>

                <form method="post" action="genratecsvmail.php">

                    <select name="mail_template" class="form-control mb-3" required>

                        <option value="">Choose Template</option>

                        <?php
                        $files = glob("mail/*.txt");

                        foreach ($files as $file) {
                            $name = basename($file);
                            echo "<option value='$name'>$name</option>";
                        }
                        ?>

                    </select>

                    <?php
                    foreach ($csvHeader as $h) {
                        echo '<input type="hidden" name="header[]" value="' . htmlspecialchars($h) . '">';
                    }

                    foreach ($csvData as $row) {
                        echo '<input type="hidden" name="data[]" value="' . htmlspecialchars(json_encode($row)) . '">';
                    }
                    ?>

                    <button class="btn btn-success">
                        <i class="fa-solid fa-envelope"></i>
                        Generate Mail Preview
                    </button>

                </form>

            <?php } ?>

        </div>

    </div>

</body>

</html>