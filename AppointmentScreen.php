<?php
include_once 'classes.php';

// Instantiate Facade
 $uiFacade = new UIFacade();
 $message = "";
 $dentistsResult = $uiFacade->getDentistsList();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patientName = $_POST['name'];
    $dentistId = $_POST['dentist_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    if ($uiFacade->bookAppointment($patientName, $dentistId, $date, $time)) {
        $message = "<p style='color:green;'>Appointment Booked Successfully</p>";
    } else {
        $message = "<p style='color:red;'>Error Booking Appointment</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Appointment Screen</title>
</head>
<body>

<h2>Appointment Screen</h2>
<?= $message ?>

<form method="post">
    Patient Name:<br>
    <input type="text" name="name" required><br><br>

    Select Dentist:<br>
    <select name="dentist_id" required>
        <?php
        if ($dentistsResult->num_rows > 0) {
            while($row = $dentistsResult->fetch_assoc()) {
                echo "<option value='".$row["id"]."'>".$row["name"]."</option>";
            }
        } else {
            echo "<option value=''>No Dentists Available</option>";
        }
        ?>
    </select><br><br>

    Date:<br>
    <input type="date" name="date" required><br><br>

    Time:<br>
    <input type="time" name="time" required><br><br>

    <input type="submit" value="Book Appointment">
</form>

<p><a href="index.php">Back to Home</a></p>

</body>
</html>