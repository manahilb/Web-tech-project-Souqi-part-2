<?php
/*
filename: manage.php
author:  Minna Albadri
created: 06/12/2026
last modified: 11/12/2026
description: Manager page. Lists, searches, sorts, updates and deletes EOIs.
             Only works when logged in. Styles: styles/manage.css
*/
session_start();

// only logged-in managers can see this page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// settings.php connects to the database and gives us $conn
require_once("settings.php");

// a random token for this session. Every form sends it back, so another
// website cannot make the manager's browser change or delete EOIs (CSRF)
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}

// gets a text value from the form. Missing values or arrays become ""
function post_text($name) {
    if (isset($_POST[$name]) && is_string($_POST[$name])) {
        return trim($_POST[$name]);
    }
    return "";
}

// prints the results of a query as a table, used by every manager option
function show_eois($result) {
    if ($result->num_rows == 0) {
        echo "<p>No applications found.</p>";
        return;
    }
    echo "<div class=\"table-scroll\"><table>";
    echo "<tr><th>EOI number</th><th>Job reference</th><th>First name</th>
          <th>Last name</th><th>Date of birth</th><th>Gender</th><th>Address</th>
          <th>Email</th><th>Phone</th><th>Skills</th><th>Other skills</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        // the address is made from 4 columns
        $address = $row['street'] . ", " . $row['suburb'] . " " . $row['state'] . " " . $row['postcode'];

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['EOInumber']) . "</td>";
        echo "<td>" . htmlspecialchars($row['ref']) . "</td>";
        echo "<td>" . htmlspecialchars($row['firstname']) . "</td>";
        echo "<td>" . htmlspecialchars($row['lastname']) . "</td>";
        echo "<td>" . htmlspecialchars($row['dob']) . "</td>";
        echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
        echo "<td>" . htmlspecialchars($address) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
        echo "<td>" . htmlspecialchars($row['skills']) . "</td>";
        echo "<td>" . htmlspecialchars((string)$row['otherskills']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "</tr>";
    }
    echo "</table></div>";
}

// checks a job reference is exactly 5 letters or numbers, e.g. SQF01
function valid_ref($ref) {
    return preg_match("/^[A-Z0-9]{5}$/", $ref);
}

// checks a name only has letters, spaces, hyphens or apostrophes (max 20, like the eoi table)
function valid_name($name) {
    return preg_match("/^[A-Za-z' -]{1,20}$/", $name);
}

// columns the manager can sort by. A column name can't be a ? in a prepared
// statement, so only names from this list are ever added to the SQL
$sort_options = array(
    "EOInumber" => "EOI number",
    "ref" => "Job reference",
    "firstname" => "First name",
    "lastname" => "Last name",
    "status" => "Status"
);

// use the chosen sort column if it is in the list, otherwise sort by EOI number
$sort_field = "EOInumber";
if (array_key_exists(post_text('sort'), $sort_options)) {
    $sort_field = post_text('sort');
}
$order_by = " ORDER BY " . $sort_field;

// prints the "Sort by" dropdown for a form, keeping the current choice selected
function show_sort_dropdown($sort_options, $sort_field, $id) {
    echo '<label for="' . $id . '">Sort by</label> ';
    echo '<select id="' . $id . '" name="sort">';
    foreach ($sort_options as $column => $label) {
        if ($column == $sort_field) {
            echo '<option value="' . $column . '" selected>' . $label . '</option>';
        } else {
            echo '<option value="' . $column . '">' . $label . '</option>';
        }
    }
    echo '</select>';
}

$result = null;
$message = "";

// if the form was sent without the right token, ignore it
if ($_SERVER['REQUEST_METHOD'] == "POST" && !hash_equals($_SESSION['token'], post_text('token'))) {
    $_POST = array();
    $message = "Your session has expired. Please try again.";
}

