// assign global flags
started_labeling = false;
new_polygon = false;
mode_draw = false;
mode_delete = false;
mode_edit = false;
flag_move_circle = false;
flag_edit_circle = false;

// assign global variables
point_list = [];
point_no = 1;
line_list = [];
line_no = 1;
polygon_list = [];
polygon_no = 1;
circle_list = [];
circle_no = 1;
circle_interact = -1;
no_highlighte_circle = -1;

const totalJobsLabel = (typeof window !== 'undefined' && window.totalJobs) ? window.totalJobs : 5;


// set button sizes [px], square shape
btn_size = 50;

let canvas_u, canvas_u_2, canvas_b, canvas_b_2, canvas_c;

initialize_canvas("canvas_controls", "canvas_back", "canvas_user", "canvas_user_2", "canvas_back_2", "./res/tiles/prep.png");
add_listener();

var tutorial_finished = false;

function initialize_canvas(canvas_controls, canvas_back, canvas_user, canvas_user_2, canvas_back_2, background_source) {

    // set button canvas according to btn_size
    canvas_c = document.getElementById(canvas_controls),
        ctx_c = canvas_c.getContext("2d");
    canvas_c.height = 2.4 * btn_size;
    canvas_c.width = 1.2 * btn_size;

    // get image and load onto background canvas
    canvas_b = document.getElementById(canvas_back),
        ctx_b = canvas_b.getContext("2d", {
            willReadFrequently: true
        });
    canvas_b_2 = document.getElementById(canvas_back_2),
        ctx_b_2 = canvas_b_2.getContext("2d");
    let background = new Image();
    background.src = background_source;
    background.onload = function () {
        // draw image on background canvas
        ctx_b.drawImage(background, 0, 0);
        // ctx_b_2.drawImage(background, 0, 0);

        // highlight center of image
        ctx_b.save();
        // ctx_b_2.save();
        ctx_b.globalAlpha = .50;
        // ctx_b_2.globalAlpha = .50;
        ctx_b.fillStyle = "black";
        // ctx_b_2.fillStyle = "black";
        ctx_b.fillRect(0, 0, 833, 833)
        // ctx_b_2.fillRect(0, 0, 833, 833)
        ctx_b.restore();
        // ctx_b_2.restore();
        ctx_b.save();
        // ctx_b_2.save();
        ctx_b.beginPath();
        // ctx_b_2.beginPath();

        if (!tutorial_finished) {
            ctx_b.clearRect(833 / 8, 833 / 8, 833 / 2, 833 / 2);
            ctx_b.rect(833 / 8, 833 / 8, 833 / 2, 833 / 2);
            // ctx_b_2.clearRect(833 / 8, 833 / 8, 833 / 2, 833 / 2);
            // ctx_b_2.rect(833 / 8, 833 / 8, 833 / 2, 833 / 2);
        } else {
            if (tile_number + current_iteration <= no_tiles) {
                cur_num = tile_number + current_iteration - 1;
            } else {
                cur_num = tile_number + current_iteration - no_tiles - 1;
            }

            xy_var = 0.1; // %
            ctx_b.clearRect(local_bboxes[cur_num][0] * (1 - xy_var), local_bboxes[cur_num][2] * (1 - xy_var), Math.abs(local_bboxes[cur_num][1] - local_bboxes[cur_num][0]) * (1 + 4 * xy_var), Math.abs(local_bboxes[cur_num][3] - local_bboxes[cur_num][2]) * (1 + 4 * xy_var));
            ctx_b.rect(local_bboxes[cur_num][0] * (1 - xy_var), local_bboxes[cur_num][2] * (1 - xy_var), Math.abs(local_bboxes[cur_num][1] - local_bboxes[cur_num][0]) * (1 + 4 * xy_var), Math.abs(local_bboxes[cur_num][3] - local_bboxes[cur_num][2]) * (1 + 4 * xy_var));
            // ctx_b_2.clearRect(local_bboxes[cur_num][0] * (1 - xy_var), local_bboxes[cur_num][2] * (1 - xy_var), Math.abs(local_bboxes[cur_num][1] - local_bboxes[cur_num][0]) * (1 + 4 * xy_var), Math.abs(local_bboxes[cur_num][3] - local_bboxes[cur_num][2]) * (1 + 4 * xy_var));
            // ctx_b_2.rect(local_bboxes[cur_num][0] * (1 - xy_var), local_bboxes[cur_num][2] * (1 - xy_var), Math.abs(local_bboxes[cur_num][1] - local_bboxes[cur_num][0]) * (1 + 4 * xy_var), Math.abs(local_bboxes[cur_num][3] - local_bboxes[cur_num][2]) * (1 + 4 * xy_var));
        }
        ctx_b.clip();
        // ctx_b_2.clip();
        ctx_b.drawImage(background, 0, 0);
        // ctx_b_2.drawImage(background, 0, 0);
        ctx_b.restore();
        // ctx_b_2.restore();

        // set and fill rectangle for buttons
        ctx_c.fillStyle = "rgb(200,200,200)";
        ctx_c.fillRect(0, 0, 1.2 * btn_size, 2.4 * btn_size);

        // draw rectangle boundaries 
        ctx_c.rect(0, 0, 1.2 * btn_size, 2.4 * btn_size)
        ctx_c.lineWidth = 2;
        ctx_c.stroke()

        // divide rectangle with simple line
        ctx_c.beginPath();
        ctx_c.moveTo(0, 1.2 * btn_size);
        ctx_c.lineTo(1.2 * btn_size, 1.2 * btn_size);
        ctx_c.stroke()

        // set transparent buttons
        var background_button1 = new Image();
        background_button1.src = "./res/btn_undo.png";
        background_button1.onload = function () {
            ctx_c.drawImage(background_button1, 0.1 * btn_size, btn_size / 10, btn_size, btn_size);
        }
        var background_button2 = new Image();
        background_button2.src = "./res/btn_trash2.png";
        background_button2.onload = function () {
            ctx_c.drawImage(background_button2, 0.1 * btn_size, 1.3 * btn_size, btn_size, btn_size);
        }
    }

    //initialize user canvas
    canvas_u = document.getElementById(canvas_user),
        ctx_u = canvas_u.getContext("2d", {
            willReadFrequently: true
        });
    canvas_u_2 = document.getElementById(canvas_user_2),
        ctx_u_2 = canvas_u_2.getContext("2d");
    ctx_u.fillStyle = "rgba(0, 0, 0, 0.5)";
    ctx_u.fillRect(0, 0, canvas_u.width, canvas_u.height);
    ctx_u.font = "50px monospace";
    ctx_u.fillStyle = "white";
    ctx_u.textAlign = "center";
    ctx_u.fillText("Click me to start!", canvas_u.width / 2, canvas_u.height / 2);

    ctx_u_2.fillStyle = "rgba(0, 0, 0, 0.8)";
    ctx_u_2.fillRect(0, 0, canvas_u_2.width, canvas_u_2.height);
    ctx_u_2.font = "50px monospace";
    ctx_u_2.fillStyle = "white";
    ctx_u_2.textAlign = "center";
    ctx_u_2.fillText("This is the preview window!", canvas_u_2.width / 2, canvas_u_2.height / 2 - 100);
    ctx_u_2.fillText("Click the interactive window!", canvas_u_2.width / 2, canvas_u_2.height / 2);
    ctx_u_2.fillText("to start!", canvas_u_2.width / 2, canvas_u_2.height / 2 + 100);
}

