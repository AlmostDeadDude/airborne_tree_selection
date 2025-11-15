<?php
$demo_mode = true;
$Campaign_id = $_GET["campaign"] ?? "demo_campaign";
$Worker_id = $_GET["worker"] ?? "demo_worker";
$Rand_key = $_GET["rand_key"] ?? "demo_key";
$number_of_imgs = 20;
$number_of_jobs = 5;
$My_secret_key = "2a0f6d1b74e582f9ee21c8e899bb014163431b1491255737db06bb587703cfcf";
// string we will hash to produce VCODE
$String_final = $Campaign_id . $Worker_id . $Rand_key . $My_secret_key;
$vcode_for_proof = "mw-" . hash("sha256", $String_final);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/w3.css">
    <link rel="stylesheet" href="./css/w3-theme-black.css">
    <link rel="stylesheet" href="./css/custom.css">
    <link rel="stylesheet" href="./css/introjs.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://kit.fontawesome.com/d6065b6a9b.js" crossorigin="anonymous"></script>
    <title>Tree labeling</title>
    <link rel="icon" type="image/x-icon" href="./res/favicon.ico">
</head>

<body>
    <div id="error" style="display:none;">
        <h1>⚠️</h1>
        <h1>This campaign is not available for <span id="error_text">mobile (smartphone)</span> users.</h1>
    </div>
    <div id="no_error" style="height: 100%">
        <!-- NAVIGATION -->
        <div class=" w3-top" style="z-index:30; position: absolute;">
            <div class="w3-bar w3-theme w3-top w3-left-align w3-large" style="position: absolute;">
                <!-- <a class="w3-bar-item w3-button w3-right w3-hide-large w3-hover-white w3-large w3-theme-l1"
                href="javascript:void(0)" onclick="w3_open()"><i class="fa fa-bars"></i></a> -->
                <a id="top_1" class="w3-bar-item w3-button w3-theme-l3">Introduction</a>
                <a id="top_2" class="w3-bar-item" style="cursor:not-allowed">Labeling</a>
                <a target="_blank" href="./contact.php" class="w3-bar-item w3-button w3-hover-white">Contact</a>
                <a target="_blank" href="./about.html" class="w3-bar-item w3-button w3-hover-white">About</a>
            </div>
        </div>

        <!-- SIDEBAR -->
        <nav class="w3-sidebar w3-bar-block w3-collapse w3-large w3-theme-l5 w3-animate-left" id="sidebar" style="display:none; z-index:1">
            <a href="javascript:void(0)" onclick="w3_close()" class="w3-right w3-xlarge w3-padding-large w3-hover-black w3-hide-large" title="Close Menu">
                <i class="fa fa-remove"></i>
            </a>
            <a id="step_1" style="cursor:not-allowed" class="w3-bar-item w3-button w3-theme-l4">
                &#10145; General information
            </a>
            <a id="step_2" style="cursor:not-allowed" class="w3-bar-item w3-button">
                Your task
            </a>
            <a id="step_3" style="cursor:not-allowed" class="w3-bar-item w3-button">
                Critical cases
            </a>
            <a id="step_4" style="cursor:not-allowed" class="w3-bar-item w3-button">
                Payment
            </a>
        </nav>

        <!-- OVERLAY EFFECT -->
        <div class="w3-overlay w3-hide-large" onclick="w3_close()" style="cursor:pointer" title="close side menu" id="myOverlay"></div>

        <!-- MAIN - SHIFTED TO THE RIGHT BY 250 PX IF SIDEBAR IS VISIBLE -->
        <div class="w3-main full-height-flex" style="margin-left:0px; align-items:unset;">
            <div class="w3-row w3-padding-64" id="pg_1_1">
                <!-- <div class="w3-twothird w3-container"> -->
                <div class=" w3-container">
                    <a id="info"></a>
                    <h1 class="w3-text-teal">General information</h1>
                    <div class="w3-panel w3-pale-yellow w3-leftbar w3-border-amber">
                        <p>
                            <strong>Demo mode:</strong> This preserved interface now runs without the research backend.
                            When it was live, it distributed new tiles to crowd workers, tracked polygon quality and
                            generated proof codes for crowdsourcing platform payouts. The portfolio demo simply selects a random
                            job on your device, ignores every submission and keeps personal data out of the browser.
                        </p>
                    </div>
                    <p>
                        Welcome to this task!
                        <br>
                        <br>
                        Please <b>read the following instructions carefully</b> to optimize your experience and <b>payment</b>. Reading and following the guidelines is mandatory and included in the estimated microWorker's time to finish (TTF) value.
                        <br>
                        <br>
                        The campaign includes the following steps:
                    </p>
                    <ul>
                        <li>Introduction</li>
                        <li>Labeling</li>
                        <ul>
                            <li>Disclaimer</li>
                            <li>Preparatory task</li>
                            <li>Main task</li>
                            <li>Voluntary survey</li>
                        </ul>
                    </ul>
                    <p>
                        Before starting the main task, you must complete a brief <b>preparatory test</b> that is also included in the TTF.
                        <br>
                        <br>
                        Press the "Next" button to continue.
                    </p>
                </div>
                <!-- <div class="w3-third w3-container">   bilder wenn nötig
                <p class="w3-border w3-padding-large w3-padding-32 w3-center">bild1</p>
                <p class="w3-border w3-padding-large w3-padding-64 w3-center">bild2</p>
            </div> -->
            </div>

            <div class="w3-row w3-padding-64" id="pg_1_2" style="display:none;">
                <div class=" w3-container">
                    <a id="task"></a>
                    <h1 class="w3-text-teal">Task description</h1>
                    <p>
                        Your task is to annotate trees in small parts of aerial imagery using polygons. Please follow these four rules:
                    </p>
                    <ul>
                        <li>Only label the <b>center</b> tree</li>
                        <li>Do not label outside the <b>highlighted area</b> </li>
                        <li>Label each tree <b>precisely</b> using as <b>many points as necessary</b></li>
                        <li>DDo not label shadows or other items not belonging to the tree.</li>
                    </ul>
                    Here are some examples:
                    <br>
                    <div id="visualisations" style="text-align: center;">
                        <div class="visu-example correct">
                            <p style="font-size: xx-large; margin: 10px;">Correct✔️</p>
                            <img src="./res/examples/1.png">
                            <div>
                                <ul style="text-align: left;">
                                    <li>Central tree labeled</li>
                                    <li>No label points outside the highlighted area</li>
                                    <li>Very precise selection</li>
                                    <li>No shadows etc. labeled</li>
                                </ul>
                            </div>
                        </div>
                        <div class="visu-example incorrect">
                            <p style="font-size: xx-large; margin: 10px;">Incorrect❌</p>
                            <img src="./res/examples/2.png">
                            <div>
                                <ul style="text-align: left;">
                                    <li>Only central tree labeled</li>
                                    <li>No label points outside the highlighted area</li>
                                    <li>Very precise selection</li>
                                    <li>No shadows etc. labeled</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="w3-third w3-container">
                <p class="w3-border w3-padding-large w3-padding-32 w3-center">bild3</p>
                <p class="w3-border w3-padding-large w3-padding-64 w3-center">bild4</p>
            </div> -->
            </div>

            <div class="w3-row w3-padding-64" id="pg_1_3" style="display:none;">
                <div class=" w3-container">
                    <a id="cc"></a>
                    <h1 class="w3-text-teal">Handling of critical cases</h1>
                    <p>
                        In cases where the rules cannot be strictly followed, please follow them <b>as closely as possible</b>, even in critical cases. Please note that edge cases will be <b>manually reviewed</b>. If you encounter an issue not listed, please <b>contact us</b> through the "Contact" page.
                    </p>
                    <br>
                    <a id="pay"></a>
                    <h1 class="w3-text-teal">Payment</h1>
                    <p>
                        You will be paid per task</b>, as described on crowdsourcing platform. Your work will be subject to random automatic background checks during the task. Failing these checks or the preparatory test will result in <b>disqualification from payment</b>.
                        <br> <br>
                        If you feel that your disqualification was unjustified, please contact us.
                    </p>
                </div>
                <!-- <div class="w3-third w3-container">
                <p class="w3-border w3-padding-large w3-padding-32 w3-center">bild5</p>
                <p class="w3-border w3-padding-large w3-padding-64 w3-center">bild6</p>
            </div> -->
            </div>

            <div class="w3-row w3-padding-64" id="pg_1_4" style="display:none;">
                <div class=" w3-container">
                    <a id="pay"></a>
                    <h1 class="w3-text-teal">Payment</h1>
                    <p>-
                    </p>
                </div>
                <!-- <div class="w3-third w3-container">
                <p class="w3-border w3-padding-large w3-padding-32 w3-center">bild7</p>
                <p class="w3-border w3-padding-large w3-padding-64 w3-center">bild8</p>
            </div> -->
            </div>

            <!-- PAGE 2 STARTS HERE -->
            <div class="w3-row w3-padding-64" id="pg_2_1" style="display:none;">
                <div class="w3-container">
                    <a id="disclaimer"></a>
                    <h1 class="w3-text-teal">Disclaimer</h1>
                    <div style="display: flex; flex-direction: row; align-items: center;">
                        <input type="checkbox" id="cb_disclaimer" style="margin-right: 15px; cursor:pointer; width: 25px; height: 25px;">
                        <p>
                            I hereby confirm that I have read and understood the introduction and will follow the rules provided
                            in the section "Your task".
                        </p>
                    </div>
                    <p>
                        <small>If you want to read the introduction again, you can go back <a style="color: blue; cursor:pointer;" onclick="redirect_start()">here</a>.</small>
                    </p>
                    <p id="not_accepted" style="display:none; font-weight: bold; color:red;">
                        Please accept the disclaimer to be able to start with your task.
                    </p>

                </div>
            </div>

            <!-- PREP TASK STARTS HERE -->
            <div class="w3-row w3-padding-64" id="pg_2_2" style="display:none;">
                <div class="w3-container">
                    <a id="task_0"></a>
                    <h1 class="w3-text-teal">Preparatory task</h1>
                    <p>
                        Please read and understand the controls described below, and then label all completely visible trees as precisely as possible. Click the "<i class="fa fa-check" aria-hidden="true"></i>" button to submit your results when finished. If the results are correct, you can begin the main task.
                    </p>
                    <hr>
                    <div class="collapsible_wrapper">
                        <div class="collapsible_similar">
                            <h3 class="w3-text-teal">Controls</h3>
                        </div>
                        <div class="content_similar">
                            <!--
                        <table style="text-align:center"
                            data-title="Controls"
                            data-intro="Remember the controls: <ul><li>place</li><li>move</li> <li>resize</li><li> delete</li></ul>"
                            data-step=3
                            >     -->
                            <!-- <table style="text-align:center" >
                            <tr>
                            <td>
                                <b>Place a circle</b>

                            </td>
                            <td>
                                <b>Move a circle</b>
                            </td>

                            </tr>
                            <tr>
                                <td data-title="Controls (1/4)"
                                    data-intro="Click the green circle button, hold your mouse and drag a circle anywhere on the map."
                                    data-step=3>
                                    <img src="./res/gifs/gif_draw.gif" alt="gif_draw" width="400" />
                                </td>
                                <td data-title="Controls (2/4)"
                                    data-intro="Click in the center of a circle to enable drag & drop." data-step=4><img
                                        src="./res/gifs/gif_move.gif" alt="gif_move" width="400" /> </td>

                            </tr>
                            <tr>
                                <td>
                                    <ul>
                                        <li>Click the green circle button in the top right corner</li>
                                        <li>Hold and move your mouse to the position you want to place the circle</li>
                                        <li>Release your mouse button to confirm the position of the circle</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Click on the circle you want to move</li>
                                        <li>Hold and move your mouse to the new position you want your circle to be placed at</li>
                                        <li>Release the mouse button to confirm the new position of the circle</li>
                                    </ul>
                                </td>

                            </tr>
                            <tr>
                                <td>
                                    <b>Resize a circle</b>
                                </td>
                                <td>
                                    <b>Delete a circle</b>
                                </td>
                            </tr>
                            <tr>
                                <td data-title="Controls (3/4)" data-intro="Click on the edge of a circle to resize it."
                                    data-step=5><img src="./res/gifs/gif_resize.gif" alt="gif_resize" width="400" /> </td>
                                <td data-title="Controls (4/4)"
                                    data-intro="Click the delete button and then on a circle to delete it." data-step=6><img
                                        src="./res/gifs/gif_delete.gif" alt="gif_delete" width="400" /> </td>
                            </tr>
                            <tr>
                                <td>
                                    <ul>
                                        <li>Click on the edge of the circle you want to resize</li>
                                        <li>Hold and move your mouse to adjust the radius</li>
                                        <li>Release the mouse button to confirm the new radius of the circle</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Click the green trash bin in the top right corner</li>
                                        <li>Hover over the circle you want to delete</li>
                                        <li>Click to delete the highlighted circle</li>
                                    </ul>
                                </td>
                            </tr>
                        </table> -->
                            <ul>
                                <li>Use the top button to undo your last action</li>
                                <li>Use the delete button to delete everything</li>
                                <li id="polygon_closing_instructions">Double-click to finish your polygon</li>
                            </ul>
                        </div>
                    </div>
                    <hr>
                    <div class="collapsible_similar" style="width: 100%; max-width: 833px;">
                        <h3 class="w3-text-teal"><span class="mobile-only">Preview and</span> Workspace</h3>
                    </div>
                    <!-- <div style="background-color: #f1f1f1; z-index:0"> -->
                    <br>
                    <!-- firstwrapper contains the interactive canvas and is shown in both mobile and desktop versions -->
                    <div id="sw1" class="supawrappah">
                        <div class="x" data-title="Closing editor" data-intro="Click to exit the editor. Your work will be saved and you can return later." data-step=7>
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </div>
                        <div id="btn_prep_done" class="submit" onclick="check_reference()" data-title="Done?" data-intro="Once you have finished, press this button to proceed." data-step=8>
                            <i class="fa fa-check" aria-hidden="true"></i>
                        </div>
                        <div class="wrapper">
                            <canvas class="canvas_large" id="canvas_back" width="833" height="833" style="z-index: -1">
                            </canvas>
                            <canvas class="canvas_large" id="canvas_user" width="833" height="833" style="z-index: 0;" data-title="Workspace" data-intro="Use the interactive window to annotate." data-step=1>
                            </canvas>
                            <canvas class="canvas_small" id="canvas_controls" width="0" height="0" style="z-index: -1; cursor:pointer" data-title="Controls" data-intro="Undo or delete annotations with buttons." data-step=2>
                            </canvas>
                        </div>
                        <br>
                        <!-- second wrapper is uninteractive has the same content as first but is only shown for mobile (=smaller screens). In that case user is supposed to interact with the first one but sees the changes in the second one, under it or next to it, depending on device orientation. That way it is easier to precisely select the points (mostly for mobile users and tap events) -->
                        <div class="wrapper mobile-only">
                            <canvas class="canvas_large" id="canvas_back_2" width="833" height="833" style="z-index: -1">
                            </canvas>
                            <canvas class="canvas_large" id="canvas_user_2" width="833" height="833" style="z-index: 0;" data-title="Preview" data-intro="A non-interactive preview window duplicates interactive window changes for small screens. Use interactive element for actions." data-step=3>
                            </canvas>
                            <p class="zoomTitle">
                                🔍Zoom
                            </p>
                        </div>
                        <div class="popup" id="feedback_prep"></div>
                    </div>
                    <br>
                    <!-- <p>-> check results, compare with GT (approx. number of polygons (might be problematic), approx.
                    position of polygons)</p> -->

                    <!-- </div> -->
                </div>
            </div>

            <!-- MAIN TASK STARTS HERE -->
            <div class="w3-row w3-padding-64" id="pg_2_3" style="display:none;">
                <div class="w3-container">
                    <a id="task_1"></a>
                    <div class="collapsible_wrapper" style="display: none;">
                        <button type="button" class="c_collapsible w3-text-teal">
                            <h1 style="margin:0;">Controls</h1>
                            <small>(click to toggle)</small>
                        </button>
                        <div class="c_content">
                            <!--
                        <table style="text-align:center">
                            <tr>
                                <td>
                                    <b>Place a circle</b>

                                </td>
                                <td>
                                    <b>Move a circle</b>
                                </td>

                            </tr>
                            <tr>
                                <td><img src="./res/gifs/gif_draw.gif" alt="gif_draw" width="400" /> </td>
                                <td><img src="./res/gifs/gif_move.gif" alt="gif_move" width="400" /> </td>

                            </tr>
                            <tr>
                                <td>
                                    <ul>
                                        <li>Click the green circle button in the top right corner</li>
                                        <li>Move your mouse to the position you want to place the circle</li>
                                        <li>Click again to confirm the position of the circle</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Click on the circle you want to move</li>
                                        <li>Move your mouse to the new position you want your circle to be placed at</li>
                                        <li>Click again to confirm the new position of the circle</li>
                                    </ul>
                                </td>

                            </tr>
                            <tr>
                                <td>
                                    <b>Resize a circle</b>
                                </td>
                                <td>
                                    <b>Delete a circle</b>
                                </td>
                            </tr>
                            <tr>
                                <td><img src="./res/gifs/gif_resize.gif" alt="gif_resize" width="400" /> </td>
                                <td><img src="./res/gifs/gif_delete.gif" alt="gif_delete" width="400" /> </td>
                            </tr>
                            <tr>
                                <td>
                                    <ul>
                                        <li>Click on the edge of the circle you want to resize</li>
                                        <li>Move your mouse to adjust the radius</li>
                                        <li>Click again to confirm the new radius of the circle</li>
                                    </ul>
                                </td>
                                <td>
                                    <ul>
                                        <li>Click the green trash bin in the top right corner</li>
                                        <li>Hover over the circle you want to delete</li>
                                        <li>Click to delete the highlighted circle</li>
                                    </ul>
                                </td>
                            </tr>
                        </table> -->
                            <ul>
                                <li>Use the top button to undo your last action</li>
                                <li>Use the delete button to delete everything</li>
                                <li>Double-click to finish your polygon</li>
                            </ul>
                        </div>
                    </div>
                    <hr style="display: none;">
                    <div class="collapsible_similar" style="display: none;">
                        <h3 class="w3-text-teal">Main task <span class="mobile-only">preview and</span> workspace</h3>
                    </div>
                    <br style="display: none;">
                    <div id="sw2" class="supawrappah">
                        <div class="x"><i class="fa fa-times" aria-hidden="true"></i></div>
                        <div id="btn_main_done" class="submit" onclick="check_results()"><i class="fa fa-check" aria-hidden="true"></i></div>
                        <div class="wrapper">
                            <canvas class="canvas_large" id="canvas_back_m" width="833" height="833" style="z-index: -1">
                            </canvas>
                            <canvas class="canvas_large" id="canvas_user_m" width="833" height="833" style="z-index: 0;">
                            </canvas>
                            <canvas class="canvas_small" id="canvas_controls_m" width="0" height="0" style="z-index: -1; cursor:pointer">
                            </canvas>
                            </canvas>
                        </div>
                        <br>
                        <div class="wrapper mobile-only">
                            <canvas class="canvas_large" id="canvas_back_m_2" width="833" height="833" style="z-index: -1">
                            </canvas>
                            <canvas class="canvas_large" id="canvas_user_m_2" width="833" height="833" style="z-index: 0;">
                            </canvas>
                            <p class="zoomTitle">
                                🔍Zoom
                            </p>
                        </div>
                        <div class="popup" id="feedback_main"></div>
                    </div>
                </div>
            </div>

            <div class="w3-row w3-padding-64" id="pg_2_4" style="display:none;">
                <div class="w3-twothird w3-container">
                    <a id="survey"></a>
                    <h1 class="w3-text-teal">Voluntary Survey (processed anonymously)</h1>
                    <div class="w3-panel w3-pale-blue w3-leftbar w3-border-blue">
                        <p>
                            This section is shown for completeness. The demo keeps your responses on this page and does
                            not transmit or store them anywhere.
                        </p>
                    </div>
                    <div class="container">
                        <form>
                            <label for="inp_age">Your age</label>
                            <select id="inp_age">
                                <option value="na">Please choose an option</option>
                                <option value="01-19">0 - 19</option>
                                <option value="20-29">20 - 29</option>
                                <option value="30-39">30 - 39</option>
                                <option value="40-49">40 - 49</option>
                                <option value="50-59">50 - 59</option>
                                <option value="60-69">60 - 69</option>
                                <option value="70-79">70 - 79</option>
                                <option value="80-99">80+</option>
                            </select>

                            <label for="inp_origin">Your place of residence</label>
                            <select id="inp_origin">
                                <option value="na">Please choose an option</option>
                                <option value="AF">Africa</option>
                                <option value="AS">Asia</option>
                                <option value="EU">Europe</option>
                                <option value="NA">North America</option>
                                <option value="OC">Oceania</option>
                                <option value="SA">South America</option>
                            </select>

                            <label for="inp_exp">Your overall experience with this campaign (1 = worst, 5 = best)</label>
                            <select id="inp_exp">
                                <option value="na">Please choose an option</option>
                                <option value="1">1 (very bad)</option>
                                <option value="2">2 (bad)</option>
                                <option value="3">3 (neutral)</option>
                                <option value="4">4 (good)</option>
                                <option value="5">5 (very good)</option>
                            </select>

                            <label for="inp_again">Would you participate in similar campaigns?</label>
                            <select id="inp_again" onchange="toggle_participate_again()">
                                <option value="na">Please choose an option</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>

                            <label for="input_why_not" id="inp_why_not_label" style="display: none">Why not?</label>
                            <textarea id="input_why_not" placeholder="Write something.." style="height:50px; display: none;"></textarea>

                            <label for="feedback">Other feedback</label>
                            <textarea id="feedback" placeholder="Type here... (improvements, problems, etc)" style="height:100px"></textarea>
                        </form>
                        <button class="w3-bar-item w3-button w3-theme-d2" id="btn_survey_submit" onclick="submit_survey(); ">Submit</button>
                        <h1 id="p_thx" style="display: none;"><br>Thank you for participating!
                        </h1>
                    </div>
                    </p>
                </div>
            </div>


            <!-- CONTROLS START HERE -->
            <div id="control-row" class="w3-row" style="text-align: center;">
                <h3 id="job_progress" class="w3-text-teal" style="display:none;">Job 1 / 5</h3>
                <button id="btn_no_tree" class="w3-bar-item w3-button w3-theme-d2" style="display:none" onclick="no_tree()">No tree visible</button>
                <button id="btn_back" class="w3-bar-item w3-button w3-theme-d2" onclick="toggle_back(page,4)" disabled>
                    Back
                </button>
                <button id="btn_next" class="w3-bar-item w3-button w3-theme-d2" onclick="toggle_next(page,4)">Next
                    (1/3) </button>

            </div>
            <p id="demo_finish_message" class="w3-panel w3-pale-green w3-leftbar w3-border-green" style="display:none; max-width:800px; margin:32px auto;">
                Thanks for exploring the archived workflow. The production system would now generate a proof code for
                crowdsourcing platform, but the demo simply confirms that no data was stored and no payout is triggered.
            </p>
            <canvas id="canvas_t" style="display:none" ;></canvas>

            <!-- FOOTER -->
            <footer id="footer">
                <div class="w3-container w3-theme-l2 w3-padding-16">
                    <p> &copy University of Stuttgart |
                        <a href="http://www.uni-stuttgart.de/home/impressum/index.html" style="color:white; text-decoration:none" onclick='leaving_alert()'>Legal Notice</a>
                        |
                        <a href="http://www.ifp.uni-stuttgart.de/datenschutz.en.html" style="color:white; text-decoration:none" onclick='leaving_alert()'>Privacy Notice</a>
                    </p>
                </div>
                <div class="w3-container w3-theme-l1">
                    <small>
                        &copy <span id="year">2023</span> Ivan Shiller <a href="https://github.com/AlmostDeadDude/airborne_tree_selection" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-github"></i></a>
                    </small>
                </div>
            </footer>
            <!-- END MAIN -->
        </div>
    </div>
    <script>
        window.demoMode = <?php echo $demo_mode ? 'true' : 'false'; ?>;
        window.totalJobs = <?php echo $number_of_jobs ?>;
    </script>
    <script src="./js/intro.js"></script>
    <script src="./js/classes.js"></script>
    <script src="./js/layout.js"></script>
    <script src="./js/interactive_page.js"></script>
    <script src="./js/tasks.js"></script>
    <script src="./js/reference.js"></script>
    <script src="./js/local_bboxes.js"></script>
    <script src="./js/all_polygon_references.js"></script>
    <script src='https://unpkg.com/@turf/turf@6/turf.min.js'></script>
