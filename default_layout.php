<!DOCTYPE html>
<html>

<head>
    <title>AI Email</title>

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
            padding: 35px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 25px;
        }

        .add-btn {
            border-radius: 10px;
        }

        .generate-btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }

        .form-control {
            border-radius: 8px;
        }

        textarea {
            resize: none;
        }

        .receiver-row {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <?php include 'components/navbar.php' ?>


    <div class="container mt-5" style="max-width:850px">

        <div class="main-card">

            <h3 class="page-title">
                <i class="fa-solid fa-envelope"></i>
                Generate Personalized Emails
            </h3>

            Hello

        </div>

    </div>

</body>

</html>