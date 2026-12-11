<?php
/*
filename: process_eoi.php
author:  Mubashir Khan
created: 06/12/2026
last modified: 11/12/2026
description: Gets the form from apply.php, checks every field on the server,
             saves the application in the eoi table and shows the EOI number.
*/
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Mubashir.
*/

session_start();

// after a good submit we redirect back to this page (GET) so a refresh
// does not send the form again. The saved details are kept in the session.
$saved = false;
$db_error = false;
$errors = array();
$eoi_number = 0;
$ref = "";
$firstname = "";
$lastname = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_SESSION["eoi_done"])) {
    $saved = true;
    $eoi_number = $_SESSION["eoi_done"]["number"];
    $ref = $_SESSION["eoi_done"]["ref"];
    $firstname = $_SESSION["eoi_done"]["firstname"];
    $lastname = $_SESSION["eoi_done"]["lastname"];
    $email = $_SESSION["eoi_done"]["email"];
    $show_result_only = true;
    unset($_SESSION["eoi_done"]);   // so a refresh goes back to apply.php
} else {
    $show_result_only = false;
}

// if the page was opened without submitting the form, go back to apply.php
if (!$show_result_only && $_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: apply.php");
    exit();
}

if (!$show_result_only) {

// these fields are always sent by the form, even when they are empty
$fields = array("ref", "dob", "firstname", "lastname", "street", "suburb", "state", "postcode", "email", "phone", "otherskills");
foreach ($fields as $field) {
    if (!isset($_POST[$field])) {
        header("Location: apply.php");
        exit();
    }
}

require_once "settings.php";

// cleans a value from the form (trim and stripslashes, like in the lectures)
// htmlspecialchars is used later when we print the value
function clean($value) {
    if (!is_string($value)) {
        return "";
    }
    $value = trim($value);
    $value = stripslashes($value);
    return $value;
}

// get all the values
$ref = strtoupper(clean($_POST["ref"]));
$dob = clean($_POST["dob"]);
$firstname = clean($_POST["firstname"]);
$lastname = clean($_POST["lastname"]);
$gender = "";
if (isset($_POST["gender"])) {
    $gender = clean($_POST["gender"]);
}
$street = clean($_POST["street"]);
$suburb = clean($_POST["suburb"]);
$state = clean($_POST["state"]);
$postcode = clean($_POST["postcode"]);
$email = clean($_POST["email"]);
$phone = clean($_POST["phone"]);
$otherskills = clean($_POST["otherskills"]);

$declaration = "";
if (isset($_POST["declaration"])) {
    $declaration = clean($_POST["declaration"]);
}

// skills come as an array because the checkboxes are called skills[]
$skills = array();
if (isset($_POST["skills"]) && is_array($_POST["skills"])) {
    foreach ($_POST["skills"] as $skill) {
        $skills[] = clean($skill);
    }
}

$errors = array();

// job reference
if ($ref == "") {
    $errors[] = "Job reference number is required.";
} elseif (!preg_match("/^[A-Z0-9]{5}$/", $ref)) {
    $errors[] = "Job reference number must be exactly 5 letters or numbers (for example SQF01).";
} else {
    // check the job is really in the jobs table
    $check = mysqli_prepare($conn, "SELECT ref FROM jobs WHERE ref = ?");
    if (!$check) {
        $errors[] = "Sorry, we could not check the job reference number. Please try again later.";
    } else {
        mysqli_stmt_bind_param($check, "s", $ref);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);
        if (mysqli_stmt_num_rows($check) == 0) {
            $errors[] = "Job reference number " . $ref . " does not match any job. Please check the Jobs page.";
        }
        mysqli_stmt_close($check);
    }
}

// date of birth (dd/mm/yyyy)
$dob_sql = "";
if ($dob == "") {
    $errors[] = "Date of birth is required.";
} elseif (!preg_match("/^([0-9]{2})\/([0-9]{2})\/([0-9]{4})$/", $dob, $parts)) {
    $errors[] = "Date of birth must be in the format dd/mm/yyyy (for example 25/12/2000).";
} elseif (!checkdate($parts[2], $parts[1], $parts[3])) {
    $errors[] = "Date of birth is not a real date.";
} else {
    $dob_sql = $parts[3] . "-" . $parts[2] . "-" . $parts[1];
    if ($parts[3] < 1900) {
        $errors[] = "Date of birth must be 1900 or later.";
    } elseif ($dob_sql > date("Y-m-d")) {
        $errors[] = "Date of birth cannot be in the future.";
    }
}

