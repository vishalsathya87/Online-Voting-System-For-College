<?php
session_start();
include('connect.php'); // Make sure this path points to your connect.php

// Query: Select candidates and order them by Votes (Descending = Highest first)
$sql = "SELECT * FROM userdata WHERE standard='candidate' ORDER BY votes DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Election Results</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { width: 50%; margin: 0 auto; background: white; padding: 20px; box-shadow: 0px 0px 10px gray; }
        .header { text-align: center; margin-bottom: 20px; }
        .candidate-card { border-bottom: 1px solid #ddd; padding: 15px; display: flex; align-items: center; justify-content: space-between; }
        .winner { background-color: #d4edda; border: 2px solid #28a745; } /* Green style for winner */
        img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; }
        .info { flex-grow: 1; margin-left: 20px; }
        .votes { font-size: 24px; font-weight: bold; }
        .back-btn { display: block; width: 100px; padding: 10px; margin: 20px auto; background: #333; color: white; text-align: center; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🏆 Election Results 🏆</h1>
        <p>Candidates are sorted by highest votes.</p>
    </div>

    <?php
    if(mysqli_num_rows($result) > 0){
        $rank = 1;
        while($row = mysqli_fetch_assoc($result)){
            // If Rank is 1, add the 'winner' class to highlight it
            $css_class = ($rank == 1) ? "candidate-card winner" : "candidate-card";
            $badge = ($rank == 1) ? "🥇 WINNER" : "Rank #$rank";
            
            // Adjust image path if needed (e.g. ../uploads/)
            $photo_path = "../uploads/" . $row['photo'];
            ?>

            <div class="<?php echo $css_class; ?>">
                <img src="<?php echo $photo_path; ?>" alt="Candidate Photo">
                
                <div class="info">
                    <h2><?php echo $row['username']; ?></h2>
                    <p><strong><?php echo $badge; ?></strong></p>
                    <p>Mobile: <?php echo $row['mobile']; ?></p>
                </div>

                <div class="votes">
                    <?php echo $row['votes']; ?> Votes
                </div>
            </div>

            <?php
            $rank++; // Increase rank for the next loop
        }
    } else {
        echo "<p>No candidates found.</p>";
    }
    ?>

    <a href="dashboard.php" class="back-btn">Back</a>
</div>

</body>
</html>