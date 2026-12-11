<?php
/*
filename: apply.php
authors: Hussien Nafee (Part 1 apply page and form)
         Mubashir Khan (Part 2 PHP conversion and job reference pre-fill)
created: 21/10/2026
last modified: 11/12/2026
description: Application form. Sends the form to process_eoi.php. Fills in the
             job reference when you come from the Jobs page. Styles:
             styles/apply.css
*/
/*
Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Mubashir.
*/

$page_title = "Apply | Souqi";
$page_css = "apply.css";

include "header.inc";
?>

<main id="main">
    <section class="page-hero" aria-labelledby="apply-title">
        <div class="wrap">
            <p class="kicker hero-in d1">Join Souqi</p>
            <h1 id="apply-title" class="hero-in d2">Apply for a <em>role.</em></h1>
            <p class="jobs-intro hero-in d3" style="max-width: 60ch;">
                Enter the reference number from our
                <a href="jobs.php">jobs page</a>, then fill in your details.
                All fields are required except Other skills.
            </p>
        </div>
    </section>

    <div class="apply-body">
        <div class="wrap">
            <div class="apply-layout">

                <div class="apply-side">
                    <figure class="photo-slot photo-slot--framed">
                        <div class="photo-slot__media">
                            <img src="images/apply-side.jpg"
                                 alt="A man with a backpack walking confidently, with the words Innovation Builds Tomorrow"
                                 width="607" height="337">
                        </div>
                        <figcaption>Your next chapter could start here.</figcaption>
                    </figure>

                    <p class="apply-side__note">
                        We reply to every applicant within 10 business days.
                    </p>
                </div>

                <div class="apply-card">
                    <div class="meter" aria-hidden="true">
                        <span class="meter__label">Your progress</span>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                        <i class="meter__seg"></i>
                    </div>

                    <!-- novalidate disables browser-side validation.
                         process_eoi.php will validate all submitted values. -->
                    <form class="application" action="process_eoi.php" method="post" novalidate>
                        <div class="form-grid">

                            <p>
                                <label for="ref">Job reference number</label>
                                <input type="text" id="ref" name="ref"
                                       title="Enter the 5-character job reference number"
                                       autocomplete="off"
                                       value="<?php
                                           // if we came from the Jobs page, fill in the job reference
                                           if (isset($_GET['ref']) && is_string($_GET['ref'])) {
                                               echo htmlspecialchars($_GET['ref']);
                                           }
                                       ?>">
                            </p>

                            <p>
                                <label for="dob">Date of birth</label>
                                <input type="text" id="dob" name="dob"
                                       placeholder="dd/mm/yyyy"
                                       title="Use the format dd/mm/yyyy"
                                       inputmode="numeric">
                            </p>

                            <p>
                                <label for="firstname">First name</label>
                                <input type="text" id="firstname" name="firstname"
                                       autocomplete="given-name">
                            </p>

                            <p>
                                <label for="lastname">Last name</label>
                                <input type="text" id="lastname" name="lastname"
                                       autocomplete="family-name">
                            </p>

                            <fieldset>
                                <legend>Gender</legend>
                                <label><input type="radio" name="gender" value="female"> Female</label>
                                <label><input type="radio" name="gender" value="male"> Male</label>
                                <label><input type="radio" name="gender" value="other"> Other</label>
                            </fieldset>

                            <p>
                                <label for="street">Street address</label>
                                <input type="text" id="street" name="street"
                                       autocomplete="street-address">
                            </p>

                            <p>
                                <label for="suburb">Suburb/Town</label>
                                <input type="text" id="suburb" name="suburb">
                            </p>

                            <p>
                                <label for="state">State</label>
                                <select id="state" name="state">
                                    <option value="">Select a state</option>
                                    <option value="VIC">VIC</option>
                                    <option value="NSW">NSW</option>
                                    <option value="QLD">QLD</option>
                                    <option value="NT">NT</option>
                                    <option value="WA">WA</option>
                                    <option value="SA">SA</option>
                                    <option value="TAS">TAS</option>
                                    <option value="ACT">ACT</option>
                                </select>
                            </p>

                            <p>
                                <label for="postcode">Postcode</label>
                                <input type="text" id="postcode" name="postcode"
                                       inputmode="numeric">
                            </p>

                            <p>
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email"
                                       autocomplete="email">
                            </p>

                            <p>
                                <label for="phone">Phone number</label>
                                <input type="tel" id="phone" name="phone"
                                       inputmode="tel">
                            </p>
                        </div>

                        <fieldset>
                            <legend>Skills</legend>
                            <p class="field-hint">
                                Select every skill that applies to you, then confirm below.
                            </p>

                            <!-- skills[] allows PHP to receive multiple selected skills. -->
                            <label><input type="checkbox" name="skills[]" value="html"> HTML5</label>
                            <label><input type="checkbox" name="skills[]" value="css"> CSS3</label>
                            <label><input type="checkbox" name="skills[]" value="git"> Git</label>
                            <label><input type="checkbox" name="skills[]" value="figma"> Figma</label>
                            <label><input type="checkbox" name="skills[]" value="accessibility"> Accessibility</label>

                            <label class="declaration">
                                <input type="checkbox" name="declaration" value="confirmed">
                                I have selected every skill that applies to me
                            </label>
                        </fieldset>

                        <p>
                            <label for="otherskills">Other skills</label>
                            <textarea id="otherskills" name="otherskills" rows="4"></textarea>
                        </p>

                        <div class="submit-row">
                            <button type="submit" class="btn">
                                Submit application <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</main>

<?php
include "footer.inc";
?>
