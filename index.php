<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GBU Result Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

    <div class="top-header d-flex align-items-center justify-content-between p-3">
        <div class="d-flex align-items-center">
            <img src="images/gbu_logo.png" alt="GBU Logo" style="height: 80px;">
            <div class="uni-title ms-3">
                <h2 style="color: #800000; font-weight: bold; margin: 0;">Gautam Buddha University</h2>
            </div>
        </div>

        <div class="navbar-custom">
            <a href="index.php" class="btn btn-link text-decoration-none">Home</a>
            <a href="#" class="btn btn-link text-decoration-none">Notices</a>
            <a href="#" class="btn btn-link text-decoration-none">Results</a>
            <a href="admin/login.php" class="btn btn-link text-decoration-none">Admin Login</a>
        </div>
    </div>

    <div class="container mt-5">
        <div class="card p-4 shadow-sm">
            <h3>Check Your Result</h3>
            <hr>
            <form action="result.php" method="post">
                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <select class="form-control" name="department">
                        <option>SOICT</option>
                        <option>SOM</option>
                        <option>SOE</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Semester</label>
                    <select class="form-control" name="semester">
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                        <option>5</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Roll Number</label>
                    <input class="form-control" type="text" name="roll" placeholder="Enter your roll number" required>
                </div>

                <button class="btn btn-danger w-100 mt-2">View Result</button>
            </form>
        </div>
    </div>

    <footer style="background:#002147; color:white; padding:20px; text-align:center; margin-top:60px;">
        &copy; 2026 Gautam Buddha University Result Portal
    </footer>

</body>
</html>