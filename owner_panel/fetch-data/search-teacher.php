<?php
 include("../../assets/config.php");

// Assuming you've already sanitized the search term
$search = $_POST['search'];
$schoolId = $_SESSION["school_id"];

// Using prepared statement to prevent SQL injection
$sql = "SELECT * FROM teachers WHERE school_id = '$schoolId' AND (fname LIKE ? OR lname LIKE ? OR gender LIKE ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $searchPattern, $searchPattern, $searchPattern);
$searchPattern = "%{$search}%";
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <th scope='row'>" . $row['s_no'] . "</th>
            <td>" . $row['fname'] . " " . $row['lname'] . "</td>
            <td>" . $row['gender'] . "</td>
            <td><a href='index.php?v=vt&id=". $row['id'] ."'><button id='view-more' data-id='".$row['id']."' style='height: 35px; width: 100px; background-color: skyblue; color: white; border: none; border-radius: 8px; text-decoration: none;'>View More</button>

          </a></td>
        </tr>";
    }
}
?>
