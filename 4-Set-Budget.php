<?php 
    include_once "../init.php";
    if ($getFromU->loggedIn() === false) {
        header('Location: ../index.php');
    }
    include_once 'skeleton.php'; 

    // Fetch the user ID from the session
    $user_id = $_SESSION['UserId']; 

    // Fetch the total budget for the logged-in user
    $total_budget = $getFromB->getTotalBudget($user_id); // Get the total budget from the getTotalBudget method

    if(isset($_POST['enterbudget'])) {
        echo '<script>
        Swal.fire({
            title: "Done!",
            text: "Records Updated Successfully",
            icon: "success",
            confirmButtonText: "Cool"
          })
        </script>';

        $budget = $_POST['budget'];

        // Check if the user already has a current budget
        $curr_budget = $getFromB->checkbudget($user_id);

        if($curr_budget == NULL) {
            $getFromB->setbudget($user_id, $budget); // Set new budget if none exists
        } else {
            $getFromB->updatebudget($user_id, $budget); // Update the existing budget
        }
    }
?>

<div class="wrapper">
    <div class="row">
        <div class="col-12 col-m-12 col-sm-12">
            <div class="card">
                <div class="counter bg-danger" style="height: 40vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <form action="" method="post" style="text-align: center;"> 
                        <p style="font-size: 1.4em; color:White; font-family:'Source Sans Pro'">
                            Enter your budget for this month:
                        </p><br>
                        <input type='text' name="budget" onkeypress='validate(event)' class="text-input" style="color:black;font-size: 1.2em;background: rgba(0,0,0,0);text-align: center; border: none; outline: none; border-bottom: 2px solid black;" required/><br><br><br>
                        <button type="submit" name="enterbudget" class="pressbutton">Submit</button>
                    </form>

                    <!-- Display Total Budget Inside the Set Budget Form -->
                    <div class="total-budget" style="margin-top: 20px; font-size: 1.4em; color:white;">
                        <p>Total Budget: <?php echo number_format($total_budget, 2); ?> <!-- Display the total budget -->
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="../static/js/4-Set-Budget.js"></script>
