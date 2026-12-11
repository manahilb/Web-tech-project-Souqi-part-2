<?php
/*
filename: footer.inc
authors: Manahil Baig (first version)
         Mubashir Khan (final version, Manager Login link and company email)
created: 06/12/2026
last modified: 11/12/2026
description: Shared footer included on every page.

Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Mubashir.
*/
?>
<footer class="site-footer">
    <div class="pattern-band" aria-hidden="true"></div>

    <div class="wrap footer-grid">

        <div class="footer-brand">
            <a class="brand brand--light" href="index.php">
                <img class="footer-logo" src="images/logo-mark.png"
                     width="170" height="168" alt="Souqi">
            </a>

            <p>Good things happen when we build together.</p>
        </div>

        <nav class="footer-col" aria-label="Footer navigation">
            <h2>Explore</h2>
            <a href="index.php">Home</a>
            <a href="jobs.php">Jobs</a>
            <a href="about.php">About us</a>
            <a href="apply.php">Apply</a>
            <a href="login.php">Manager Login</a>
        </nav>

        <div class="footer-col">
            <h2>Say hello</h2>

            <a href="mailto:careers@souqi.example">
                careers@souqi.example
            </a>

            <a href="https://souqi.atlassian.net/jira/software/projects/GS/summary"
               target="_blank" rel="noopener noreferrer">
                Jira project
            </a>

            <a href="https://github.com/manahilb/Web-tech-project-Souqi-part-2.git"
               target="_blank" rel="noopener noreferrer">
                GitHub repository
            </a>
        </div>

    </div>

    <div class="wrap footer-bottom">
        <p>&copy; 2026 Souqi. A fictional company created for a university project.</p>
        <p>Claude and ChatGPT were used for coding help, debugging and testing.</p>
        <a href="#top">Back to top &uarr;</a>
    </div>

</footer>
</body>
</html>