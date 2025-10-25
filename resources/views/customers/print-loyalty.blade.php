<!DOCTYPE html>
<html>
<head>
    <title>Loyalty Card - {{ $customer->name }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            padding: 0;
            margin: 0;
            background: #f9fafb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            width: 100vw;
            box-sizing: border-box;
        }
        .card {
            border: 2px solid #4a90e2;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            width: 190mm;
            height: 277mm;
            background: linear-gradient(135deg, #ffffff 0%, #e6f0fa 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 12px;
            background: #4a90e2;
        }
        .card::after {
            content: '\f4e2';
            font-family: 'bootstrap-icons';
            position: absolute;
            bottom: 20px;
            right: 20px;
            font-size: 4rem;
            color: #d1e7ff;
            opacity: 0.3;
        }
        .logo {
            width: 80px;
            height: 80px;
            margin: 20px auto;
            border-radius: 50%;
            object-fit: contain;
        }
        .card h3 {
            color: #1e40af;
            font-weight: 600;
            font-size: 2rem;
            margin: 15px 0;
        }
        .card p {
            margin: 10px 0;
            font-size: 1.2rem;
        }
        .card .loyalty-points {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e40af;
            margin: 15px 0;
            background: #e6f0fa;
            padding: 12px;
            border-radius: 10px;
            width: fit-content;
        }
        .card .info {
            font-size: 1rem;
            color: #6b7280;
            margin: 10px 0;
        }
        .success-message {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            background: #059669;
            color: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            font-size: 1rem;
            z-index: 1000;
        }
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
            body {
                background: #fff;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 297mm;
                width: 210mm;
                margin: 0;
                padding: 0;
            }
            .card {
                box-shadow: none;
                border: 2px solid #4a90e2;
                width: 190mm;
                height: 277mm;
                margin: 0 auto;
                page-break-inside: avoid;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
            }
            .success-message {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <img src="{{ asset('images/logo.png') }}" class="logo" alt="Company Logo">
        <h3>{{ $customer->name }}'s Loyalty Card</h3>
        <p><strong>Phone:</strong> {{ $customer->phone }}</p>
        <p class="loyalty-points"><strong>Loyalty Points:</strong> {{ $customer->loyalty_points }}</p>
        <p class="info">Earn 1 point per ₱100 spent. Redeem 10 points for a ₱50 discount.</p>
        <p class="info">Present this card at checkout to earn or redeem points.</p>
    </div>
    <div class="success-message" id="successMessage">
        Loyalty Card printed successfully!
    </div>
    <script>
        window.onload = function() {
            window.print();
        };
        window.onafterprint = function() {
            var successMessage = document.getElementById('successMessage');
            successMessage.style.display = 'block';
            setTimeout(function() {
                successMessage.style.display = 'none';
                window.location.href = "{{ route('customers.show', $customer) }}";
            }, 2000);
        };
    </script>
</body>
</html>