// if a database query goes wrong, show a message instead of a PHP error
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {

// 1. list all EOIs
if (isset($_POST['list_all'])) {
    $result = $conn->query("SELECT * FROM eoi" . $order_by);
}

// 2. list EOIs for one job reference
if (isset($_POST['list_by_ref'])) {
    $input_ref = strtoupper(post_text('job_ref'));

    if (!valid_ref($input_ref)) {
        $message = "Please enter a job reference of 5 letters or numbers, e.g. SQF01.";
    } else {
        // prepared statement, so the typed reference can't change the SQL
        $stmt = $conn->prepare("SELECT * FROM eoi WHERE ref = ?" . $order_by);
        $stmt->bind_param("s", $input_ref);
        $stmt->execute();
        $result = $stmt->get_result();
    }
}

// 3. list EOIs by first name, last name, or both
if (isset($_POST['list_by_name'])) {
    $input_first = post_text('first_name');
    $input_last = post_text('last_name');

    if ($input_first == "" && $input_last == "") {
        $message = "Please enter a first name, a last name, or both.";
    } elseif (($input_first != "" && !valid_name($input_first)) || ($input_last != "" && !valid_name($input_last))) {
        $message = "Names can only have letters, spaces, hyphens and apostrophes (up to 20 characters).";
    } else {
        // the WHERE part depends on which names were typed in
        if ($input_first != "" && $input_last != "") {
            $stmt = $conn->prepare("SELECT * FROM eoi WHERE firstname = ? AND lastname = ?" . $order_by);
            $stmt->bind_param("ss", $input_first, $input_last);
        } elseif ($input_first != "") {
            $stmt = $conn->prepare("SELECT * FROM eoi WHERE firstname = ?" . $order_by);
            $stmt->bind_param("s", $input_first);
        } else {
            $stmt = $conn->prepare("SELECT * FROM eoi WHERE lastname = ?" . $order_by);
            $stmt->bind_param("s", $input_last);
        }
        $stmt->execute();
        $result = $stmt->get_result();
    }
}

// 4. delete all EOIs for one job reference
if (isset($_POST['delete_by_ref'])) {
    $input_ref = strtoupper(post_text('delete_ref'));

    if (!valid_ref($input_ref)) {
        $message = "Please enter a job reference of 5 letters or numbers, e.g. SQF01.";
    } elseif (!isset($_POST['confirm_delete'])) {
        // deleting can't be undone, so the manager has to tick the box first
        $message = "Please tick the box to confirm you want to delete these applications.";
    } else {
        $stmt = $conn->prepare("DELETE FROM eoi WHERE ref = ?");
        $stmt->bind_param("s", $input_ref);
        $stmt->execute();
        $message = $stmt->affected_rows . " application(s) for " . $input_ref . " deleted.";

        // show what is left so the manager can see the change
        $result = $conn->query("SELECT * FROM eoi" . $order_by);
    }
}

// 5. change the status of one EOI
if (isset($_POST['change_status'])) {
    $input_eoi = post_text('eoi_number');
    $allowed_status = array("New", "Current", "Final");

    if (!ctype_digit($input_eoi)) {
        $message = "Please enter a valid EOI number.";
    } elseif (!in_array(post_text('new_status'), $allowed_status)) {
        $message = "Please choose New, Current or Final.";
    } else {
        $input_status = post_text('new_status');

        $stmt = $conn->prepare("UPDATE eoi SET status = ? WHERE EOInumber = ?");
        $stmt->bind_param("si", $input_status, $input_eoi);
        $stmt->execute();

        // show the application so the manager can see the new status
        $stmt = $conn->prepare("SELECT * FROM eoi WHERE EOInumber = ?");
        $stmt->bind_param("i", $input_eoi);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            $message = "There is no application with EOI number " . $input_eoi . ".";
            $result = null;
        } else {
            $message = "EOI " . $input_eoi . " status is now " . $input_status . ".";
        }
    }
}

// 6. delete one EOI by its EOI number
if (isset($_POST['delete_one'])) {
    $input_eoi = post_text('delete_eoi');

    if (!ctype_digit($input_eoi)) {
        $message = "Please enter a valid EOI number.";
    } elseif (!isset($_POST['confirm_delete_one'])) {
        // deleting can't be undone, so the manager has to tick the box first
        $message = "Please tick the box to confirm you want to delete this application.";
    } else {
        $stmt = $conn->prepare("DELETE FROM eoi WHERE EOInumber = ?");
        $stmt->bind_param("i", $input_eoi);
        $stmt->execute();

        // affected_rows is 0 if there was no application with that number
        if ($stmt->affected_rows == 0) {
            $message = "There is no application with EOI number " . $input_eoi . ".";
        } else {
            $message = "Application " . $input_eoi . " deleted.";
        }

        // show what is left so the manager can see the change
        $result = $conn->query("SELECT * FROM eoi" . $order_by);
    }
}

} catch (mysqli_sql_exception $e) {
    $message = "Sorry, there was a database problem. Please try again.";
    $result = null;
}

