<?php
/*
 * process_eoi.php
 * Receives the Apply form, validates it on the server and stores
 * valid applications in the eoi table using a prepared statement.
 * A successful POST redirects to a GET request so refreshing the
 * confirmation page does not submit the application again.
 */

session_start();

/* -------------------------------------------------------------
   STEP 1: ALLOW ONLY A FORM POST OR A ONE-TIME RESULT REDIRECT
   ------------------------------------------------------------- */
$saved = false;
$db_error = false;
$eoi_number = 0;
$firstname = "";
$ref = "";
$email = "";
$errors = array();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    // A GET is allowed only immediately after a successful POST.
    if (isset($_SESSION["souqi_eoi_result"]) &&
        is_array($_SESSION["souqi_eoi_result"])) {
        $result = $_SESSION["souqi_eoi_result"];
        unset($_SESSION["souqi_eoi_result"]);

        $saved = true;
        $eoi_number = (int)$result["eoi_number"];
        $firstname = (string)$result["firstname"];
        $ref = (string)$result["ref"];
        $email = (string)$result["email"];
    } else {
        header("Location: apply.php");
        exit();
    }
} elseif ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply.php");
    exit();
}

/* -------------------------------------------------------------
   STEP 2: HELPER FUNCTIONS
   ------------------------------------------------------------- */
function clean_text($value)
{
    if (!is_string($value)) {
        return "";
    }

    return trim(stripslashes($value));
}