let lastTap = 0;

function add_listener() {
    //control canvas buttons have simple click events
    canvas_c.addEventListener('click', function (e) {
        button_handler('click', canvas_c, e)
    }, false);

    //mousedown - initialisation of movement (especially important for 2 canvas view on mobile and smaller screens)
    canvas_u.addEventListener('mousedown', function (e) {
        canvas_mousedown_handler(canvas_u, canvas_u_2, e)
        // console.log('mousedown');
    }, false);

    //mousedown for touchscreens
    canvas_u.addEventListener('touchstart', function (e) {
        e.preventDefault();
        canvas_mousedown_handler(canvas_u, canvas_u_2, e)
        // console.log('touchstart');
    }, false);

    //movement 
    canvas_u.addEventListener('mousemove', function (e) {
        move_handler(canvas_u, canvas_u_2, e, 'edit')
        canvas_mousedown_handler(canvas_u, canvas_u_2, e)
        // console.log('mousemove');
    }, false);

    //movement for touchscreens
    canvas_u.addEventListener('touchmove', function (e) {
        e.preventDefault();
        move_handler(canvas_u, canvas_u_2, e, 'edit')
        canvas_mousedown_handler(canvas_u, canvas_u_2, e)
        // console.log('touchmove');
    }, false);

    //mouseup - end of movement, finished click
    canvas_u.addEventListener('mouseup', function (e) {
        canvas_click_handler(canvas_u, canvas_u_2, e)
        // console.log('mouseup');
    }, false);

    //mouseup for touchscreens
    canvas_u.addEventListener('touchend', function (e) {
        e.preventDefault();
        move_handler(canvas_u, canvas_u_2, e, 'edit')
        canvas_click_handler(canvas_u, canvas_u_2, e)
        // console.log('touchend');
    }, false);

    //double click - confirming the selection
    canvas_u.addEventListener('dblclick', function (e) {
        canvas_dbl_click_handler('desktop', canvas_u, canvas_u_2, e)
        // console.log('dblclick');
    }, false);
    //for mobile devices we need to improve the doubleclick event handling
    // canvas_u.addEventListener('touchstart', function (event) {
    //     const currentTime = new Date().getTime();
    //     const tapLength = currentTime - lastTap;
    //     if (tapLength < 200 && tapLength > 0) {
    //         // Double tap detected
    //         // Do something here
    //         event.preventDefault();
    //         canvas_dbl_click_handler('mobile', canvas_u, canvas_u_2, event)
    //         // console.log('double tap');
    //     }
    //     lastTap = currentTime;
    // });
    //instead of doubpletap on mobile we will just close the polygon on submit
    //find the appropriate submit button
    let curr_submit = canvas_u.parentElement.parentElement.querySelector('.submit');
    curr_submit.addEventListener('click', function (e) {
        console.log('mobile: ' + mobile + ' closing polygon');
        if (mobile) {
            canvas_dbl_click_handler('mobile', canvas_u, canvas_u_2, e)
        }
    }, true);

}



