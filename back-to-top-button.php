<?php
/*
Plugin Name: Back To Top Button
Description: Adds a simple "Back to Top" button on every page.
Version: 1.0
Author: Meenakshi
*/

// Safety check (prevents direct access)
if ( ! defined( 'ABSPATH' ) ) exit;

// Add button HTML at the end of the page
function btt_add_button() {
    echo '<button id="btt-button" style="
        position:fixed;
        bottom:20px;
        right:20px;
        background:#0073aa;
        color:#fff;
        border:none;
        padding:10px 15px;
        border-radius:5px;
        cursor:pointer;
        display:none;
        z-index:999;">⬆ Top</button>';
}
add_action('wp_footer', 'btt_add_button');

// Add JS to make the button work
function btt_add_script() {
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btn = document.getElementById("btt-button");
            window.addEventListener("scroll", () => {
                if (window.scrollY > 300) {
                    btn.style.display = "block";
                } else {
                    btn.style.display = "none";
                }
            });
            btn.addEventListener("click", () => {
                window.scrollTo({ top: 0, behavior: "smooth" });
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'btt_add_script');