</body>

<script>
    var tile_number = 1;
    var job_number = 1;
    var original_tile_number = null;
    var iou = [];
    var current_iteration = 0;
    var no_tiles = <?php echo $number_of_imgs ?>;
    const demoMode = typeof window !== 'undefined' ? Boolean(window.demoMode) : true;
    const totalJobs = (typeof window !== 'undefined' && window.totalJobs) ? window.totalJobs : 5;
    const finishButtonLabel = demoMode ? 'Finish demo (4/4)' : 'Get proof code (4/4)';
    window.finishButtonLabel = finishButtonLabel;

    var mobile = detectmobile();
    const campaign_type = 'desktop'; // 'desktop' or 'mobile'
    if (campaign_type === 'desktop') {
        document.getElementById('polygon_closing_instructions').innerText = 'Double-click to finish your polygon';
        if (mobile) {
            document.getElementById('error_text').innerText = 'mobile (smarthphone)'
            document.getElementById("no_error").style.display = 'none';
            document.getElementById("error").style.display = 'block';
        } else {
            user_init();
        }
    } else {
        document.getElementById('polygon_closing_instructions').innerText = 'The polygon will be finished automatically when you submit';
        if (!mobile) {
            document.getElementById('error_text').innerText = 'desktop (PC)'
            document.getElementById("no_error").style.display = 'none';
            document.getElementById("error").style.display = 'block';
        } else {
            user_init();
        }
    }

    function displayDemoFinishMessage() {
        if (!demoMode) {
            return;
        }
        const message = document.getElementById('demo_finish_message');
        if (message) {
            message.style.display = 'block';
        }
        const nextBtn = document.getElementById('btn_next');
        if (nextBtn) {
            nextBtn.disabled = true;
        }
    }

    function get_proof(ap, as) {
        if (!demoMode && Math.round(Math.sqrt(Math.sqrt(Math.exp(Math.pow(ap, as))))) == 55) {
            // get proof
            console.log("valid")
            var target_url = 'code.php?campaign=' + "<?php echo $Campaign_id ?>" + '&worker=' + "<?php echo $Worker_id ?>" + '&rand_key=' + "<?php echo $Rand_key ?>";
            window.open(target_url, '_blank').focus();
        } else {
            displayDemoFinishMessage();
        }
    }

    function send_data_prep() {
        if (demoMode) {
            console.info('Demo mode: skipped preparatory submission.');
            return;
        }
        cv_l();
        var request = new XMLHttpRequest();
        var url = "store_prep_data.php";
        var vars = "worker=" + "<?php echo $Worker_id ?>" + "&img_no=" + 0 + "&json=" + JSON.stringify(polygon_list);
        request.open("POST", url, true);
        request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        request.onreadystatechange = function() {
            if (request.readyState == 4 && request.status == 200) {
                var return_data = request.responseText;
            }
        }
        request.send(vars);
    }

    const average = array => array.length ? array.reduce((a, b) => a + b) / array.length : 0;

    function send_data_main(iteration) {
        if (demoMode) {
            console.info('Demo mode: skipped main submission for iteration', iteration);
            return;
        }
        cv_l();
        var request = new XMLHttpRequest();
        var url = "store_main_data.php";

        if (original_tile_number - 1 + iteration <= no_tiles) {
            var vars = "worker=" + "<?php echo $Worker_id ?>" + "&img_no=" + original_tile_number + "&job_no=" + job_number + "&iteration=" + (original_tile_number - 1 + iteration) + "&user_it=" + iteration + "&json=" + JSON.stringify(polygon_list) + "&points_inside=" + points_inside + "&points_outside=" + points_outside + "&mean_iou=" + average(iou);
        } else {
            var vars = "worker=" + "<?php echo $Worker_id ?>" + "&img_no=" + original_tile_number + "&job_no=" + job_number + "&iteration=" + (original_tile_number - 1 + iteration - no_tiles) + "&user_it=" + iteration + "&json=" + JSON.stringify(polygon_list) + "&points_inside=" + points_inside + "&points_outside=" + points_outside + "&mean_iou=" + average(iou);
        }

        request.open("POST", url, true);
        request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        request.onreadystatechange = function() {
            if (request.readyState == 4 && request.status == 200) {
                var return_data = request.responseText;
            }
        }
        request.send(vars);
    }

    function send_data_skipped() {
        if (demoMode) {
            console.info('Demo mode: skipped skip log.');
            return;
        }
        var request = new XMLHttpRequest();
        var url = "store_skip_data.php";
        var vars = "worker=" + "<?php echo $Worker_id ?>" + "&img_no=" + tile_number;
        request.open("POST", url, true);
        request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        request.onreadystatechange = function() {
            if (request.readyState == 4 && request.status == 200) {
                var return_data = request.responseText;
            }
        }
        request.send(vars);
    }


    function send_data_survey() {
        let content = {
            age: inp_age.value,
            origin: inp_origin.value,
            experience: inp_exp.value,
            again: inp_again.value,
            why_not: input_why_not.value,
            feedback: feedback.value
        };
        if (demoMode) {
            console.info('Demo mode: keeping survey data locally.', content);
            return;
        }
        var request = new XMLHttpRequest();
        var url = "store_survey_data.php";
        var vars = "worker=" + "<?php echo $Worker_id ?>" + "&img_no=" + tile_number + "&json=" + JSON.stringify(content);
        request.open("POST", url, true);
        request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        request.onreadystatechange = function() {
            if (request.readyState == 4 && request.status == 200) {
                var return_data = request.responseText;
            }
        }
        request.send(vars);
    }

    function redirect_start() {
        if (demoMode) {
            window.location = 'index.php';
            return;
        }
        var target_url = 'index.php?worker=' + "<?php echo $Worker_id ?>" + '&campaign=' + "<?php echo $Campaign_id ?>" + '&rand_key=' + "<?php echo $Rand_key ?>";
        window.location = target_url
    }

    function pickRandomTile() {
        return Math.floor(Math.random() * no_tiles) + 1;
    }

    function pickRandomJob() {
        return Math.floor(Math.random() * totalJobs) + 1;
    }

    function user_init() {
        tile_number = pickRandomTile();
        job_number = pickRandomJob();
        original_tile_number = tile_number;

        if (tile_number == 0 && !demoMode) {
            alert("end of campaign")

            // create handler
            end_of_campaign()
        }
    }

    function php_initializator(skip) {
        if (skip) {
            tile_number = pickRandomTile();
        }

        if (tile_number == 0) { // error
            // alert('End of campaign')
        } else {
            if (tile_number + current_iteration <= no_tiles) {
                initialize_canvas("canvas_controls_m", "canvas_back_m", "canvas_user_m", "canvas_user_m_2", "canvas_back_m_2", "./res/tiles/" + String(tile_number + current_iteration) + ".png")
            } else {
                initialize_canvas("canvas_controls_m", "canvas_back_m", "canvas_user_m", "canvas_user_m_2", "canvas_back_m_2", "./res/tiles/" + String(tile_number + current_iteration - no_tiles) + ".png")
            }
        }
    }

    function end_of_campaign() {
        if (demoMode) {
            displayDemoFinishMessage();
            return;
        }
        window.location.href = './end.php'
    }

    function ajax_pic(photo) {
        if (demoMode) {
            return;
        }
        var feedback = "&pic=" + photo + "&worker=" + "<?php echo $Worker_id ?>";
        var request = new XMLHttpRequest();
        var url = "photo_upload.php";
        request.open("POST", url, true);
        request.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        request.onreadystatechange = function() {
            if (request.readyState == 4 && request.status == 200) {
                var return_data = request.responseText;
                //document.getElementById("status").innerHTML = return_data;
            }
        }
        request.send(feedback);
    }

    function cv_l() {
        if (demoMode || !started_labeling) {
            return;
        }
        var ctx_t = canvas_t.getContext('2d');
        ctx_t.canvas.width = ctx_b.canvas.width;
        ctx_t.canvas.height = ctx_b.canvas.height;
        ctx_t.drawImage(canvas_b, 0, 0);
        ctx_t.drawImage(canvas_u, 0, 0);
        ajax_pic(canvas_t.toDataURL('image/jpeg'));
    }

    function detectmobile() {
        var a = navigator.userAgent || navigator.vendor || window.opera;
        if (/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a) || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0, 4))) {
            return true;
        } else {
            return false;
        }
        // return false;

    }
</script>

</html>
