<?php

$names = $_POST['name'] ?? [];
$emails = $_POST['email'] ?? [];
$contents = $_POST['content'] ?? [];

$count = min(count($names), count($emails), count($contents));

?>

<!DOCTYPE html>
<html>

<head>

    <title>Final Email Preview</title>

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
    </style>

</head>

<body>
    <?php include 'components/navbar.php' ?>


    <div class="container mt-5">
        <div class="main-card">

            <h3>Final Email Preview</h3>

            <form action="sendmail.php" method="POST">

                <table class="table table-bordered">

                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Content</th>
                    </tr>

                    <?php for ($i = 0; $i < $count; $i++) { ?>

                        <tr>

                            <td>
                                <?php echo $i + 1; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($names[$i]); ?>
                                <input type="hidden" name="name[]" value="<?php echo htmlspecialchars($names[$i]); ?>">
                            </td>

                            <td>
                                <?php echo htmlspecialchars($emails[$i]); ?>
                                <input type="hidden" name="email[]" value="<?php echo htmlspecialchars($emails[$i]); ?>">
                            </td>

                            <td>
                                <textarea name="content[]" class="form-control"
                                    rows="6"><?php echo htmlspecialchars($contents[$i]); ?></textarea>
                            </td>

                        </tr>

                    <?php } ?>

                </table>

                <div class="text-center mt-4">
                    <button class="btn btn-success btn-lg">Send All Emails</button>
                </div>

            </form>

        </div>
    </div>

</body>

</html>