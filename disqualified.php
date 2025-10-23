<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submission Received</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7fa;
            margin: 0;
            padding-top: 90px; /* Space for fixed header */
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .global-header {
            background-color: #000 !important;
            padding-top: 15px !important;
            padding-bottom: 15px !important;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
        }

        .top-container-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .flex {
            display: flex;
            align-items: center;
        }

        .message-container {
            background-color: #ffffff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            text-align: center;
            margin-top: 30px;
        }

        .message-container h1 {
            color: #2c3e50;
            font-size: 26px;
            margin-bottom: 20px;
        }

        .message-container p {
            font-size: 18px;
            color: #555;
            line-height: 1.6;
        }
    </style>
</head>
<body>

    <!-- Header with Logo -->
    <div class="global-header text-white">
        <div class="top-container-wrapper">
            <div class="col-md-12 flex">
                <img style="width:200px;height:auto;" class="relative top-0 m-0 w-9 bg-no-repeat bg-center mr-2 headerLogo" src="images/logo-q-page-top.png" alt="Logo" />
            </div>
        </div>
    </div>

    <!-- Main Message -->
    <div class="message-container">
        <h1>Thank You for Submitting</h1>
        <p>
            Your records are being reviewed by our medical team. They will reach out to you
            via the portal or text with any questions and/or concerns.
        </p>
    </div>

</body>
</html>
