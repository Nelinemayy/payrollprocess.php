<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Calculator</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Payroll 121</h4>
        </div>
        <div class="card-body">
            <form action="payroll.php" method="POST">
                 <div class="mb-3">
                    <label for="fullname" class="form-label">Employee Name</label>
                    <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Enter your full name" required>
                </div>
                 <div class="mb-3">
                    <label for="Days" class="form-label">Total Days Of Work</label>
                    <input type="number" name="days" id="" class="form-control" placeholder="" required>
                </div>
                <div class="mb-3">
                    <label for="Rate" class="form-label">Daily Rate </label>
                    <input type="number" name="rate" id="" class="form-control" placeholder="" >
                </div>
                <div class="mb-3">
                    <label for="Cash" class="form-label"> Cash Advance</label>
                    <input type="number" name="cash" id="" class="form-control" placeholder="">
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-success">Generate Payslip</button>
                </div>
             </form>
        </div>
    </div>
</div>
<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>