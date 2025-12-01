<?php
var_dump($_SESSION["error"]);
echo "  et   ";
var_dump($_SESSION["succes"]);
    if (!empty($_SESSION["error"]) && is_array($_SESSION["error"])) {
        foreach ($_SESSION["error"] as $errorMsg) {
            echo '<p class="error-message">' . $errorMsg . '</p>';
        }
        unset($_SESSION["error"]); 
    }

    if (!empty($_SESSION["succes"]) && is_array($_SESSION["succes"])) {
        foreach ($_SESSION["succes"] as $successMsg) {
            echo '<p class="succes-message">' . $successMsg . '</p>';
        }
        unset($_SESSION["succes"]); 
    }
?>
