<?php

include('dbConfig.php');



if (isset($_POST['id']) && isset($_POST['cap'])) {

    $id = intval($_POST['id']);

    $cap = intval($_POST['cap']);



    $stmt = $con->prepare("UPDATE beluga_user_info SET cap = ? WHERE id = ?");

    $stmt->bind_param("ii", $cap, $id);



    if ($stmt->execute()) {

        echo "Success";

    } else {

        echo "Error";

    }



    $stmt->close();

}

$con->close();

?>