// first name and last name (letters, spaces, hyphens, apostrophes, max 20)
if ($firstname == "") {
    $errors[] = "First name is required.";
} elseif (strlen($firstname) > 20) {
    $errors[] = "First name must be 20 characters or fewer.";
} elseif (!preg_match("/^[A-Za-z][A-Za-z '\-]*$/", $firstname)) {
    $errors[] = "First name can only have letters, spaces, hyphens and apostrophes.";
}

if ($lastname == "") {
    $errors[] = "Last name is required.";
} elseif (strlen($lastname) > 20) {
    $errors[] = "Last name must be 20 characters or fewer.";
} elseif (!preg_match("/^[A-Za-z][A-Za-z '\-]*$/", $lastname)) {
    $errors[] = "Last name can only have letters, spaces, hyphens and apostrophes.";
}

// gender
if ($gender == "") {
    $errors[] = "Please select a gender.";
} elseif ($gender != "female" && $gender != "male" && $gender != "other") {
    $errors[] = "Gender must be one of the options on the form.";
}

// street and suburb (max 40)
if ($street == "") {
    $errors[] = "Street address is required.";
} elseif (strlen($street) > 40) {
    $errors[] = "Street address must be 40 characters or fewer.";
}

if ($suburb == "") {
    $errors[] = "Suburb/Town is required.";
} elseif (strlen($suburb) > 40) {
    $errors[] = "Suburb/Town must be 40 characters or fewer.";
}

// state - first digit of the postcode has to match the state
$states = array(
    "VIC" => array("3", "8"),
    "NSW" => array("1", "2"),
    "QLD" => array("4", "9"),
    "NT"  => array("0"),
    "WA"  => array("6"),
    "SA"  => array("5"),
    "TAS" => array("7"),
    "ACT" => array("0", "2")
);

$state_ok = false;
if ($state == "") {
    $errors[] = "Please select a state.";
} elseif (!isset($states[$state])) {
    $errors[] = "State must be one of the options on the form.";
} else {
    $state_ok = true;
}

if ($postcode == "") {
    $errors[] = "Postcode is required.";
} elseif (!preg_match("/^[0-9]{4}$/", $postcode)) {
    $errors[] = "Postcode must be exactly 4 digits.";
} elseif ($state_ok && !in_array(substr($postcode, 0, 1), $states[$state])) {
    $errors[] = "Postcode " . $postcode . " does not match the state " . $state . ".";
}

// email
if ($email == "") {
    $errors[] = "Email is required.";
} elseif (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email address is not valid (for example name@example.com).";
}

// phone (8 to 12 digits)
if ($phone == "") {
    $errors[] = "Phone number is required.";
} elseif (!preg_match("/^[0-9]{8,12}$/", $phone)) {
    $errors[] = "Phone number must be 8 to 12 digits, with no spaces or symbols.";
}

// skills
$allowed_skills = array("html", "css", "git", "figma", "accessibility");
if (count($skills) == 0) {
    $errors[] = "Please select at least one skill.";
} else {
    foreach ($skills as $skill) {
        if (!in_array($skill, $allowed_skills)) {
            $errors[] = "One of the selected skills is not valid.";
            break;
        }
    }
}

// other skills is optional
if (strlen($otherskills) > 1000) {
    $errors[] = "Other skills must be 1000 characters or fewer.";
}

// the declaration box has to be ticked
if ($declaration != "confirmed") {
    $errors[] = "Please tick the box to confirm you have selected every skill that applies to you.";
}

// save the application if there are no errors
$saved = false;
$db_error = false;
$eoi_number = 0;

