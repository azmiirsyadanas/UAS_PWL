<?php
$conn = mysqli_connect('localhost', 'root', '', 'db_pwl');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$res = mysqli_query($conn, "SHOW TABLES");
echo "Tables in db_pwl:\n";
while ($row = mysqli_fetch_array($res)) {
    echo "- " . $row[0] . "\n";
    $fields = mysqli_query($conn, "DESCRIBE " . $row[0]);
    while ($field = mysqli_fetch_assoc($fields)) {
        echo "  * " . $field['Field'] . " (" . $field['Type'] . ")\n";
    }
}
mysqli_close($conn);
