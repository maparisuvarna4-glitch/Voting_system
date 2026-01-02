<?php
include '../includes/header.php';
include '../db/connection.php';

// Fetch Results
$sql = "SELECT * FROM candidates ORDER BY votes DESC";
$result = $conn->query($sql);

// Calculate total votes for percentage
$total_votes_sql = "SELECT SUM(votes) as total FROM candidates";
$total_result = $conn->query($total_votes_sql);
$total_row = $total_result->fetch_assoc();
$total_votes = $total_row['total'];

if ($total_votes == 0) {
    $total_votes = 1; // Avoid division by zero
}
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Live Election Results</h2>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $percentage = round(($row['votes'] / $total_votes) * 100, 1);
                    ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title d-flex justify-content-between">
                                <span><?php echo $row['name']; ?></span>
                                <span class="badge bg-primary rounded-pill"><?php echo $row['votes']; ?> Votes</span>
                            </h5>
                            <div class="progress mt-2" style="height: 25px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                     role="progressbar" 
                                     style="width: <?php echo $percentage; ?>%;" 
                                     aria-valuenow="<?php echo $percentage; ?>" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                     <?php echo $percentage; ?>%
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='alert alert-warning text-center'>No candidates found or no votes cast yet.</div>";
            }
            ?>
            
            <div class="text-center mt-4">
                <a href="../index.php" class="btn btn-secondary">Back to Home</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