function get_post($name)
{
    return isset($_POST[$name]) ? clean_text($_POST[$name]) : "";
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

/* -------------------------------------------------------------
   STEP 3: PROCESS THE FORM POST
   ------------------------------------------------------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Required text controls are always sent by the form.
    $required_fields = array(
        "ref", "dob", "firstname", "lastname", "street", "suburb",
        "state", "postcode", "email", "phone", "otherskills"
    );

    foreach ($required_fields as $field_name) {
        if (!isset($_POST[$field_name]) || !is_string($_POST[$field_name])) {
            header("Location: apply.php");
            exit();
        }
    }

    require_once "settings.php";

    $ref = strtoupper(get_post("ref"));
    $dob_input = get_post("dob");
    $firstname = get_post("firstname");
    $lastname = get_post("lastname");
    $gender = get_post("gender");
    $street = get_post("street");
    $suburb = get_post("suburb");
    $state = get_post("state");
    $postcode = get_post("postcode");
    $email = get_post("email");
    $phone = get_post("phone");
    $otherskills = get_post("otherskills");
    $declaration = get_post("declaration");

    $skills_list = array();
    if (isset($_POST["skills"]) && is_array($_POST["skills"])) {
        foreach ($_POST["skills"] as $one_skill) {
            if (is_string($one_skill)) {
                $skills_list[] = clean_text($one_skill);
            } else {
                $skills_list[] = "";
            }
        }
    }

    $allowed_genders = array("female", "male", "other");
    $allowed_states = array("VIC", "NSW", "QLD", "NT", "WA", "SA", "TAS", "ACT");
    $allowed_skills = array("html", "css", "git", "figma", "accessibility");

    $postcode_first_digits = array(
        "VIC" => array("3", "8"),
        "NSW" => array("1", "2"),
        "QLD" => array("4", "9"),
        "NT"  => array("0"),
        "WA"  => array("6"),
        "SA"  => array("5"),
        "TAS" => array("7"),
        "ACT" => array("0", "2")
    );

    /* -------------------- SERVER VALIDATION -------------------- */

    if ($ref === "") {
        $errors[] = "Job reference number is required.";
    } elseif (!preg_match("/^[A-Z0-9]{5}$/", $ref)) {
        $errors[] = "Job reference number must be exactly 5 letters or numbers (for example SQF01).";
    }

    $dob_mysql = "";
    if ($dob_input === "") {
        $errors[] = "Date of birth is required.";
    } elseif (!preg_match("/^([0-9]{2})\\/([0-9]{2})\\/([0-9]{4})$/", $dob_input, $parts)) {
        $errors[] = "Date of birth must be in the format dd/mm/yyyy (for example 25/12/2000).";
    } else {
        $day = (int)$parts[1];
        $month = (int)$parts[2];
        $year = (int)$parts[3];

        if (!checkdate($month, $day, $year)) {
            $errors[] = "Date of birth is not a real calendar date.";
        } elseif ($year < 1900) {
            $errors[] = "Date of birth must be 1900 or later.";
        } else {
            $dob_mysql = sprintf("%04d-%02d-%02d", $year, $month, $day);
            if ($dob_mysql > date("Y-m-d")) {
                $errors[] = "Date of birth cannot be in the future.";
            }
        }
    }

    if ($firstname === "") {
        $errors[] = "First name is required.";
    } elseif (strlen($firstname) > 20) {
        $errors[] = "First name must be 20 characters or fewer.";
    } elseif (!preg_match("/^[A-Za-z][A-Za-z '\\-]*$/", $firstname)) {
        $errors[] = "First name can only contain letters, spaces, hyphens and apostrophes.";
    }

    if ($lastname === "") {
        $errors[] = "Last name is required.";
    } elseif (strlen($lastname) > 20) {
        $errors[] = "Last name must be 20 characters or fewer.";
    } elseif (!preg_match("/^[A-Za-z][A-Za-z '\\-]*$/", $lastname)) {
        $errors[] = "Last name can only contain letters, spaces, hyphens and apostrophes.";
    }

    if ($gender === "") {
        $errors[] = "Please select a gender.";
    } elseif (!in_array($gender, $allowed_genders, true)) {
        $errors[] = "Gender must be one of the options on the form.";
    }

    if ($street === "") {
        $errors[] = "Street address is required.";
    } elseif (strlen($street) > 40) {
        $errors[] = "Street address must be 40 characters or fewer.";
    }

    if ($suburb === "") {
        $errors[] = "Suburb/Town is required.";
    } elseif (strlen($suburb) > 40) {
        $errors[] = "Suburb/Town must be 40 characters or fewer.";
    }

    $state_ok = false;
    if ($state === "") {
        $errors[] = "Please select a state.";
    } elseif (!in_array($state, $allowed_states, true)) {
        $errors[] = "State must be one of the options on the form.";
    } else {
        $state_ok = true;
    }

    if ($postcode === "") {
        $errors[] = "Postcode is required.";
    } elseif (!preg_match("/^[0-9]{4}$/", $postcode)) {
        $errors[] = "Postcode must be exactly 4 digits.";
    } elseif ($state_ok) {
        $first_digit = substr($postcode, 0, 1);
        if (!in_array($first_digit, $postcode_first_digits[$state], true)) {
            $errors[] = "Postcode " . $postcode . " does not match the state " . $state . ".";
        }
    }

    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email address is not valid (for example name@example.com).";
    }

    if ($phone === "") {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9]{8,12}$/", $phone)) {
        $errors[] = "Phone number must be 8 to 12 digits, with no spaces or symbols.";
    }

    if (count($skills_list) === 0) {
        $errors[] = "Please select at least one skill.";
    } else {
        foreach ($skills_list as $one_skill) {
            if (!in_array($one_skill, $allowed_skills, true)) {
                $errors[] = "One of the selected skills is not valid.";
                break;
            }
        }
    }

    if (strlen($otherskills) > 1000) {
        $errors[] = "Other skills must be 1000 characters or fewer.";
    }

    if ($declaration !== "confirmed") {
        $errors[] = "Please tick the box to confirm you have selected every skill that applies to you.";
    }

    /* ---------------- CHECK THAT THE JOB EXISTS ---------------- */
    // Only query when the reference has the correct format.
    // The actual jobs table in souqi_db.sql uses the column `ref`.
    if (preg_match("/^[A-Z0-9]{5}$/", $ref)) {
        $job_sql = "SELECT ref FROM jobs WHERE ref = ? LIMIT 1";
        $job_stmt = mysqli_prepare($conn, $job_sql);

        if (!$job_stmt) {
            error_log("Souqi: job reference query prepare failed: " . mysqli_error($conn));
            $db_error = true;
        } else {
            mysqli_stmt_bind_param($job_stmt, "s", $ref);

            if (!mysqli_stmt_execute($job_stmt)) {
                error_log("Souqi: job reference query failed: " . mysqli_stmt_error($job_stmt));
                $db_error = true;
            } else {
                mysqli_stmt_store_result($job_stmt);
                if (mysqli_stmt_num_rows($job_stmt) === 0) {
                    $errors[] = "This job reference does not exist. Please choose a reference from the Jobs page.";
                }
            }

            mysqli_stmt_close($job_stmt);
        }
    }

    /* -------------------- INSERT VALID APPLICATION -------------------- */
    if (count($errors) === 0 && !$db_error) {

        // Create the EOI table if it is missing. Its columns match
        // the supplied souqi_db.sql structure.
        $create_sql = "CREATE TABLE IF NOT EXISTS eoi (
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

        if (!mysqli_query($conn, $create_sql)) {
            error_log("Souqi: could not create eoi table: " . mysqli_error($conn));
            $db_error = true;
        } else {
            $skills_text = implode(",", array_unique($skills_list));
            $otherskills_value = ($otherskills === "") ? null : $otherskills;

            $insert_sql = "INSERT INTO eoi
                (ref, firstname, lastname, dob, gender, street, suburb,
                 state, postcode, email, phone, skills, otherskills, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'New')";

            $stmt = mysqli_prepare($conn, $insert_sql);

            if (!$stmt) {
                error_log("Souqi: insert prepare failed: " . mysqli_error($conn));
                $db_error = true;
            } else {
                mysqli_stmt_bind_param(
                    $stmt,
                    "sssssssssssss",
                    $ref, $firstname, $lastname, $dob_mysql, $gender,
                    $street, $suburb, $state, $postcode, $email,
                    $phone, $skills_text, $otherskills_value
                );

                if (mysqli_stmt_execute($stmt) &&
                    mysqli_stmt_affected_rows($stmt) === 1) {
                    $eoi_number = mysqli_insert_id($conn);

                    if ($eoi_number > 0) {
                        // Store only what the confirmation page needs.
                        // The session value is removed on the next GET.
                        $_SESSION["souqi_eoi_result"] = array(
                            "eoi_number" => $eoi_number,
                            "firstname" => $firstname,
                            "ref" => $ref,
                            "email" => $email
                        );

                        mysqli_stmt_close($stmt);
                        mysqli_close($conn);

                        // PRG: refreshing the result page now repeats GET,
                        // not the INSERT POST.
                        header("Location: process_eoi.php");
                        exit();
                    } else {
                        $db_error = true;
                    }
                } else {
                    error_log("Souqi: insert failed: " . mysqli_stmt_error($stmt));
                    $db_error = true;
                }

                mysqli_stmt_close($stmt);
            }
        }
    }

    mysqli_close($conn);
}