//mousedown handler
function canvas_mousedown_handler(canvas, canvas_u_2, event) {
    if (crosshairAllowed) {
        //when user first clicks on the canvas we want to show the crosshair on the second canvas (preview canvas)
        //while holding the mouse user is able to move it and the crosshair will follow to show user exactly where the point will be placed on the preview canvas
        //when user releases the mouse the point will be placed on the preview canvas(other handler already does it) and the crosshair will disappear

        //first we get the click coordinates and then we draw the crosshair on the previev canvas
        let rect = canvas.getBoundingClientRect();
        //initial canvas size is 833x833px
        //if it was scaled, the coordinates must be scaled too
        event.type.includes('touch') ? eventObj = event.touches[0] : eventObj = event;
        //for touchscreens we need to get the coordinates from the event differently
        const x_unscaled = eventObj.clientX - rect.left
        const y_unscaled = eventObj.clientY - rect.top

        const x = x_unscaled * (833 / rect.width)
        const y = y_unscaled * (833 / rect.height)

        canvas_u_2.style = "display: none;"
        // //draw crosshair
        // const chSize = 30
        // const chSizeInner = 10
        // const markSize = 16
        // const chThickness = 3
        // const chColor = 'black'
        // const ctx_u_2 = canvas_u_2.getContext("2d");
        // //crosshair should look like two circles where the smaller one is inside the bigger one, and thje bigger one also has 4 small line marks on top, bottom, left and right
        // if (!new_polygon) {
        //     //STYLE
        //     ctx_u_2.lineWidth = chThickness;
        //     ctx_u_2.strokeStyle = chColor;
        //     //DRAW
        //     ctx_u_2.beginPath();
        //     //BIGGER CIRCLE
        //     ctx_u_2.arc(x, y, chSize, 0, 2 * Math.PI);
        //     ctx_u_2.stroke();
        //     //LEFT LINE MARK
        //     ctx_u_2.beginPath();
        //     ctx_u_2.moveTo(x - chSize - markSize / 2, y);
        //     ctx_u_2.lineTo(x - chSize + markSize / 2, y);
        //     //RIGHT LINE MARK
        //     ctx_u_2.moveTo(x + chSize - markSize / 2, y);
        //     ctx_u_2.lineTo(x + chSize + markSize / 2, y);
        //     //TOP LINE MARK
        //     ctx_u_2.moveTo(x, y - chSize - markSize / 2);
        //     ctx_u_2.lineTo(x, y - chSize + markSize / 2);
        //     //BOTTOM LINE MARK
        //     ctx_u_2.moveTo(x, y + chSize - markSize / 2);
        //     ctx_u_2.lineTo(x, y + chSize + markSize / 2);
        //     ctx_u_2.stroke();
        //     //SMALLER CIRCLE   
        //     ctx_u_2.beginPath();
        //     ctx_u_2.arc(x, y, chSizeInner, 0, 2 * Math.PI);
        //     ctx_u_2.stroke();
        // }

        if (!new_polygon) {
            //we want to zoom in the area near the crosshair when mouse is down and show this area on the dynamically created canvas on top of the mouse cursor
            //we need to get the coordinates of the area we want to zoom in
            //it should be chSize*2 pixels wide and high
            //we need to get the coordinates of the top left corner of the area
            const newSize = 100;
            const x1 = x - newSize
            const y1 = y - newSize

            //we need to get the image data from the original canvas
            const ctx_b = canvas_b.getContext("2d");
            const imageData = ctx_b.getImageData(x1, y1, newSize * 2, newSize * 2);
            const imageData_user = ctx_u.getImageData(x1, y1, newSize * 2, newSize * 2);
            //blend image data
            const blendedImageData = blendImageData(imageData, imageData_user);
            const canvas_new = canvas_b_2;
            //and then we need to draw it on the dynamically created canvas
            // const canvas_new = document.createElement('canvas');
            // canvas_new.id = "canvas_new";
            // canvas_new.style = "position: absolute; top:0; right: 0; transform: translate(-50%, 50%) scale(2); border-bottom: 1px solid white; border-left: 1px solid white;"
            canvas_new.width = newSize * 2;
            canvas_new.height = newSize * 2;
            //start drawing
            const ctx_new = canvas_new.getContext("2d");
            ctx_new.putImageData(blendedImageData, 0, 0);
            //delete all previously created canvas_new elements
            // const canvas_new_all = document.querySelectorAll("#canvas_new");
            // canvas_new_all.forEach(function (canvas_new) {
            //     canvas_new.remove();
            // });
            // //and then we need to append it to the body
            // canvas_u_2.parentElement.appendChild(canvas_new);
        }
    }
}