// used by header.inc for the page title and the page stylesheet
$page_title = "Manage Applications | Souqi";
$page_css = "manage.css";
include 'header.inc';
?>
<main id="main" class="wrap manager-page">
  <h1>Manage applications</h1>
  <p>Logged in as <?php echo htmlspecialchars($_SESSION['username']); ?>.
     <a href="logout.php">Log out</a></p>

  <section>
    <h2>List all applications</h2>
    <form method="post" action="manage.php">
      <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
      <p>
        <?php show_sort_dropdown($sort_options, $sort_field, "sort_all"); ?>
        <input type="submit" name="list_all" value="List all EOIs">
      </p>
    </form>
  </section>

  <section>
    <h2>List applications by job reference</h2>
    <form method="post" action="manage.php">
      <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
      <p>
        <label for="job_ref">Job reference</label>
        <input type="text" id="job_ref" name="job_ref">
        <?php show_sort_dropdown($sort_options, $sort_field, "sort_ref"); ?>
        <input type="submit" name="list_by_ref" value="List EOIs">
      </p>
    </form>
  </section>

  <section>
    <h2>List applications by applicant name</h2>
    <form method="post" action="manage.php">
      <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
      <p>
        <label for="first_name">First name</label>
        <input type="text" id="first_name" name="first_name">
        <label for="last_name">Last name</label>
        <input type="text" id="last_name" name="last_name">
      </p>
      <p>
        <?php show_sort_dropdown($sort_options, $sort_field, "sort_name"); ?>
        <input type="submit" name="list_by_name" value="List EOIs">
      </p>
    </form>
  </section>

  <section>
    <h2>Change an application's status</h2>
    <form method="post" action="manage.php">
      <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
      <p>
        <label for="eoi_number">EOI number</label>
        <input type="text" id="eoi_number" name="eoi_number">
        <label for="new_status">New status</label>
        <select id="new_status" name="new_status">
          <option value="New">New</option>
          <option value="Current">Current</option>
          <option value="Final">Final</option>
        </select>
        <input type="submit" name="change_status" value="Change status">
      </p>
    </form>
  </section>

  <section>
    <h2>Delete applications by job reference</h2>
    <form method="post" action="manage.php">
      <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
      <p>
        <label for="delete_ref">Job reference</label>
        <input type="text" id="delete_ref" name="delete_ref">
      </p>
      <p>
        <input type="checkbox" id="confirm_delete" name="confirm_delete">
        <label for="confirm_delete">I understand this deletes every application for this job</label>
      </p>
      <p><input type="submit" name="delete_by_ref" value="Delete EOIs"></p>
    </form>
  </section>

  <section>
    <h2>Delete one application</h2>
    <form method="post" action="manage.php">
      <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">
      <p>
        <label for="delete_eoi">EOI number</label>
        <input type="text" id="delete_eoi" name="delete_eoi">
      </p>
      <p>
        <input type="checkbox" id="confirm_delete_one" name="confirm_delete_one">
        <label for="confirm_delete_one">I understand this deletes this application</label>
      </p>
      <p><input type="submit" name="delete_one" value="Delete application"></p>
    </form>
  </section>

  <section>
    <h2>Results</h2>
    <?php
    if ($message != "") {
        echo "<p class=\"form-message\">" . htmlspecialchars($message) . "</p>";
    }
    if ($result) {
        show_eois($result);
    } elseif ($message == "") {
        echo "<p>Choose an option above to see applications.</p>";
    }
    ?>
  </section>
</main>
<?php
$conn->close();
include 'footer.inc';
?>
<?php
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Minna.
*/
?>
