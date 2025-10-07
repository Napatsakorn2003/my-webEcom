<?php include ("condb.php"); ?>

<?php
$sqldel = "DELETE FROM type WHERE type_id = '" . $_GET['id'] . "'";

if ($conn->query($sqldel)) {
    echo "success";
} else {
    echo "error";
}
?>
