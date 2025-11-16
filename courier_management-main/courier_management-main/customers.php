<?php
  // Replace these placeholder values with your actual database credentials
  $db = new mysqli('localhost', '221210005', 'dbmsproject', 'courier_management');

  // Fetch customer data
  $sql = "SELECT * FROM customers";
  $result = $db->query($sql);

  // Check if there are any customers
  if ($result->num_rows > 0) {
    // Get the table headers
    $headers = array('Customer ID', 'Name', 'Address', 'Contact Info', 'Parcels', 'Miscellaneous Information');

    // Create the table HTML
    $tableHTML = "<table>";
    $tableHTML .= "<thead>";
    $tableHTML .= "<tr>";
    foreach ($headers as $header) {
      $tableHTML .= "<th>$header</th>";
    }
    $tableHTML .= "</thead>";
    $tableHTML .= "<tbody>";

    // Iterate through the customer data and create table rows
    while ($row = $result->fetch_assoc()) {
      $tableHTML .= "<tr>";
      $tableHTML .= "<td>" . $row['id'] . "</td>";
      $tableHTML .= "<td>" . $row['name'] . "</td>";
      $tableHTML .= "<td>" . $row['address'] . "</td>";
      $tableHTML .= "<td>" . $row['contactInfo'] . "</td>";
      $tableHTML .= "<td>" . $row['parcels'] . "</td>";
      $tableHTML .= "<td>" . $row['miscellaneousInfo'] . "</td>";
      $tableHTML .= "</tr>";
    }

    $tableHTML .= "</tbody>";
    $tableHTML .= "</table>";

    // Display the table HTML
    echo $tableHTML;
  } else {
    echo "No customers found.";
  }

  // Close the database connection
  $db->close();
?>

