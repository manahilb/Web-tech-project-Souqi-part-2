<?php
/*
filename: login.php
author: Minna Albadri
created: 01/12/2026
last modified: 11/12/2026
description: Manager login page. Checks the username and password against the
             user table with password_verify, starts the manager's session,
             and locks the login for 5 minutes after 3 wrong attempts.
             Styles: styles/styles.css and styles/manage.css
*/
session_start();

// if the manager is already logged in, go straight to the manage page
if (isset($_SESSION['username'])) {
    header("Location: manage.php");
    exit();
}

$error = "";

// after 3 wrong attempts, login is locked for 5 minutes.
// the count and the lock time are kept in the session
$max_attempts = 3;
$lock_seconds = 300;
$locked = false;

if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

if (isset($_SESSION['lock_until'])) {
    if (time() < $_SESSION['lock_until']) {
        $locked = true;
        $minutes_left = ceil(($_SESSION['lock_until'] - time()) / 60);
        $error = "Too many failed attempts. Please try again in " . $minutes_left . " minute(s).";
    } else {
        // the 5 minutes are over, so start counting again
        unset($_SESSION['lock_until']);
        $_SESSION['login_attempts'] = 0;
    }
}

// only check the details once the form has been submitted
// (skipped while the login is locked)
if (!$locked && isset($_POST['username']) && isset($_POST['password']) && is_string($_POST['username']) && is_string($_POST['password'])) {
    // settings.php connects to the database and gives us $conn
    require_once("settings.php");

    // get user input
    $input_username = trim($_POST['username']);
    $input_password = trim($_POST['password']);

    if ($input_username == "" || $input_password == "") {
        $error = "Please enter your username and password.";
    } else {
        // prepared statement - query by username only, so the input can't change the SQL
        $stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
        $stmt->bind_param("s", $input_username);
        $stmt->execute();
        $result = $stmt->get_result();
        $manager = $result->fetch_assoc();
        $conn->close();

        // the saved password is hashed, so it is checked with password_verify
        if ($manager && password_verify($input_password, $manager['password'])) {
            // new session ID after logging in, to stop session fixation
            session_regenerate_id(true);
            $_SESSION['username'] = $manager['username'];
            // correct login, so clear the failed attempts
            unset($_SESSION['login_attempts']);
            unset($_SESSION['lock_until']);
            header("Location: manage.php");
            exit();
        } else {
            // same message for a wrong username or password, so it doesn't give hints
            $_SESSION['login_attempts']++;

            if ($_SESSION['login_attempts'] >= $max_attempts) {
                $_SESSION['lock_until'] = time() + $lock_seconds;
                $error = "Too many failed attempts. Please try again in 5 minutes.";
            } else {
                $attempts_left = $max_attempts - $_SESSION['login_attempts'];
                $error = "Incorrect username or password. " . $attempts_left . " attempt(s) left.";
            }
        }
    }
}

// used by header.inc for the page title and the page stylesheet
$page_title = "Manager Login | Souqi";
$page_css = "manage.css";
include 'header.inc';
?>
<main id="main" class="wrap manager-page login-page">
  <h1>Manager login</h1>
  <?php
  if ($error != "") {
      echo "<p class=\"form-error\">" . htmlspecialchars($error) . "</p>";
  }
  ?>
  <form method="post" action="login.php">
    <p>
      <label for="username">Username</label>
      <input type="text" id="username" name="username">
    </p>
    <p>
      <label for="password">Password</label>
      <input type="password" id="password" name="password">
    </p>
    <p><input type="submit" value="Log in"></p>
  </form>
</main>
<?php include 'footer.inc'; ?>
<?php
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Minna.
*/
?>