/* -------------------------------------------------------------
   STEP 4: SHOW THE RESULT OR VALIDATION ERRORS
   The additional result CSS is imported by apply.css, which is
   already linked in header.inc inside the document head.
   ------------------------------------------------------------- */
$page_title = "Application Result | Souqi";
$page_css = "apply.css";
include "header.inc";
?>

<main id="main">
    <section class="page-hero" aria-labelledby="result-title">
        <div class="wrap">
            <?php if ($saved) { ?>
                <p class="kicker">Application received</p>
                <h1 id="result-title">Thank you, <em><?php echo e($firstname); ?>.</em></h1>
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
                    <p class="eoi-number"><?php echo e($eoi_number); ?></p>
                    <p class="result-note">Please keep this number. We reply to every applicant within 10 business days.</p>

                    <dl class="result-summary">
                        <div><dt>Job reference</dt><dd><?php echo e($ref); ?></dd></div>
                        <div><dt>Name</dt><dd><?php echo e($firstname); ?></dd></div>
                        <div><dt>Email</dt><dd><?php echo e($email); ?></dd></div>
                    </dl>

                    <p class="result-actions">
                        <a class="btn" href="index.php">Back to home <span aria-hidden="true">&rarr;</span></a>
                        <a class="btn btn--gold" href="jobs.php">View jobs</a>
                    </p>
                <?php } elseif ($db_error) { ?>
                    <p class="result-lead">Sorry, a problem on our side stopped your application from being saved. Nothing has been submitted.</p>
                    <p class="result-note">Please check that the database is running and try again.</p>
                    <p class="result-actions">
                        <a class="btn" href="apply.php">Back to the application form <span aria-hidden="true">&rarr;</span></a>
                    </p>
                <?php } else { ?>
                    <p class="result-lead">Your application has not been submitted. Please fix the following:</p>
                    <ul class="error-list">
                        <?php foreach ($errors as $error_message) { ?>
                            <li><?php echo e($error_message); ?></li>
                        <?php } ?>
                    </ul>
                    <p class="result-note">Use your browser's Back button to return to the form. Your browser might retain the information you entered.</p>
                    <p class="result-actions">
                        <a class="btn" href="apply.php">Back to the application form <span aria-hidden="true">&rarr;</span></a>
                    </p>
                <?php } ?>
            </div>
        </div>
    </div>
</main>

<?php include "footer.inc"; ?>
