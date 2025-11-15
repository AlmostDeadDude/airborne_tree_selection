<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/w3.css">
    <link rel="stylesheet" href="./css/w3-theme-black.css">
    <link rel="stylesheet" href="./css/custom.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://kit.fontawesome.com/d6065b6a9b.js" crossorigin="anonymous"></script>
    <title>Tree labeling</title>
    <link rel="icon" type="image/x-icon" href="./res/favicon.ico">
</head>

<body>
    <!-- NAVIGATION -->
    <div class="w3-top">
        <div class="w3-bar w3-theme w3-top w3-left-align w3-large">
            <a class="w3-bar-item w3-button w3-right w3-hide-large w3-hover-white w3-large w3-theme-l1" href="javascript:void(0)" onclick="w3_open()">
                <i class="fa fa-bars"></i>
            </a>
            <a class="w3-bar-item w3-hide-small" style="cursor:not-allowed">Introduction</a>
            <a id="top_2" class="w3-bar-item w3-hide-small" style="cursor:not-allowed">Labeling</a>
            <a href="#" class="w3-bar-item w3-button w3-theme-l3">Contact</a>
            <a href="./about.html" class="w3-bar-item w3-button w3-hide-small w3-hover-white">About</a>
        </div>
    </div>

    <!-- SIDEBAR -->
    <nav class="w3-sidebar w3-bar-block w3-collapse w3-large w3-theme-l5 w3-animate-left" id="sidebar">
        <a href="javascript:void(0)" onclick="w3_close()" class="w3-right w3-xlarge w3-padding-large w3-hover-black w3-hide-large" title="Close Menu">
            <i class="fa fa-remove"></i>
        </a>
        <a class="w3-bar-item w3-button w3-hover-black" href="#">Contact</a>
    </nav>

    <!-- OVERLAY EFFECT -->
    <div class="w3-overlay w3-hide-large" onclick="w3_close()" style="cursor:pointer" title="close side menu" id="myOverlay"></div>

    <!-- MAIN - SHIFTED TO THE RIGHT BY 250 PX IF SIDEBAR IS VISIBLE -->
    <div class="w3-main" style="margin-left:250px">
        <div class="w3-row w3-padding-64">
            <div class="w3-container">
                <a id="info"></a>
                <h1 class="w3-text-teal">Contact</h1>
                <div class="w3-panel w3-pale-yellow w3-leftbar w3-border-amber">
                    <p>
                        This read-only demo keeps the original interface but disables the backend. Messages typed below
                        stay in your browser so you can explore the workflow without sharing any personal data.
                    </p>
                </div>
                <p>
                    Please use the following form to contact us for any kind of feedback. Please make sure to enter a
                    valid e-mail address in case you want us to reply to your feedback.
                </p>
                <hr>
                <div class="container">
                    <form>
                        <label for="inp_name">Name (optional)</label>
                        <input type="text" id="inp_name" placeholder="Your name">

                        <label for="inp_mail">E-Mail (optional)</label>
                        <input type="text" id="inp_mail" placeholder="Your e-mail address">

                        <label for="inp_topic">Category</label>
                        <select id="inp_topic">
                            <option value="feedback">General feedback</option>
                            <option value="bug">Bug report</option>
                        </select>

                        <label for="subject">Subject</label>
                        <textarea id="subject" placeholder="Type your message here..." style="height:200px"></textarea>
                    </form>
                    <button id="btn_submit" class="w3-bar-item w3-button w3-theme-d2" onclick="check_inputs()">Submit</button>
                    <p id="p_no_subject" style="display: none; font-weight: bold; color: red;">
                        Please enter a valid subject.
                    </p>
                    <h1 id="p_thx" style="display: none;">
                        <br>
                        Thank you for letting us know ☺
                    </h1>
                </div>
            </div>
        </div>
        <hr>
        <footer id="footer">
            <div class="w3-container w3-theme-l2 w3-padding-16">
                <p>
                    &copy University of Stuttgart |
                    <a href="http://www.uni-stuttgart.de/home/impressum/index.html" style="color:white; text-decoration:none" onclick='leaving_alert()'>Legal Notice
                    </a>
                    |
                    <a href="http://www.ifp.uni-stuttgart.de/datenschutz.en.html" style="color:white; text-decoration:none" onclick='leaving_alert()'>Privacy Notice
                    </a>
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

    <script>
        var sidebar = document.getElementById("sidebar");
        var overlayBg = document.getElementById("myOverlay");

        // Toggle between showing and hiding the sidebar, and add overlay effect
        function w3_open() {
            if (sidebar.style.display === 'block') {
                sidebar.style.display = 'none';
                overlayBg.style.display = "none";
            } else {
                sidebar.style.display = 'block';
                overlayBg.style.display = "block";
            }
        }

        // Close the sidebar with the close button
        function w3_close() {
            sidebar.style.display = "none";
            overlayBg.style.display = "none";
        }

        // check feedbback form inputs
        function check_inputs() {
            if (subject.value == '') {
                p_no_subject.style.display = "block";
                return
            } else {
                p_no_subject.style.display = "none";

                // put content into object
                let content = {
                    name: inp_name.value,
                    mail: inp_mail.value,
                    category: inp_topic.value,
                    subject: subject.value
                };
                send_data_contact(content)
            }
        }

        function send_data_contact(input) {
            console.info('Demo mode: contact submission kept locally.', input);
            block_inputs();
        }

        function leaving_alert() {
            window.onbeforeunload = function() {
                return 'Are you sure? All entered data will be lost';
            }
        }

        function block_inputs() {
            document.getElementById("inp_name").disabled = true;
            document.getElementById("inp_mail").disabled = true;
            document.getElementById("inp_topic").disabled = true;
            document.getElementById("subject").disabled = true;
            document.getElementById("btn_submit").disabled = true;
            document.getElementById("p_thx").style.display = "block";
        }
    </script>
</body>

</html>