// Function to blend two ImageData objects together
function blendImageData(imageData1, imageData2) {
    const context1 = canvas_b.getContext("2d");
    const blendedImageData = context1.createImageData(imageData1.width, imageData1.height);
    const blendedData = blendedImageData.data;

    for (let i = 0; i < imageData1.data.length; i += 4) {
        const alpha2 = imageData2.data[i + 3] / 255;
        if (alpha2 == 1) {
            blendedData[i] = imageData2.data[i];
            blendedData[i + 1] = imageData2.data[i + 1];
            blendedData[i + 2] = imageData2.data[i + 2];
        } else {
            blendedData[i] = imageData1.data[i];
            blendedData[i + 1] = imageData1.data[i + 1];
            blendedData[i + 2] = imageData1.data[i + 2];
        }
        blendedData[i + 3] = 255;
    }
    return blendedImageData;
}


var flag_moved_edit = false;


// single click handler 
function canvas_click_handler(canvas, canvas_u_2, event) {
    if (new_polygon) {
        return;
    }
    if (event.detail === 2) {
        return;
    } // return if doubleclick
    if (started_labeling) {
        point_labeling(canvas, canvas_u_2, event)
    } else {
        clear_canvas(canvas);
        clear_canvas(canvas_u_2);
        canvas_c.style.zIndex = 0;
        started_labeling = true;

        //intro
        if (step == 2) {
            introJs().onbeforeexit(function () {
                scrollCanvasIntoView('#pg_2_2');
                return
            }).start();
            crosshairAllowed = true;
        }
        if (step == 3) {
            crosshairAllowed = true;
        }
    }
}

