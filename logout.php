<?php
/*
filename: logout.php
author: Minna Albadri
created: 01/12/2026
last modified: 11/12/2026
description: Logs the manager out by ending the session, then goes back
             to login.php
*/
session_start();
session_unset();   // remove all session variables
session_destroy(); // destroy the session

header("Location: login.php");
exit();
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Minna.
*/
?>
