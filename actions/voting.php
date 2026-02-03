<?php

session_start();
include('connect.php');

$uid = $_SESSION['id'];
$gid = $_POST['candidateid'];
$votes = $_POST['candidatevotes'];
$totalvotes = $votes + 1;

// --- SECURITY GATE: Check if user already voted ---
$check_status = mysqli_query($conn, "SELECT status FROM `userdata` WHERE id='$uid'");
$user_data = mysqli_fetch_array($check_status);

if ($user_data['status'] == 1) {
    // If status is already 1, STOP everything and go back.
    echo '<script>
    alert("You have ALREADY voted! You cannot vote again.");
    window.location="../partials/dashboard.php";
    </script>';
    exit(); // Stop PHP here
}
// --------------------------------------------------

// Update Candidate Votes
$updatevotes = mysqli_query($conn, "UPDATE `userdata` SET votes ='$totalvotes' WHERE id='$gid'");

// Update User Status to "Voted" (1)
$updatestatus = mysqli_query($conn, "UPDATE `userdata` SET status=1 WHERE id='$uid'");

if ($updatevotes and $updatestatus) {
    
    // Refresh the candidate list so the new vote count shows up immediately
    $getcandidates = mysqli_query($conn, "SELECT username, photo, votes, id FROM `userdata` WHERE standard = 'candidate'");
    $candidates = mysqli_fetch_all($getcandidates, MYSQLI_ASSOC);
    
    $_SESSION['candidates'] = $candidates;
    $_SESSION['status'] = 1; // Update session so the dashboard knows we voted

    echo '<script>
    alert("Voting Successful!");
    window.location="../partials/dashboard.php";
    </script>';

} else {
    echo '<script>
    alert("Technical error!! Vote after sometime");
    window.location="../partials/dashboard.php";
    </script>';
}

?>