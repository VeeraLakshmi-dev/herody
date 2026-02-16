<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome (for icons) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .thankyou-card {
            max-width: 500px;
            border-radius: 20px;
            padding: 70px;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .thankyou-icon {
            font-size: 60px;
            color: #28a745;
            margin-bottom: 20px;
            animation: pop 0.6s ease-in-out;
        }
        @keyframes pop {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="thankyou-card text-center">
        <i class="fa-solid fa-circle-check thankyou-icon"></i>
        <h2 class="fw-bold">Thank You!</h2>
        <p class="mt-3 text-muted">Your form has been <strong>successfully submitted</strong>.</p>
        <p class="text-secondary">We’ll get back to you within <strong>24 hours</strong>.</p>

        <a href="{{url('/studyIn')}}" class="btn btn-primary mt-3">
            <i class="fa-solid fa-house"></i> Back to Home
        </a>
    </div>

</body>
</html>
