<?php
// shows (and clears) any success / error message stored in the session
foreach (['error' => 'alert-error', 'success' => 'alert-success'] as $key => $class) {
    if (isset($_SESSION[$key])) {
        echo '<div class="alert ' . $class . '">' . htmlspecialchars($_SESSION[$key]) . "</div>\n";
        unset($_SESSION[$key]);
    }
}
?>