// clear canvas
function clear_canvas(canvas) {
    let ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
}

// double click handler (double click finishes polygon)
function canvas_dbl_click_handler(mode = 'desktop', canvas, preview_canvas, event) {
    //we need to undo the last action so the single click portion of double click event "does not happen"
    // if (!new_polygon && mode === 'mobile') {
    //     undo();
    // }
    let current_polygon = new polygon(polygon_no, point_list.length, point_list);
    polygon_no++;
    current_polygon.finish(canvas);
    current_polygon.finish(preview_canvas);
    polygon_list.push(current_polygon);
    new_polygon = true; // old polygon is closed, continuing with new polygon 
}

// single point labeling
function point_labeling(canvas, canvas_u_2, event) {
    const rect = canvas.getBoundingClientRect()
    //initial canvas size is 833x833px
    //if it was scaled, the coordinates must be scaled too
    event.type.includes('touch') ? eventObj = event.changedTouches[0] : eventObj = event;
    const x_unscaled = eventObj.clientX - rect.left
    const y_unscaled = eventObj.clientY - rect.top
    const x = x_unscaled * (833 / rect.width)
    const y = y_unscaled * (833 / rect.height)
    let current_point = new point(point_no, x, y);
    point_no++;
    point_list.push(current_point);
    current_point.draw(canvas);
    current_point.draw(canvas_u_2);
    if ((point_list.length > 1) && (!new_polygon)) {
        // draw_line(canvas, point_list[point_list.length - 1], point_list[point_list.length - 2])
        let current_line = new line(line_no, point_list[point_list.length - 2], point_list[point_list.length - 1]);
        line_no++;
        line_list.push(current_line);
        current_line.draw(canvas);
        current_line.draw(canvas_u_2);
    }
    new_polygon = false;
}

// line function, inputs must be class point
function draw_line(canvas, point1, point2) {
    let ctx = canvas.getContext("2d");
    ctx.strokeStyle = "rgb(200,33,33)";
    ctx.beginPath();
    ctx.lineWidth = 3;
    ctx.moveTo(point1.x, point1.y);
    ctx.lineTo(point2.x, point2.y);
    ctx.stroke();
}

function draw_all(canvas) {
    for (j = 0; j < line_list.length; j++) {
        point_list[j].draw(canvas);
        line_list[j].draw(canvas);
    }
    point_list[point_list.length - 1].draw(canvas); // finish with last point
}


function draw_polygon(canvas, polygon) {
    let ctx = canvas.getContext("2d");
    ctx.beginPath();
    ctx.lineWidth = 3;
    ctx.moveTo(polygon.points[0].x, polygon.points[0].y);
    for (i = 1; i < polygon.points.length; i++) {
        ctx.lineTo(polygon.points[i].x, polygon.points[i].y);
    }
    ctx.closePath();
    ctx.stroke();
}

function button_handler(action, canvas, event) {
    const rect = canvas.getBoundingClientRect()
    // const x = event.clientX - rect.left
    const y = event.clientY - rect.top

    if (y < 0.5 * rect.height) { // upper button
        toggle_btn_1(action);
    } else { // lower button
        toggle_btn_2(action);
    }
}

function toggle_btn_1(action) {
    console.log('undo');
    undo();
}

function toggle_btn_2(action) {
    console.log('delete');
    delete_all();
}

