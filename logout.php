<?php
session_start();
session_unset();   // remove all session variables
session_destroy(); // destroy the session

header("Location: login.php");
exit();
?>
/*
Acknowledgement
I used Claude (Anthropic) as a tool to help me with the parts of this file
I found hard to do or understand. It suggested code and explained how it works. 
I reviewed and tested every part and can explain what each line does.
Anthropic. (2026). Claude [Large language model]. https://claude.ai
*/ 
