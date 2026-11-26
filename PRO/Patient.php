
<?php
include("connection.php");
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Patient Registration</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <form action="#" method="POST">

        <div class="title">
            <h1>Patient Registration Form</h1>
        </div>

        <div class="form">

            <div class="input-group">
                <label>Patient NID:</label>
                <input type="text" name="nid" required>
            </div>

            <br>

            <div class="input-group">
                <label>Patient Name:</label>
                <input type="text" name="name" required>
            </div>

            <br>

            <div class="input-group">
                <label>Age:</label>
                <input type="text" name="age" required>
            </div>

            <br>

            <div class="input-group">
                <label>Gender:</label>

                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <br>

            <div class="input-group">
                <label>Reason for Admission:</label>

                <select name="reason" required>
                    <option value="">Select Reason</option>
                    <option value="Fever">Fever</option>
                    <option value="Accident">Accident</option>
                    <option value="Surgery">Surgery</option>
                    <option value="Heart Problem">Heart Problem</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <br>

            <div>
                <button type="reset" class="reset">Reset</button>
            </div>

            <br>

            <div class="button-group">

                <input type="submit" value="Register" class="btn" name="Register">

                <input type="submit" value="Update" class="btn" name="update" onclick="return confirm('Are you sure that you want to delete this patient?')">

                <input type="submit" value="Delete" class="btn" name="delete" onclick="return confirm('Are you sure you that  want to delete this patient?')">

            </div>

        </div>

    </form>

</div>

</body>
</html>

<?php
if(isset($_POST['Register']))
{
    $nid = $_POST['nid'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $reason = $_POST['reason'];

    $query = "INSERT INTO patient_data
    VALUES ('$nid','$name','$age','$gender','$reason')";

    $data = mysqli_query($con, $query);

    if($data)
    {
        echo "Patient Added Successfully";
    }
    else
    {
        echo "Insert Failed: " ;
    }
}



if(isset($_POST['update']))
{
    $nid = $_POST['nid'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $reason = $_POST['reason'];

    $query = "UPDATE patient_data SET
    Patient_name='$name',
    age='$age',
    gender='$gender',
    reason='$reason'
    WHERE Patient_nid='$nid'";

    $data = mysqli_query($con, $query);

    if($data)
    {
        if(mysqli_affected_rows($con) > 0)
        {
            echo "Patient Updated Successfully";
        }
        else
        {
            echo "No record found or no changes made";
        }
    }
    else
    {
        echo "Update Failed: " . mysqli_error($con);
    }
}


// DELETE OPERATION
if(isset($_POST['delete']))
{
    $nid = $_POST['nid'];

    $query = "DELETE FROM patient_data WHERE Patient_nid='$nid'";

    $data = mysqli_query($con, $query);

    if($data)
    {
        if(mysqli_affected_rows($con) > 0)
        {
            echo "Patient Deleted Successfully";
        }
        else
        {
            echo "Patient Not Found";
        }
    }
    else
    {
        echo "Delete Failed: " ;
    }
}

?>