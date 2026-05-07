<!DOCTYPE html>
<html>

<head>

    <title>YouTube Lead Finder</title>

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

        textarea {
            border-radius: 10px;
            resize: vertical;
        }

        .fetch-btn {
            padding: 12px 24px;
            font-size: 16px;
            border-radius: 10px;
            font-weight: 600;
        }

        .helper-text {
            font-size: 14px;
            color: #6b7280;
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <?php include 'components/navbar.php' ?>


    <div class="container mt-5" style="max-width:800px">

        <div class="main-card">

            <h3 class="mb-3">
                <i class="fa-brands fa-youtube text-danger"></i>
                YouTube Creator Lead Finder
            </h3>

            <p class="helper-text mb-4">
                Paste multiple YouTube channel links below (one per line).
                The system will extract creator details and contact emails automatically.
            </p>

            <form action="youtube-fetch.php" method="POST">

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        YouTube Channel Links
                    </label>

                    <textarea name="youtube_urls" class="form-control" rows="7" placeholder="https://www.youtube.com/@VenomsTech
https://www.youtube.com/@mkbhd
https://www.youtube.com/@Mrwhosetheboss" required></textarea>

                </div>

                <button class="btn btn-danger fetch-btn">

                    <i class="fa-solid fa-magnifying-glass"></i>
                    Fetch Creator Details

                </button>

            </form>

        </div>

    </div>

</body>

</html>