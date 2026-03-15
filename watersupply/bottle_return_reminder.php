<?php
include "conn.php";
include "mail_config.php";

// 10 days old pending bottles
$q = "
SELECT c.name, c.phone, c.address, 
       DATEDIFF(NOW(), MAX(br.date)) AS days_passed
FROM customers c
LEFT JOIN bottle_returns br ON c.id = br.customer_id
GROUP BY c.id
HAVING days_passed >= 10 OR days_passed IS NULL
";

$res = mysqli_query($conn, $q);

$body = "<h3>Bottle Return Pending (10+ Days)</h3><table border='1' cellpadding='6'>
<tr><th>Name</th><th>Phone</th><th>Address</th><th>Days</th></tr>";

while($row = mysqli_fetch_assoc($res)){
    $body .= "<tr>
        <td>{$row['name']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['address']}</td>
        <td>{$row['days_passed']}</td>
    </tr>";
}

$body .= "</table>";

sendMail("xahmedmalik30@gmail.com", "Bottle Return Reminder", $body);
?>
