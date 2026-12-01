<?php
require_once("settings.php");

$keyword = "";

if (isset($_GET["keyword"]) && is_string($_GET["keyword"])) {
    $keyword = trim($_GET["keyword"]);
}

if ($keyword == "") {
    $sql = "SELECT * FROM jobs";
    $result = mysqli_query($conn, $sql);
} else {
    $search = "%" . $keyword . "%";

    $sql = "SELECT * FROM jobs
            WHERE title LIKE ?
            OR team LIKE ?
            OR description LIKE ?
            OR essential LIKE ?
            OR preferable LIKE ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss",
        $search, $search, $search, $search, $search);

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

$jobs = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<!--
  filename:      jobs.html
  author:        Minna Albadri
  created:       21/10/2026
  last modified: 31/10/2026
  description:   Position descriptions page for Souqi, an online retail platform
                 (G05 - E-Commerce & Digital Retail Platform). Lists open roles
                 and links applicants to apply.html. Styles: styles.css and jobs.css
-->
<html lang="en">
<head>
  <meta charset="UTF-8">
  <!-- needed so the page scales properly on phones -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Careers at Souqi. Current vacancies: Front-End Web Developer and UX/UI Designer.">
  <meta name="keywords" content="Souqi, careers, jobs, Doha, Qatar, e-commerce, online retail, front-end developer, UX designer">
  <meta name="author" content="Minna">
  <title>Jobs | Souqi</title>
  <link rel="icon" type="image/png" href="images/favicon.png">

  <!-- styles.css = shared header, nav, hero, footer; jobs.css = this page only -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=DM+Sans:wght@400;500;700&family=Marcellus&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles/styles.css">
  <link rel="stylesheet" href="styles/jobs.css">

  <!-- embedded CSS for the reference number boxes, only used on this page -->
  <style>
    .ref-number {
      font-family: "Courier New", Courier, monospace;
      font-weight: bold;
      background-color: #E9D9B8;
      color: #1F3A5F;
      padding: 2px 8px;
      border: 1px solid #B08A3C;
      border-radius: 3px;
    }
  </style>
</head>

<body id="top" class="no-motion">
    <a class="skip-link" href="#main">Skip to main content</a>

  <?php include("header.inc"); ?>

  <main id="main" class="jobs-plain">
    <section class="page-hero" aria-labelledby="jobs-title">
      <div class="wrap">
        <p class="kicker">Careers at Souqi</p>
        <h1 id="jobs-title">Current job <em>openings.</em></h1>
        <p class="jobs-intro">Good ideas deserve good people. Join our Doha-based team and help shape how Qatar discovers, shops and connects online. We have two open roles, both full-time and hybrid.</p>
      </div>
    </section>

    <section class="jobs-top" aria-label="Open roles at a glance">
      <div class="wrap">
        <form class="job-search" action="search.php" method="get">
          <label for="keyword">Search jobs:</label>
          <input type="text" id="keyword" name="keyword" placeholder="Enter a job title or skill" value="<?php echo htmlspecialchars($keyword); ?>"> 
          <button type="submit">Search</button>
          <a href="jobs.php">Show all jobs</a>  
        </form> 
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
             <dt>Location and type</dt>
             <dd><?php echo htmlspecialchars($job["location_type"]); ?></dd>
            </div>

          </dl>

          <div class="opening__cols">

          <div>
            <h3>Key responsibilities</h3>

            <ul>
                <?php foreach (explode("\n", $job["responsibilities"]) as $item) { ?>
                    <li><?php echo htmlspecialchars($item); ?></li>
                <?php } ?>
            </ul>
          </div>

          <div>
            <h3>Requirements</h3>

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
          </div>

        </div>

        <p>
          <a class="btn btn--gold" href="apply.php">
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
          <li>Note the reference number of the job you want.</li>
          <li>Go to the <a href="apply.php">application form</a> and enter that reference number.</li>
          <li>Fill in your details and select your skills.</li>
          <li>Submit your application. We reply to every applicant within 10 business days.</li>
        </ol>
        <!-- inline CSS to make the closing date italic -->
        <p style="font-style: italic;">Applications for both roles close on 30 November 2026.</p>
        <p><a class="btn btn--gold" href="apply.php">Start your application</a></p>
      </div>
    </section>
  </main>

    <?php include("footer.inc"); ?>

</body>
</html>