function undo() {
    new_polygon = false;
    if (point_list.length > 0) {
        point_list.pop();
    }
    if (line_list.length > 0) {
        line_list.pop();
    }
    try {
        clear_canvas(canvas_u);
        clear_canvas(canvas_u_2);
        clear_canvas(document.getElementById('canvas_back_m_2'));
        clear_canvas(document.getElementById('canvas_back_2'));
        draw_all(canvas_u);
        draw_all(canvas_u_2);
    } catch {
        return;
    }
}

function delete_all() {
    new_polygon = false;
    clear_canvas(canvas_u);
    clear_canvas(canvas_u_2);
    clear_canvas(document.getElementById('canvas_back_m_2'));
    clear_canvas(document.getElementById('canvas_back_2'));
    line_list = [];
    point_list = [];
    polygon_list = [];
}

function move_handler(canvas, preview_canvas, event, origin) {
    if (!started_labeling) {
        return;
    }
    if (new_polygon) {
        return;
    }

    clear_canvas(canvas);
    clear_canvas(preview_canvas);

    const rect = canvas.getBoundingClientRect();
    //initial canvas size is 833x833px
    //if it was scaled, the coordinates must be scaled too
    event.type.includes('touch') ? eventObj = event.changedTouches[0] : eventObj = event;
    const x_unscaled = eventObj.clientX - rect.left
    const y_unscaled = eventObj.clientY - rect.top
    const x = x_unscaled * (833 / rect.width)
    const y = y_unscaled * (833 / rect.height)

    if (point_list.length < 1) {
        let preview_point = new point(0, x, y);
        preview_point.draw(canvas);
        preview_point.draw(preview_canvas);
        return;
    }

    draw_all(canvas);
    draw_all(preview_canvas);

    let ctx = canvas.getContext("2d");
    let preview_ctx = preview_canvas.getContext("2d");
    ctx.strokeStyle = "rgb(200,33,33,0.5)";
    preview_ctx.strokeStyle = "rgb(200,33,33,0.5)";
    let preview_point = new point(0, x, y);
    let preview_line = new line(0, point_list[point_list.length - 1], preview_point);
    let buffer_point_list = point_list.slice();
    buffer_point_list.push(preview_point);
    let preview_polygon = new polygon(0, buffer_point_list.length, buffer_point_list);
    preview_line.draw(canvas);
    preview_line.draw(preview_canvas);
    preview_point.draw(canvas);
    preview_point.draw(preview_canvas);
    preview_polygon.finish(canvas);
    preview_polygon.finish(preview_canvas);
    ctx.strokeStyle = "rgb(200,33,33,0.25)";
    preview_ctx.strokeStyle = "rgb(200,33,33,0.25)";
}

//show notifications function for main task
function showPopupMessage_m(message, duration = 3000, color = "blue") {
    const popup = document.querySelector('.supawrappah #feedback_main');
    popup.textContent = message;
    popup.className = 'popup';
    popup.classList.add('show');
    popup.classList.add(color);
    setTimeout(() => {
        popup.classList.remove('show');
    }, duration);
}

