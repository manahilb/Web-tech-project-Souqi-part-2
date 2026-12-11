<?php
/*
filename: index.php
authors: Mubashir Khan (Part 1 home page design)
         Hussien Nafee (Part 2 PHP conversion and job list from the database)
created: 21/10/2026
last modified: 11/12/2026
description: Homepage. Shows the open roles and hiring table from the jobs
             table and links to the job search. Styles: styles/styles.css and
             styles/index.css
*/
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Hussien.
*/

$page_title = "Souqi Careers | More than just a job";
$page_css = "index.css";

// get the jobs from the database for the roles list and the table
require_once "settings.php";
$job_result = mysqli_query($conn, "SELECT * FROM jobs ORDER BY title");
$job_list = array();
if ($job_result) {
    $job_list = mysqli_fetch_all($job_result, MYSQLI_ASSOC);
}

include "header.inc";
?>

<main id="main">

    <!-- 1. HERO -->
    <section class="hero" id="home" aria-labelledby="hero-title">
      <div class="hero-stage">
        <div class="hero-photo-wrap"><img class="hero-photo" src="images/souq-market-hero.png" width="692" height="401" alt="A sunlit souq street in the late morning. Shoppers walk between stalls hung with woven rugs, brass lanterns and handmade goods under a canopy of reed shade."></div>
        <div class="hero-lattice" aria-hidden="true"></div>
        <div class="hero-dust" aria-hidden="true"></div>
        <p class="hero-hint hero-in dv9" aria-hidden="true"><span class="hero-hint-dot"></span>Hover the dots to explore the souq</p>
        <ul class="hotspots" aria-label="Details from the photo">
          <li class="hotspot hs-1"><button class="hotspot-btn" type="button" aria-describedby="hs1"><span class="visually-hidden">Brass lanterns</span></button><span class="hotspot-tip" id="hs1" role="tooltip"><strong>Brass lanterns</strong>Hung by hand above every stall.</span></li>
          <li class="hotspot hs-2"><button class="hotspot-btn" type="button" aria-describedby="hs2"><span class="visually-hidden">Woven rugs</span></button><span class="hotspot-tip" id="hs2" role="tooltip"><strong>Woven rugs</strong>Every pattern has a maker behind it.</span></li>
          <li class="hotspot hs-3"><button class="hotspot-btn" type="button" aria-describedby="hs3"><span class="visually-hidden">The street</span></button><span class="hotspot-tip" id="hs3" role="tooltip"><strong>The street</strong>Where shoppers and sellers swap stories.</span></li>
        </ul>
        <div class="wrap">
          <div class="hero-copy">
            <p class="kicker hero-in dv1">Qatar <span aria-hidden="true">&middot;</span> Opportunity <span aria-hidden="true">&middot;</span> Community</p>
            <h1 id="hero-title"><span class="line"><span>Where bold</span></span> <span class="line"><span>ideas meet</span></span> <span class="line"><span><em>brilliant people.</em></span></span></h1>
            <p class="hero-sub hero-in dv75">Real people. Great products.<br>A bigger tomorrow.</p>
            <div class="hero-actions hero-in dv9">
              <a class="btn btn--gold" href="jobs.php">Explore opportunities</a>
              <a class="text-link text-link--light" href="about.php">Get to know us <span aria-hidden="true">&rarr;</span></a>
            </div>
          </div>
        </div>
      </div>
      <div class="hero-dock-wrap">
        <div class="wrap">
          <div class="hero-dock">
            <form class="dock-search" action="search.php" method="get" role="search">
              <label for="search">Find your place at Souqi</label>
              <div class="dock-search-row">
                <input type="search" id="search" name="keyword" placeholder="Search a role or skill, e.g. UX designer">
                <button class="btn btn--gold" type="submit">Search</button>
              </div>
              <p class="dock-chips"><a href="search.php?keyword=Engineering">Engineering</a><a href="search.php?keyword=Designer">Design &amp; UX</a><a href="jobs.php">All roles</a></p>
            </form>
            <dl class="dock-stats">
              <div><dd><span class="dock-num dn-2"></span></dd><dt>Open roles</dt></div>
              <div><dd><span class="dock-num dn-2"></span></dd><dt>Teams</dt></div>
              <div><dd><span class="dock-num dn-10"></span></dd><dt>Days to reply</dt></div>
            </dl>
          </div>
        </div>
      </div>
    </section>

    <!-- Values ticker -->
    <section class="ticker" aria-label="What we care about">
      <div class="ticker-track" id="ticker-track">
        <ul class="ticker-list">
          <li>Real people</li><li>Great products</li><li>A bigger tomorrow</li><li>Stay curious</li><li>Make it useful</li><li>Be a good human</li>
        </ul>
      </div>
    </section>

    <!-- 2. ABOUT -->
    <section class="about" id="about" aria-labelledby="about-title">
      <div class="wrap about-grid">
        <figure class="about-photo">
          <div class="about-img"><img src="images/souq-market-hero.png" width="692" height="401" alt="Close view of rugs, brass pots and lanterns on a souq stall."></div>
          <figcaption>Where we start: the stall, the shopper and the conversation between them.</figcaption>
        </figure>
        <div class="about-copy">
          <p class="kicker">About Souqi</p>
          <h2 id="about-title" style="--d:.1s">Good things start with <em>good people.</em></h2>
          <p class="lead dv2">We&rsquo;re building a more thoughtful way to shop online, bringing people and good finds a little closer together.</p>
          <div class="about-cols dv3">
            <p>In a traditional souq, the seller knows the goods and the shopper knows what they&rsquo;re hoping to find. The best part is the conversation in between. Souqi is our attempt to keep that conversation going on a screen.</p>
            <p>That starts with the team behind it. We like curious minds, honest questions and people who care about getting the small details right.</p>
          </div>
          <a class="text-link" href="about.php">Explore more about us <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </section>

    <!-- 3. VALUES -->
    <section class="values" id="values" aria-labelledby="values-title">
      <div class="pattern-band" aria-hidden="true"></div>
      <div class="wrap">
        <div class="values-head">
          <h2 id="values-title">Bring your ideas.<br><em>Keep your point of view.</em></h2>
          <p>There isn&rsquo;t one kind of person who does great work. We&rsquo;re better because people bring different ways of seeing things.</p>
        </div>
        <div class="values-tabs dv15">
          <fieldset class="vgroup">
            <legend class="visually-hidden">Choose a value to read about it</legend>
            <input class="vradio" type="radio" name="value" id="v1" checked>
            <input class="vradio" type="radio" name="value" id="v2">
            <input class="vradio" type="radio" name="value" id="v3">
            <div class="vtab-list">
              <label class="vtab" for="v1"><span class="v-num">i.</span><span class="vtab-title">Stay curious</span></label>
              <label class="vtab" for="v2"><span class="v-num">ii.</span><span class="vtab-title">Make it useful</span></label>
              <label class="vtab" for="v3"><span class="v-num">iii.</span><span class="vtab-title">Be a good human</span></label>
            </div>
            <div class="vpanels">
              <div class="vpanel">
                <p class="vpanel-statement">Ask the extra question. Try a new route. Be open to changing your mind.</p>
                <p class="vpanel-example"><b>What it looks like</b> A designer sits in on a customer call. An engineer asks the analyst what the numbers don&rsquo;t show.</p>
              </div>
              <div class="vpanel">
                <p class="vpanel-statement">Good ideas matter most when they make something better for someone.</p>
                <p class="vpanel-example"><b>What it looks like</b> We ship the small fix that saves a seller ten minutes before the big feature nobody asked for.</p>
              </div>
              <div class="vpanel">
                <p class="vpanel-statement">Give credit, share what you know, and treat people with care.</p>
                <p class="vpanel-example"><b>What it looks like</b> Reviews are kind and specific. Wins get named. Questions never cost you respect.</p>
              </div>
            </div>
          </fieldset>
        </div>
      </div>
    </section>

    <section class="teams" id="teams" aria-labelledby="teams-title">
      <div class="wrap">
        <div class="teams-head">
          <h2 id="teams-title">Two teams, <em>one market.</em></h2>
          <p>Wherever you fit, you&rsquo;ll be working on the same thing: making online shopping feel more human.</p>
        </div>
        <div class="teams-row">
          <article class="team team--navy dv01">
            <h3>Engineering</h3>
            <p>Front-end and platform work for a fast, accessible storefront.</p>
            <a href="search.php?keyword=Engineering">1 role <span aria-hidden="true">&rarr;</span><span class="visually-hidden"> in Engineering</span></a>
          </article>
          <article class="team team--plum dv02">
            <h3>Design &amp; UX</h3>
            <p>Research, flows and interfaces that make browsing feel natural.</p>
            <a href="search.php?keyword=Designer">1 role <span aria-hidden="true">&rarr;</span><span class="visually-hidden"> in Design and UX</span></a>
          </article>
        </div>
      </div>
    </section>


    <section class="jobs" id="jobs" aria-labelledby="jobs-title">
      <div class="wrap jobs-grid">
        <div class="jobs-side">
          <p class="kicker">Open roles</p>
          <h2 id="jobs-title">Roles we&rsquo;re hiring for.</h2>
          <p><?php echo count($job_list); ?> positions are open in our Doha office. Click a role to see more details.</p>
        </div>
        <div>
          <ul class="home-roles">
            <?php foreach ($job_list as $job) { ?>
            <li>
              <h3><a href="search.php?keyword=<?php echo urlencode($job["ref"]); ?>"><?php echo htmlspecialchars($job["title"]); ?></a></h3>
              <p>Ref <?php echo htmlspecialchars($job["ref"]); ?> &middot; <?php echo htmlspecialchars($job["team"]); ?> &middot; <?php echo htmlspecialchars($job["location_type"]); ?> &middot; QAR <?php echo number_format($job["salary_min"]); ?> to <?php echo number_format($job["salary_max"]); ?> / month</p>
            </li>
            <?php } ?>
          </ul>
          <a class="btn" href="jobs.php">Explore all roles <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </section>


    <section class="apply" id="apply" aria-labelledby="apply-title">
      <div class="wrap apply-intro">
        <p class="kicker">Apply to Souqi</p>
        <h2 id="apply-title">Ready to <em>join us?</em></h2>
        <p>Pick a job reference number, fill in one short form and tell us about your skills. We reply to every applicant within 10 business days.</p>
        <p><a class="btn btn--gold" href="apply.php">Start your application <span aria-hidden="true">&rarr;</span></a></p>
      </div>
    </section>
    <section class="snapshot" id="snapshot" aria-labelledby="snapshot-title">
      <div class="wrap">
        <p class="kicker">At a glance</p>
        <h2 id="snapshot-title">Hiring snapshot</h2>
        <div class="table-wrap">
          <table>
            <caption>Current Souqi job opportunities</caption>
            <thead>
              <tr><th scope="col">Location</th><th scope="col" colspan="2">Open role</th></tr>
            </thead>
            <tbody>
              <?php foreach ($job_list as $number => $job) { ?>
              <tr>
                <?php if ($number == 0) { ?>
                <th scope="row" rowspan="<?php echo count($job_list); ?>">Doha, Qatar (hybrid)</th>
                <?php } ?>
                <td><a href="search.php?keyword=<?php echo urlencode($job["ref"]); ?>"><?php echo htmlspecialchars($job["title"]); ?></a></td>
                <td>Ref <?php echo htmlspecialchars($job["ref"]); ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    
    <section class="ack" id="acknowledgement" aria-labelledby="ack-title">
      <div class="wrap ack-grid">
        <div>
          <p class="kicker">Respecting the place we work</p>
          <h2 id="ack-title">First Nations acknowledgement</h2>
        </div>
        <div class="ack-text">
          <p>We acknowledge the Traditional Custodians of the lands on which we learn, work and create, and pay our respects to Elders past and present. We recognise the continuing connection of Aboriginal and Torres Strait Islander peoples to Country, culture and community.</p>
      
          <p class="ack-why" style="font-size: 0.9rem;"><strong>Why this is here:</strong> A marketplace connects people from different places and backgrounds. This acknowledgement is a reminder to respect the histories, communities and perspectives that shape the places where we live and work.</p>
        </div>
      </div>
    </section>
  </main>

<?php include "footer.inc"; ?>