if (count($errors) == 0) {
    $skills_text = implode(",", array_unique($skills));

    // empty other skills is saved as NULL
    if ($otherskills == "") {
        $otherskills = null;
    }

    // make the eoi table if it is not in the database yet
    $create = "CREATE TABLE IF NOT EXISTS eoi (
        EOInumber INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        ref CHAR(5) NOT NULL,
        firstname VARCHAR(20) NOT NULL,
        lastname VARCHAR(20) NOT NULL,
        dob DATE NOT NULL,
        gender VARCHAR(10) NOT NULL,
        street VARCHAR(40) NOT NULL,
        suburb VARCHAR(40) NOT NULL,
        state VARCHAR(30) NOT NULL,
        postcode CHAR(4) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(12) NOT NULL,
        skills VARCHAR(255) NOT NULL,
        otherskills TEXT DEFAULT NULL,
        status ENUM('New','Current','Final') DEFAULT 'New'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if (!mysqli_query($conn, $create)) {
        $db_error = true;
    }

    $sql = "INSERT INTO eoi
            (ref, firstname, lastname, dob, gender, street, suburb, state, postcode, email, phone, skills, otherskills, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'New')";

    $stmt = false;
    if (!$db_error) {
        $stmt = mysqli_prepare($conn, $sql);
    }

    if (!$stmt) {
        $db_error = true;
    } else {
        mysqli_stmt_bind_param($stmt, "sssssssssssss",
            $ref, $firstname, $lastname, $dob_sql, $gender, $street, $suburb,
            $state, $postcode, $email, $phone, $skills_text, $otherskills);

        if (mysqli_stmt_execute($stmt)) {
            $eoi_number = mysqli_insert_id($conn);
            $saved = true;

            // keep the details and go to a new page, so refreshing does not save it again
            $_SESSION["eoi_done"] = array(
                "number" => $eoi_number,
                "ref" => $ref,
                "firstname" => $firstname,
                "lastname" => $lastname,
                "email" => $email
            );
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("Location: process_eoi.php");
            exit();
        } else {
            $db_error = true;
        }
        mysqli_stmt_close($stmt);
    }
}

mysqli_close($conn);

}   // end of the part that only runs when the form was submitted

// show the result page
$page_title = "Application Result | Souqi";
$page_css = "apply.css";
$extra_css = "eoi-result.css";
include "header.inc";
?>

<main id="main">
    <section class="page-hero" aria-labelledby="result-title">
        <div class="wrap">
            <?php if ($saved) { ?>
                <p class="kicker">Thank you</p>
                <h1 id="result-title">Application <em>received.</em></h1>
            <?php } elseif ($db_error) { ?>
                <p class="kicker">Something went wrong</p>
                <h1 id="result-title">We could not save <em>your application.</em></h1>
            <?php } else { ?>
                <p class="kicker">Please check your details</p>
                <h1 id="result-title">Your application <em>needs a fix.</em></h1>
            <?php } ?>
        </div>
    </section>

    <div class="apply-body">
        <div class="wrap">
            <div class="apply-card result-card">

            <?php if ($saved) { ?>

                <p class="result-lead">Your Expression of Interest has been submitted.</p>

                <p class="eoi-label">Your EOI number</p>
                <p class="eoi-number"><?php echo htmlspecialchars($eoi_number); ?></p>
                <p class="result-note">Please keep this number. We reply to every applicant within 10 business days.</p>

                <dl class="result-summary">
                    <div><dt>Job reference</dt><dd><?php echo htmlspecialchars($ref); ?></dd></div>
                    <div><dt>Name</dt><dd><?php echo htmlspecialchars($firstname . " " . $lastname); ?></dd></div>
                    <div><dt>Email</dt><dd><?php echo htmlspecialchars($email); ?></dd></div>
                </dl>

                <p class="result-actions">
                    <a class="btn" href="index.php">Back to home <span aria-hidden="true">&rarr;</span></a>
                    <a class="btn btn--gold" href="jobs.php">View jobs</a>
                </p>

            <?php } elseif ($db_error) { ?>

                <p class="result-lead">Sorry, there was a problem on our side and your application was not saved.</p>
                <p class="result-note">Please try again in a few minutes.</p>

                <p class="result-actions">
                    <a class="btn" href="apply.php">Back to the application form <span aria-hidden="true">&rarr;</span></a>
                </p>

            <?php } else { ?>

                <p class="result-lead">Your application has not been submitted. Please fix the following:</p>

                <ul class="error-list">
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php } ?>
                </ul>

                <p class="result-note">Tip: the Back button in your browser usually keeps what you typed.</p>

                <p class="result-actions">
                    <a class="btn" href="apply.php">Back to the application form <span aria-hidden="true">&rarr;</span></a>
                </p>

            <?php } ?>

            </div>
        </div>
    </div>
</main>

<?php
include "footer.inc";
?>