function check_results() {
    console.log('check results');
    if (point_list.length < 5 && polygon_list.length >= 1) {
        showPopupMessage_m('Please use more details.');
        // document.getElementById('feedback_main').style.display = 'block';
        // document.getElementById('btn_no_tree').style.display = 'inline';
        return;
    }
    if (polygon_list.length < 1) {
        showPopupMessage_m('Finish the polygon by double clicking.');
        // document.getElementById('feedback_main').style.display = 'block';
        // document.getElementById('btn_no_tree').style.display = 'inline';
        return;
    } else {
        // document.getElementById('feedback_main').style.display = 'none';
        // ref polygon an turf-datenstruktur anpassen
        let arr1 = [];
        for (i = 0; i < ref_polys[cur_num].x.length; i++) {
            arr1.push([ref_polys[cur_num].x[i], ref_polys[cur_num].y[i]])
        };
        arr1.push([ref_polys[cur_num].x[0], ref_polys[cur_num].y[0]])
        var poly_1 = turf.polygon([arr1]);

        // label polygon an turf-datenstruktur anpassen
        let arr2 = [];
        for (i = 0; i < polygon_list[0].points.length; i++) {
            arr2.push([polygon_list[0].points[i].x, polygon_list[0].points[i].y])
        };
        arr2.push([polygon_list[0].points[0].x, polygon_list[0].points[0].y])
        var poly_2 = turf.polygon([arr2]);

        var intersect = turf.intersect(poly_1, poly_2);
        var union = turf.union(poly_1, poly_2);
        if (intersect == null) {
            iou.push(0);
        } else {
            var area_intersect = turf.area(intersect);
            var area_union = turf.area(union);
            if (area_intersect / area_union < 1) {
                iou.push(area_intersect / area_union);
            } else {
                iou.push(1);
            }
        }
        console.log(iou)

        // dann weiter
        points_inside = 0;
        points_outside = 0;
        for (i = 0; i < point_list.length; i++) {
            if (point_in_bbox(point_list[i])) {
                points_inside += 1;
            } else {
                points_outside += 1;
            }
        }

        // new iteration
        current_iteration += 1;

        // submit data to server
        send_data_main(current_iteration);

        // change progress
        document.getElementById('job_progress').innerHTML = "Job " + String(current_iteration + 1) + " / " + totalJobsLabel;

        // load new strip
        php_initializator(false);
        clear_canvas(canvas_u);
        clear_canvas(canvas_u_2);
        clear_canvas(canvas_c);
        clear_canvas(document.getElementById('canvas_back_m_2'));
        polygon_list = [];
        point_list = [];
        line_list = [];
        new_polygon = false;

        if (current_iteration == 5) {
            // change buttons
            // document.getElementById('feedback_main').style.display = 'none';
            document.getElementById('btn_no_tree').disabled = true;
            document.getElementById('btn_main_done').disabled = true;
            document.getElementById('btn_next').disabled = false;
            document.getElementById('job_progress').style.display = 'none';

            // disable user interaction on canvas
            canvas_u.style.pointerEvents = "none";
            canvas_c.style.pointerEvents = "none";
            ctx_u.fillStyle = "rgba(0, 0, 0, 0.5)";
            ctx_u.fillRect(0, 0, canvas_u.width, canvas_u.height);
            ctx_c.fillStyle = "rgba(0, 0, 0, 0.5)";
            ctx_c.fillRect(0, 0, canvas_u.width, canvas_u.height);
            ctx_u.font = "150px Roboto";
            ctx_u.fillStyle = "white";
            ctx_u.textAlign = "center";
            ctx_u.fillText("Work done!", canvas_u.width / 2, canvas_u.height / 2);
        } else {
            scrollCanvasIntoView('#pg_2_3');
        }
    }
}

var skipped_imgs = 0;

function no_tree() {
    // document.getElementById('feedback_main').style.display = 'none';

    if (circle_list.length == 0) {
        clear_canvas(canvas_u);
        clear_canvas(canvas_c);
        php_initializator(true);
        skipped_imgs += 1;
        started_labeling = false;
        new_polygon = false;
        send_data_skipped();
    } else {
        // document.getElementById('feedback_main').style.display = 'block';
        showPopupMessage_m('Delete all circles first. Abusing this button will influence your payment.');
    }
}

function point_in_bbox(point) {
    x = point.x;
    y = point.y;
    var bbox = {
        x: local_bboxes[cur_num][0] * (1 - xy_var),
        y: local_bboxes[cur_num][2] * (1 - xy_var),
        width: Math.abs(local_bboxes[cur_num][1] - local_bboxes[cur_num][0]) * (1 + 4 * xy_var),
        height: Math.abs(local_bboxes[cur_num][3] - local_bboxes[cur_num][2]) * (1 + 4 * xy_var)
    }
    return bbox.x <= x && x <= bbox.x + bbox.width &&
        bbox.y <= y && y <= bbox.y + bbox.height;
}
