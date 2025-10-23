<?php

// Function to fetch data from the database and return the HTML list items
function fetchMedicationList() {
    // Database connection details
    $servername = "###";
    $username = "####";
    $password = "###";
    $dbname = "####";  // Replace with your actual database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // SQL query to get the dosages and names
    $sql = "SELECT id, favorite_name, is_starter_dose, variant,strength FROM beluga_medication_data ORDER BY favorite_name";
    $result = $conn->query($sql);

    // Check if results exist
    if ($result->num_rows > 0) {
        // Start the unordered list
        $html_output = '<ul class="answerParentSelector1 multiple-options-list"><radiogroup>';

        // Loop through the results and generate the list items
        while ($row = $result->fetch_assoc()) {
            $name = $row['favorite_name'];
            $is_starter_dose = $row['is_starter_dose'];
            $variant = $row['variant'];
            $strength = $row['strength'];
            $id = $row['id'];
            $value = $name; // The value of the radio button

            // Add the list item to the output
            $html_output .= '
            <li class="relative border-solid border-2 border-black mt-6 hover:bg-blue-500">
                <label class="text-gray-900 w-full !pl-5 !pr-5 !pt-5 !pb-5 text-base text-center cursor-pointer m-0 font-semibold adding-class" for="closely_matches_recent_dose_' . $id . '">
                    ' . $name . '
                </label>
                <input class="qa-radio closely_matches_recent_dose" name="closely_matches_recent_dose" type="radio" value="' . $value . '" id="closely_matches_recent_dose_' . $id . '" data-variant = "'.$variant.'" data-staterdose = "'.$is_starter_dose.'" data-strength = "'.$strength.'"/>
            </li>';
        }

        // Close the radiogroup and unordered list tags
        $html_output .= '</radiogroup></ul>';
    } else {
        $html_output = "No results found.";
    }

    // Close the database connection
    $conn->close();

    // Return the generated HTML
    return $html_output;
}
?>
