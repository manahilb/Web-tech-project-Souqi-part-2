<?php
/*
filename: jobs.php
authors: Minna Albadri (original Part 1 jobs page design and fold-out sections),
         Hussien Nafee (Part 2 database, search, team filter and salary sort)
created: 21/10/2026
last modified: 11/12/2026
description: Jobs page. Gets the jobs from the jobs table, lets the user search,
             filter by team and sort by salary, and links to apply.php with the
             job reference filled in. Styles: styles/styles.css and styles/jobs.css
*/

require_once("settings.php");

$keyword = "";
$team = "";
$sort = "";

// Get the search keyword
if (isset($_GET["keyword"]) && is_string($_GET["keyword"])) {
    $keyword = trim($_GET["keyword"]);
}

// Get the selected department
if (isset($_GET["team"]) && is_string($_GET["team"])) {
    $team = $_GET["team"];
}

// Get the selected sorting option
if (isset($_GET["sort"]) && is_string($_GET["sort"])) {
    $sort = $_GET["sort"];
}

// Choose the sorting order
$order = "title ASC";

if ($sort == "high") {
    $order = "salary_max DESC";
} elseif ($sort == "low") {
    $order = "salary_min ASC";
}

// Retrieve all departments
$teams = mysqli_query($conn,
    "SELECT DISTINCT team FROM jobs ORDER BY team");

// Search for matching jobs
$search = "%" . $keyword . "%";

$sql = "SELECT * FROM jobs
        WHERE (title LIKE ?
        OR team LIKE ?
        OR description LIKE ?
        OR essential LIKE ?
        OR preferable LIKE ?
        OR ref LIKE ?
        OR responsibilities LIKE ?)
        AND (? = '' OR team = ?)
        ORDER BY " . $order;

$stmt = mysqli_prepare($conn, $sql);
$result = false;

// only run the search if the query was prepared ok
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssssssss",
        $search, $search, $search,
        $search, $search, $search,
        $search, $team, $team);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
}

