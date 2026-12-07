<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/includes/helpers.php';


$success = $_SESSION['success'] ?? false;
$sent = $_SESSION['sent'] ?? false;

$errors = $_SESSION['form_errors'] ?? [];
$submittedInputs = $_SESSION['form_inputs'] ?? [];

if($errors) {
    prettyDump($errors);
}
prettyDump($submittedInputs);

// free session variables afterwards
$_SESSION['form_inputs'] = [];
$_SESSION['form_errors'] = [];

/*// erase submitted inputs if sent
if($success) {
    $submittedInputs = [];
}*/
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/grid.css" rel="stylesheet" type="text/css">
    <link href="css/main.css" rel="stylesheet" type="text/css">
    <title>JAKE RUSSELL - Landing#3</title>
</head>
    <body>
       <h1 class="hidden">Jacob Russell's Portfolio</h1>


        <main>
            <section id="hero" class="main-sect pad-sect underlay">
                <h2 class="hidden">Greetings <span>It's Jacob Russell</span></h2>
                <div class="wrapper grid-con">
                    <div class="title-3 col-span-full m-col-start-5"></div>

                    <p class="col-span-4 m-col-start-1 m-col-end-5 text-n text-w">Front-end developer who grinds against the grid.<br>I have made it my life purpose to challenge everything simple.</p>                    
                    <p class="col-span-full m-col-start-7 m-col-end-13 text-sb p-right">but the GRID I fight is not the CSS grid!</p>

                    <a class="btn-orange cta col-start-1 col-end-3 m-col-start-3 m-col-end-6" tabindex="1">CURIOUS?</a>
                </div>

            </section>

            <div class="overlay">
                <section class="pad-sect">
                    <h2 class="hidden">Project-showcase</h2>

                    <div id="sites-title" class="main-sect">
                        <div class="rift-3"></div>

                        <p class="title z-top">My Sites <span>featuring what I worked on</span></p>
                    </div>
                    

                    <div id="sites-gallery" class="z-top">
                        <figure class="fig-proj ratio-w-sect">
                            <div class="fig-img">
                                <img src="images/squeezit-proj-poster.jpg" alt="Project Thumnail">
                            </div>
                            <figcaption>
                                <h3 class="pointer fig-title">Squeezit Street Juice</h3>
                                <p class="fig-desc text-i text-lt">Get ready; prepare yourself, you and all your company gathered around you; you will be their guard. After a long time you will be summoned. In the latter years you will enter a land that has recovered from war</p>
                                <a href="#" class="cta btn-blue" tabindex="1">See it</a>                                
                            </figcaption>
                        </figure>


                    </div>     
                    
                    
                </section>



            </div>

            <div id="contact me" class="underlay pad-sect">
                <form action="includes/scripts/process_messages.php" method="POST" class="grid-con">
                    <h2 class="col-span-full"><span>Contact me</span></h2>
                        <div class="col-span-4 m-col-span-6">
                            <label for="fname" class="">First Name</label>
                            <?php showErrorMessage('fname')?>
                            <input id="fname" name="fname" maxlength="120" type="text" autocomplete="on" value="<?php showLastInput('fname') ?>">
                        </div>
                        <div class="col-span-4 m-col-span-6">
                            <label for="lname" class="">Last Name</label>
                            <?php showErrorMessage('lname')?>
                            <input id="lname" name="lname" maxlength="120" type="text" autocomplete="on" value="<?php showLastInput('lname') ?>">
                        </div>

                        <div class="col-span-4 m-col-span-6">
                            <label for="email" class="">Email</label>
                            <?php showErrorMessage('email')?>
                            <input id="email" name="email" type="email" autocomplete="on" placeholder="name@email.com" value="<?php showLastInput('email') ?>">
                        </div>

                        <div class="col-span-4 m-col-span-6">
                            <label for="phone" class="">Phone number</label>
                            <?php showErrorMessage('phone')?>
                            <input id="phone" name="phone" minlength="8" maxlength="12" type="tel" autocomplete="on" placeholder="+0123456789" value="<?php showLastInput('phone') ?>">
                        </div>

                        <div class="col-span-4 m-col-span-6">
                            <label for="address" class="">Address</label>
                            <?php showErrorMessage('address')?>
                            <input id="address" name="address" maxlength="400" type="text" autocomplete="on" value="<?php showLastInput('address') ?>">
                        </div>

                        <div class="col-span-4 m-col-span-6">
                            <label for="occupation" class="">Company/Institute</label>
                            <?php showErrorMessage('occupation')?>
                            <input id="occupation" name="occupation" maxlength="120" type="text" autocomplete="on" value="<?php showLastInput('occupation') ?>">
                        </div>

                        <div class="col-span-full m-col-span-8">
                            <label for="comment">Your comment</label>
                            <?php showErrorMessage('comment')?>
                            <textarea id="comment" name="comment" maxlength="550"><?php showLastInput('comment') ?></textarea>
                        </div>

                        <button class="col-span-full" type="submit">SUBMIT</button>
                </form>
            </div>
        </main>

    </body>

    <script src="js/main.js"></script>
</html>
