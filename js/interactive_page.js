var step = 1;
var page = 1;
var flag_next_allowed = true;
let crosshairAllowed = false;

function getFinishButtonLabelText() {
    return (typeof window !== 'undefined' && window.finishButtonLabel) ? window.finishButtonLabel : "Get proof code (4/4)";
}

function toggle_next(current_page, max_step_number) {
    if (!flag_next_allowed) {
        return;
    }
    //scroll to the top of the page
    window.scrollTo(0, 0);

    // document.getElementById("btn_prep_done").style.display = "none";

    if (page == 2) {
        if (step == 1) { // disclaimer
            if (!document.getElementById("cb_disclaimer").checked) {
                document.getElementById("not_accepted").style.display = "block";
                return;
            } else {
                document.getElementById("not_accepted").style.display = "none";
                // disable next button and show submit button for preparatory test
                start_preparatory_test();
                //hide the header bar
                document.querySelector('.w3-bar').classList.add('hidden');
            }
        }

        if (step == 2) {
            // main task begins
            //tile_number = 4;
            php_initializator()
            add_listener();
            crosshairAllowed = false;
            started_labeling = false;
            circle_list = [];
            // document.getElementById("btn_main_done").style.display = "inline";
            // document.getElementById("btn_no_tree").style.display = "inline";
            document.getElementById('job_progress').style.display = "block";
            document.getElementById("btn_next").disabled = true;
            // scroll the canvases into view with a little offset
            setTimeout(function () {
                scrollCanvasIntoView('#pg_2_3');
            }, 200);
        }

        if (step == 3) {
            // main task ended, survey begins
            document.querySelector('.w3-bar').classList.remove('hidden');
            document.getElementById("btn_no_tree").style.display = "none";
            // document.getElementById("btn_main_done").style.display = "none";
            document.getElementById('job_progress').style.display = "none";
        }
    }

    document.getElementById('btn_back').disabled = false;
    if ((page == 2 && step < max_step_number) || (page == 1 && step < max_step_number - 1)) {
        // update classes
        split_index = document.getElementById('step_' + String(step)).className.indexOf('w3-theme-l4');
        document.getElementById('step_' + String(step)).className = document.getElementById('step_' + String(step)).className.substring(0, split_index);
        document.getElementById('step_' + String(step + 1)).className += ' w3-theme-l4'

        // update button & labels
        document.getElementById('btn_next').innerHTML = "Next (" + String(step + 1) + "/" + String(page == 2 ? max_step_number : max_step_number - 1) + ")"
        document.getElementById('step_' + String(step + 1)).innerHTML = "&#10145; " + document.getElementById('step_' + String(step + 1)).innerHTML
        document.getElementById('step_' + String(step)).innerHTML = document.getElementById('step_' + String(step)).innerHTML + " &#10003;"

        // update page content
        document.getElementById('pg_' + String(current_page) + '_' + String(step)).style.display = "none";
        document.getElementById('pg_' + String(current_page) + '_' + String(step + 1)).style.display = "block";
        step += 1;

        //adjust height of canvas wrappers
        adjust_wrappers_height();
    } else { // change page
        if (page == 1) {
            // update side bar
            update_sidebar()

            // reset interface
            document.getElementById('btn_back').disabled = true;
            document.getElementById('btn_next').innerHTML = "Next (1/4)"

            // update classes
            document.getElementById('step_4').className = document.getElementById('step_' + String(step)).className.substring(0, split_index);
            document.getElementById('step_1').className += ' w3-theme-l4'

            // update navigation bar
            document.getElementById('top_1').className = "w3-bar-item w3-hide-small";
            document.getElementById('top_2').className = "w3-bar-item w3-button w3-theme-l3";
            document.getElementById('top_1').style.cursor = "not-allowed";
            document.getElementById('top_2').style.cursor = "pointer";

            // update page content
            document.getElementById('pg_1_3').style.display = "none";
            document.getElementById('pg_2_1').style.display = "block";

            // reset step counter & update page counter
            step = 1;
            page = 2;

            // disable back button for page 2
            document.getElementById('btn_back').style.display = "none";
            return;
        }

        if (page == 2) {
            document.getElementById('btn_next').innerHTML = getFinishButtonLabelText();
        }
    }

    if ((page == 2) && (step == 4)) {
        document.getElementById("btn_next").innerHTML = getFinishButtonLabelText();
        document.getElementById("btn_next").onclick = function () {
            get_proof(page, step);
        }
    }
}

function toggle_back(current_page, max_step_number) {
    if (step == 2) {
        document.getElementById('btn_back').disabled = true;
    }
    // update classes
    split_index = document.getElementById('step_' + String(step)).className.indexOf('w3-theme-l4');
    document.getElementById('step_' + String(step)).className = document.getElementById('step_' + String(step)).className.substring(0, split_index);
    document.getElementById('step_' + String(step - 1)).className += ' w3-theme-l4'

    // update button & labels
    document.getElementById('btn_next').innerHTML = "Next (" + String(step - 1) + "/" + String(page == 2 ? max_step_number : max_step_number - 1) + ")"
    document.getElementById('step_' + String(step)).innerHTML = document.getElementById('step_' + String(step)).innerHTML.substring(2)
    document.getElementById('step_' + String(step - 1)).innerHTML = document.getElementById('step_' + String(step - 1)).innerHTML.substring(0, document.getElementById('step_' + String(step - 1)).innerHTML.length - 2)

    // update page content
    document.getElementById('pg_' + String(current_page) + '_' + String(step)).style.display = "none";
    document.getElementById('pg_' + String(current_page) + '_' + String(step - 1)).style.display = "block";
    step -= 1;
}

function update_sidebar() {
    document.getElementById('step_1').innerHTML = ' &#10145; Disclaimer';
    document.getElementById('step_2').innerHTML = 'Preparatory task';
    document.getElementById('step_3').innerHTML = 'Main task';
    document.getElementById('step_4').innerHTML = 'Survey';
}

function start_preparatory_test() {
    document.getElementById("btn_next").disabled = true;
    // document.getElementById("btn_prep_done").style.display = "flex";
}

function toggle_participate_again() {
    if (document.getElementById("inp_again").value == 'no') {
        document.getElementById("inp_why_not_label").style.display = "inline"
        document.getElementById("input_why_not").style.display = "inline"
    } else {
        document.getElementById("inp_why_not_label").style.display = "none"
        document.getElementById("input_why_not").style.display = "none"
    }
}

function submit_survey() {
    document.getElementById("inp_age").disabled = true
    document.getElementById("inp_origin").disabled = true
    document.getElementById("inp_exp").disabled = true
    document.getElementById("inp_again").disabled = true
    document.getElementById("input_why_not").disabled = true
    document.getElementById("feedback").disabled = true
    document.getElementById("btn_survey_submit").disabled = true;
    document.getElementById("p_thx").style.display = "block"
    send_data_survey();
}

function leaving_alert() {
    window.onbeforeunload = function () {
        return 'Are you sure? All entered data will be lost';
    }
}

function scrollCanvasIntoView(id) {
    const main_supawrappah = document.querySelector(`${id} .supawrappah`);
    main_supawrappah.scrollIntoView();
    window.scrollBy(0, -7);
}