// if the query failed, show no jobs instead of an error
$jobs = array();
if ($result) {
    $jobs = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

if ($stmt) {
    mysqli_stmt_close($stmt);
}
?>

<?php
// Original design: Minna Albadri
// Part 2 development: Hussien Nafee

$page_title = "Jobs | Souqi";
$page_css = "jobs.css";

include("header.inc");?>

  <main id="main" class="jobs-plain">
    <section class="page-hero" aria-labelledby="jobs-title">
      <div class="wrap">
        <p class="kicker">Careers at Souqi</p>
        <h1 id="jobs-title">Current job <em>openings.</em></h1>
        <p class="jobs-intro">Good ideas deserve good people. Join our Doha-based team and help shape how Qatar discovers, shops and connects online. Browse our current vacancies below, then apply with the job reference number.</p>
      </div>
    </section>

    <section class="jobs-top" aria-label="Open roles at a glance">
      <div class="wrap">
        <form class="job-search" action="search.php" method="get">
          <label for="keyword">Search jobs:</label>
          <input type="text" id="keyword" name="keyword" placeholder="Enter a job title or skill" value="<?php echo htmlspecialchars($keyword); ?>"> 

          <label for="team">Team:</label>
          <select id="team" name="team">
            <option value="">All teams</option>
            <?php while ($teams && $row = mysqli_fetch_assoc($teams)) { ?>
              <option value="<?php echo htmlspecialchars($row["team"]); ?>"
                <?php if ($row["team"] == $team) echo "selected"; ?>>
                <?php echo htmlspecialchars($row["team"]); ?>
              </option>
            <?php } ?>
          </select>

          <label for="sort">Sort by:</label>
          <select id="sort" name="sort">
            <option value="">Job title (A to Z)</option>
            <option value="high" <?php if ($sort == "high") echo "selected"; ?>>Highest salary</option>
            <option value="low" <?php if ($sort == "low") echo "selected"; ?>>Lowest salary</option>
          </select>

          <button type="submit">Search</button>
          <a href="jobs.php">Show all jobs</a>  
        </form> 
        <p>
          <?php
          if (count($jobs) == 1) {
              echo "1 matching job found.";
          } else {
              echo count($jobs) . " matching jobs found.";
          }
          ?>
        </p>
        <div class="table-scroll"><table class="jobs-table">
          <caption>Open roles at a glance</caption>
          <thead><tr><th scope="col">Role</th><th scope="col">Team</th><th scope="col">Ref</th><th scope="col">Salary (per month)</th></tr></thead>
          <tbody>
            <?php if (count($jobs) == 0) { ?>
              <tr><td colspan="4">No matching jobs found.</td></tr>
            <?php } ?>
            
            <?php foreach ($jobs as $index => $job) { ?>
                <tr>
                    <th scope="row">
                      <a href="#job<?php echo $index + 1; ?>">
                      <?php echo htmlspecialchars($job["title"]); ?>
                      </a>
                    </th>
                    <td><?php echo htmlspecialchars($job["team"]); ?></td>
                    <td>
                      <span class="ref">
                      <?php echo htmlspecialchars($job["ref"]); ?>
                      </span>
                    </td>
                    <td><?php echo htmlspecialchars($job["salary_details"]); ?></td>
                </tr>
            <?php } ?>
        </tbody>
        </table></div>
      </div>
    </section>

    <section class="jobs-list" aria-label="Position descriptions">
      <div class="wrap">
    <?php foreach ($jobs as $index => $job) { ?>

        <article class="opening" id="job<?php echo $index + 1; ?>"
          aria-labelledby="job<?php echo $index + 1; ?>-title">

          <p class="opening__cat">
            <?php echo htmlspecialchars($job["team"]); ?>
          </p>

          <h2 id="job<?php echo $index + 1; ?>-title">
            <?php echo htmlspecialchars($job["title"]); ?>
          </h2>

          <p class="opening__lead">
            <?php echo htmlspecialchars($job["description"]); ?>
          </p>

          <dl class="opening__facts">

            <div>
              <dt>Reference number</dt>
              <dd>
                <span class="ref-number">
                    <?php echo htmlspecialchars($job["ref"]); ?>
                </span>
              </dd>
            </div>

            <div>
             <dt>Salary</dt>
             <dd><?php echo htmlspecialchars($job["salary_details"]); ?></dd>
            </div>

            <div>
              <dt>Reports to</dt>
              <dd><?php echo htmlspecialchars($job["reports_to"]); ?></dd>
            </div>

            <div>
              <dt>Closing date</dt>
              <dd><?php echo date("j F Y", strtotime($job["closing_date"])); ?></dd>
            </div>

            <div>
             <dt>Location and type</dt>
             <dd><?php echo htmlspecialchars($job["location_type"]); ?></dd>
            </div>

          </dl>

          <!-- fold-out sections: click a heading to show or hide the list (HTML only, no JavaScript) -->
          <div class="opening__cols">

          <details>
            <summary><h3>Key responsibilities</h3></summary>

            <ul>
                <?php foreach (explode("\n", $job["responsibilities"]) as $item) { ?>
                    <li><?php echo htmlspecialchars($item); ?></li>
                <?php } ?>
            </ul>
          </details>

          <details>
            <summary><h3>Requirements</h3></summary>

            <h4>Essential</h4>

            <ul>
                <?php foreach (explode("\n", $job["essential"]) as $item) { ?>
                    <li><?php echo htmlspecialchars($item); ?></li>
                <?php } ?>
            </ul>

            <h4>Preferable</h4>

            <ul>
                <?php foreach (explode("\n", $job["preferable"]) as $item) { ?>
                    <li><?php echo htmlspecialchars($item); ?></li>
                <?php } ?>
            </ul>
          </details>

        </div>

        <p>
          <a class="btn btn--gold" 
           href="apply.php?ref=<?php echo urlencode($job["ref"]); ?>">
            Apply for this role
          </a>
        </p>

        </article>

      <?php } ?>

    
      </div>
    </section>

    <section class="package" aria-labelledby="package-title">
      <div class="wrap package__grid">
         <h2 id="package-title">What every role includes</h2>
        <!-- aside with the inclusive employment statement. it goes before the list
             so it floats on the right next to it -->
        <aside class="jobs-aside" aria-labelledby="inclusive-title">
          <h3 id="inclusive-title">Inclusive employment</h3>
          <p>Souqi welcomes applicants of every background, nationality, gender and age. Our customers come from many communities, and a team that reflects them helps us build an online store that works for everyone.</p>
          <p>We provide adjustments for applicants with disability. Tell us what support you need when you apply.</p>
        </aside>
        <ul>
          <li>Tax-free salary paid monthly in Qatari riyals (QAR)</li>
          <li>Housing and transport allowance</li>
          <li>Annual return flight home and end-of-service gratuity</li>
          <li>Hybrid work: four days in our Doha office</li>
          <li>Staff discount on Souqi orders</li>   
          </ul>
        </div>
    </section>

    <section id="howto" class="howto-plain" aria-labelledby="howto-title">
      <div class="wrap">
        <h2 id="howto-title">How to apply</h2>
        <ol>
          <li>Choose your preferred job from the available positions.</li>
           <li>Click Apply for this role to automatically fill your job reference number.</li>
          <li>Fill in your details and select your skills.</li>
          <li>Submit your application. We reply within 10 business days.</li>
        </ol>
        <!-- inline CSS example: makes this sentence italic -->
        <p style="font-style: italic;">Explore the available opportunities listed above.</p>
        <p><a class="btn btn--gold" href="apply.php">Start your application</a></p>
      </div>
    </section>
  </main>

    <?php include("footer.inc"); ?>

<?php
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by the team.
*/
?>
