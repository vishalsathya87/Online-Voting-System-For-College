<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - Login</title> 

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" 
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
</head>
<body class="bg-dark">
    
    <div class="text-center pt-3">
        <img src="./img/logo.png" alt="College Logo" style="width: 80px; height: 80px; border-radius: 50%;">
    </div>

    <h1 class= "text-info text-center p-3">Online Voting System</h1>
    
    <div class="bg-info py-4">
        <h2 class="text-center">Login Panel</h2>
        <div class="container text-center"> 
            <form action="./actions/login.php" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control w-50 m-auto" name="username" placeholder="Enter your username"
                    required="required">
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control w-50 m-auto" name="mobile" placeholder="Enter your mobile number"
                    required="required" maxlength="10" minlength="10">
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control w-50 m-auto" name="password" placeholder="Enter your password"
                    required="required">
                </div>
                <div class="mb-3">
                    <select name="std" class="form-select w-50 m-auto">
                        <option value="Candidate">Candidate</option>
                        <option value="Voter">Voter</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-dark my-4">Login</button>
                <p>Don't have an account? <a href="./Partials/registration.php" class="text-white"> Register here</a></p>
                
                <p class="mt-4 text-white small">Developed by <strong>[VISHAL]</strong> | 2026</p>
                 <button type="submit" class="btn btn-dark my-4">Login</button>
                 <a href="./Partials/results.php" class="btn btn-warning my-4">View Results</a>
            </form>
        </div>
    </div>
</body>
</html>