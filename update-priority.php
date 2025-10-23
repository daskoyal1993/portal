<?php

include('dbConfig.php');



if (isset($_POST['id']) && isset($_POST['priority'])) {

    $id = intval($_POST['id']);

    $priority = intval($_POST['priority']);



    $stmt = $con->prepare("UPDATE beluga_user_info SET priority = ? WHERE id = ?");

    $stmt->bind_param("ii", $priority, $id);



    if ($stmt->execute()) {

        echo "Success";

    } else {

        echo "Error";

    }



    $stmt->close();

}

$con->close();

?>

