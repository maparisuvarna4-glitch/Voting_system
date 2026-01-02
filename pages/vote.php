<?php
include '../includes/header.php';
include '../db/connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Check if user has already voted
$check_vote = "SELECT voted FROM users WHERE id='$user_id'";
$result_user = $conn->query($check_vote);
$row_user = $result_user->fetch_assoc();

if ($row_user['voted'] == 1) {
    $has_voted = true;
    $message = "<div class='alert alert-info text-center'>You have already cast your vote. Thank you! <br> <a href='result.php' class='btn btn-success mt-2'>View Results</a></div>";
} else {
    $has_voted = false;
}

// Handle Vote Submission
if (isset($_POST['submit_vote']) && !$has_voted) {
    if (isset($_POST['candidate_id'])) {
        $candidate_id = $_POST['candidate_id'];

        // Start Transaction
        $conn->begin_transaction();

        try {
            // Update Candidate Votes
            $update_candidate = "UPDATE candidates SET votes = votes + 1 WHERE id='$candidate_id'";
            $conn->query($update_candidate);

            // Update User Status
            $update_user = "UPDATE users SET voted = 1 WHERE id='$user_id'";
            $conn->query($update_user);

            // Commit Transaction
            $conn->commit();
            
            // Refresh to show success
            echo "<script>alert('Vote cast successfully!'); window.location.href='vote.php';</script>";
            exit();

        } catch (Exception $e) {
            $conn->rollback();
            $message = "<div class='alert alert-danger'>Error casting vote: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please select a candidate!</div>";
    }
}

?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Cast Your Vote</h2>
    
    <?php echo $message; ?>

    <?php if (!$has_voted): ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="" method="POST" class="p-4 border rounded shadow-sm bg-white">
                    <p class="lead mb-3">Please select one candidate from the list below:</p>
                    
                    <?php
                    $sql_candidates = "SELECT * FROM candidates";
                    $result_candidates = $conn->query($sql_candidates);

                    if ($result_candidates->num_rows > 0) {
                        while ($row = $result_candidates->fetch_assoc()) {
                            echo '<div class="form-check mb-3 p-3 border rounded candidate-option">';
                            echo '<input class="form-check-input" type="radio" name="candidate_id" id="candidate'.$row['id'].'" value="'.$row['id'].'">';
                            echo '<label class="form-check-label ms-2 fw-bold" for="candidate'.$row['id'].'">';
                            echo $row['name'];
                            echo '</label>';
                            echo '</div>';
                        }
                    } else {
                        echo "No candidates found.";
                    }
                    ?>
                    
                    <div class="d-grid mt-4">
                        <button type="submit" name="submit_vote" class="btn btn-primary btn-lg">Submit Vote</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
/* Add hover effect to candidate options */
.candidate-option:hover {
    background-color: #f1f3f5;
    cursor: pointer;
}
.form-check-input {
    transform: scale(1.3);
    margin-left: 0.5rem;
}
</style>

<?php include '../includes/footer.php'; ?>
