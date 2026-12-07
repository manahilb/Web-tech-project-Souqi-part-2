<?php
session_start();

// if the manager is already logged in, go straight to the manage page
if (isset($_SESSION['username'])) {
    header("Location: manage.php");
    exit();
}

$error = "";

// only check the details once the form has been submitted
if (isset($_POST['username']) && isset($_POST['password'])) {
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
            header("Location: manage.php");
            exit();
        } else {
            // same message for a wrong username or password, so it doesn't give hints
            $error = "Incorrect username or password.";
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
I used Claude (Anthropic) as a tool to help me with the parts of this file
I found hard to do or understand. It suggested code and explained how it works,
and the code was adapted to match what we were taught in lectures (mysqli prepared
statements, password_verify, PHP sessions). I reviewed and tested every part
and can explain what each line does.
Anthropic. (2026). Claude [Large language model]. https://claude.ai
*/
?>
