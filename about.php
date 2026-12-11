<?php
/*
filename: about.php
authors: Manahil Baig (Part 1 About page and Part 2 PHP and database)
         Minna Albadri (Part 2 About page styling)
created: 21/10/2026
last modified: 11/12/2026
description: About page. Shows the team members and their contributions from
             the about table. Styles: styles/about.css
*/
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Manahil.
*/

require_once "settings.php";

$page_title = "About Us | Souqi";
$page_css = "about.css";

// Retrieve team members from the database
$sql = "SELECT * FROM about ORDER BY member_id";
$result = mysqli_query($conn, $sql);

include "header.inc";
?>

    <main id="main">
    <section class="page-hero" aria-labelledby="about-heading">
      <div class="wrap page-hero__split">
        <div class="page-hero__text">
        <p class="kicker hero-in d1">The people behind Souqi</p>
        <h1 id="about-heading" class="hero-in d2">About our <em>team.</em></h1>
<p class="jobs-intro hero-in d3">
    We are Group G05, the student team developing SOUQI,
    a fictional online retail platform and recruitment website.
    Our project combines HTML5, CSS3, PHP and MySQL to create
    a dynamic, accessible and database-driven recruitment platform.
</p>
        <!-- Inline CSS example required by the assignment. -->
        <p class="jobs-intro hero-in d4" style="font-weight: bold;">Together, we bring our ideas into one website.</p>
        </div>
        <figure class="photo-slot photo-slot--landscape photo-slot--framed">
          <div class="photo-slot__media"><img src="images/souq-market-hero.png" alt="A lantern-lit souq street lined with rugs and brass lamps" width="692" height="401"></div>
          <figcaption>The souq: where our name comes from.</figcaption>
        </figure>
      </div>
    </section>
    <div class="about-body">
      <div class="wrap">
        <section class="about-sec group-details">
            <h2>Group Details</h2>
            <ul>
                <li>Group: G05
                    <ul>
                        <li>Class day: Tuesday </li>
                        <li>Class time: 10:30 am</li>
                    </ul>
                </li>
                <li>Unit: COS10026 Web Technology</li>
            </ul>
            <figure class="photo-slot photo-slot--landscape photo-slot--framed">
          <div class="photo-slot__media"><img src="images/team-work.jpg" alt="Two group members working together at a laptop, with the words Build Together" width="610" height="342"></div>
          <figcaption>The team planning the Souqi site.</figcaption>
        </figure>
        </section>
       <section class="about-sec team-section">

    <h2>Meet the Team</h2>

    <p>Each member contributed to the design and
       development of the SOUQI website.</p>

    <dl class="team-list">

        <?php
        if ($result && mysqli_num_rows($result) > 0) {

            while ($member = mysqli_fetch_assoc($result)) {
        ?>

            <div class="member">

                <dt>
                    <?php echo htmlspecialchars($member["name"]); ?>

                    <span class="student-id">
                        ID: <?php echo htmlspecialchars($member["student_id"]); ?>
                    </span>
                </dt>

                <dd>
                    <strong>Part 1 Contribution:</strong>
                    <?php echo htmlspecialchars($member["part1_contribution"]); ?>
                </dd>

                <dd>
                    <strong>Part 2 Contribution:</strong>
                    <?php echo htmlspecialchars($member["part2_contribution"]); ?>
                </dd>

            </div>

        <?php
            }

        } else {
            echo "<dd>No team information available.</dd>";
        }
        ?>

    </dl>

</section>
        <section class="about-sec photo-section">
            <h2>Our Group Photo</h2>
            <figure class="photo-frame">
                <img src="images/group-photo.jpg" alt="Members of Group G05 standing together for a group photo" width="1000" height="612">
                <figcaption>Group G05 — the team behind the SOUQI website.</figcaption>
            </figure>
        </section>
        <section class="about-sec facts-section">
            <h2>Fun Facts About Us</h2>
            <div class="table-wrap">
                <table>
                    <caption>Get to know the G05 team</caption>
                    <thead>
                        <tr>
                            <th scope="col">Member</th>
                            <th scope="col">Dream Job</th>
                            <th scope="col">Favorite Snack</th>
                            <th scope="col">Hometown</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><th scope="row">Manahil Baig </th><td>UX/UI Designer</td><td>Cheetos</td><td>Karachi, Pakistan</td></tr>
                        <tr><th scope="row">Hussien Nafee</th><td>Cyber Security Analyst</td><td>Pizza</td><td>Ramallah, Palestine</td></tr>
                        <tr><th scope="row">Mubashir Khan</th><td>Founder</td><td>Cookies</td><td>Mumbai, India</td></tr>
                        <tr><th scope="row">Minna Albadri</th><td>Digital Product Designer</td><td>Burger</td><td>Baghdad, Iraq</td></tr>
                        <tr><th scope="row">Abdulrahman Al Shammari</th><td>NCSA</td><td>Chocolate</td><td>Doha, Qatar</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
      </div>
    </div>
  </main>
  
<?php
include "footer.inc";
?>