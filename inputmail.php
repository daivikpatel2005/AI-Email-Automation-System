<!DOCTYPE html>
<html>

<head>
    <title>AI Email Generator</title>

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

    <script>

        function addReceiver() {

            let container = document.getElementById("receivers");

            let row = `
<div class="row mb-3 receiver-row align-items-center">

<div class="col-md-5">
<input type="text" name="name[]" class="form-control"
placeholder="Creator Name" required>
</div>

<div class="col-md-5">
<input type="email" name="email[]" class="form-control"
placeholder="Creator Email" required>
</div>

<div class="col-md-2 text-end">
<button type="button" class="btn btn-outline-danger"
onclick="removeReceiver(this)">
<i class="fa-solid fa-trash"></i>
</button>
</div>

</div>`;

            container.insertAdjacentHTML("beforeend", row);

        }

        function removeReceiver(button) {

            let container = document.getElementById("receivers");
            let rows = container.querySelectorAll(".receiver-row");

            if (rows.length <= 1) {

                alert("At least one receiver is required.");
                return;

            }

            button.closest(".receiver-row").remove();

        }

    </script>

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

            <form action="generate.php" method="POST">

                <div id="receivers">

                    <div class="row mb-3 receiver-row align-items-center">

                        <div class="col-md-5">
                            <input type="text" name="name[]" class="form-control" placeholder="Creator Name" required>
                        </div>

                        <div class="col-md-5">
                            <input type="email" name="email[]" class="form-control" placeholder="Creator Email"
                                required>
                        </div>

                        <div class="col-md-2 text-end">
                            <button type="button" class="btn btn-outline-danger" onclick="removeReceiver(this)">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>

                    </div>

                </div>

                <button type="button" onclick="addReceiver()" class="btn btn-outline-secondary add-btn mb-4">

                    <i class="fa-solid fa-plus"></i>
                    Add Receiver

                </button>

                <div class="mb-4">

                    <label class="form-label fw-semibold">
                        Email Prompt
                    </label>

                    <textarea name="prompt" class="form-control" rows="5"
                        placeholder="Example: Write a friendly collaboration email to the creator..."
                        required></textarea>

                </div>

                <button class="btn btn-primary generate-btn">

                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    Generate Emails

                </button>

            </form>

        </div>

    </div>

</body>

</html>