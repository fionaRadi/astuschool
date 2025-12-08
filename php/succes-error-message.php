<?php
    if (!empty($_SESSION["errors"]) && is_array($_SESSION["errors"])) {
        echo '<ul>';
        foreach ($_SESSION["errors"] as $errorMsg) {
            echo '<li class="error-message">' . htmlspecialchars($errorMsg) . '</li>';
        }
        echo '</ul>';
        unset($_SESSION["errors"]); 
    }


    if (!empty($_SESSION["succes"]) && is_array($_SESSION["succes"])) {
        echo '<ul>';
        foreach ($_SESSION["succes"] as $successMsg) {
            echo '<li class="succes-message">' . htmlspecialchars($successMsg) . '</li>';
        }
        echo '</ul>';
        unset($_SESSION["succes"]); 
    }
?>