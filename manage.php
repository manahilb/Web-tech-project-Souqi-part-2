<?php
session_start();

// only logged-in managers can see this page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// settings.php connects to the database and gives us $conn
require_once("settings.php");

// prints the results of a query as a table, used by every manager option
function show_eois($result) {
    if ($result->num_rows == 0) {
        echo "<p>No applications found.</p>";
        return;
    }
    echo "<table>";
    echo "<tr><th>EOI number</th><th>Job reference</th><th>First name</th>
          <th>Last name</th><th>Email</th><th>Phone</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['EOInumber']) . "</td>";
        echo "<td>" . htmlspecialchars($row['ref']) . "</td>";
        echo "<td>" . htmlspecialchars($row['firstname']) . "</td>";
        echo "<td>" . htmlspecialchars($row['lastname']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

$result = null;

// 1. list all EOIs
if (isset($_POST['list_all'])) {
    $result = $conn->query("SELECT * FROM eoi");
}

// used by header.inc for the page title
$page_title = "Manage Applications | Souqi";
include 'header.inc';
?>
<main id="main" class="wrap">
  <h1>Manage applications</h1>
  <p>Logged in as <?php echo htmlspecialchars($_SESSION['username']); ?>.
     <a href="logout.php">Log out</a></p>

  <section>
    <h2>List all applications</h2>
    <form method="post" action="manage.php">
      <input type="submit" name="list_all" value="List all EOIs">
    </form>
  </section>

  <section>
    <h2>Results</h2>
    <?php
    if ($result) {
        show_eois($result);
    } else {
        echo "<p>Choose an option above to see applications.</p>";
    }
    ?>
  </section>
</main>
<?php
$conn->close();
include 'footer.inc';
?>