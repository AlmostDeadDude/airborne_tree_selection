reference_string = '[{"number":1,"number_points":14,"points":[{"number":1,"x":300,"y":393.359375},{"number":2,"x":333,"y":346.359375},{"number":3,"x":370,"y":329.359375},{"number":4,"x":360,"y":288.359375},{"number":5,"x":359,"y":270.359375},{"number":6,"x":336,"y":262.359375},{"number":7,"x":327,"y":250.359375},{"number":8,"x":297,"y":245.359375},{"number":9,"x":275,"y":239.359375},{"number":10,"x":230,"y":246.359375},{"number":11,"x":208,"y":301.359375},{"number":12,"x":207,"y":320.359375},{"number":13,"x":212,"y":346.359375},{"number":14,"x":254,"y":385.359375}]}]';
reference_polygon = JSON.parse(reference_string);

class intersection {
    constructor(no_ref, no_user, distances_center, difference_radius) {
        this.n_ref = no_ref;
        this.n_user = no_user;
        this.d_c = distances_center;
        this.d_r = difference_radius;
    }
}

function get_polygon_centroid(pts) {
    var first = pts[0],
        last = pts[pts.length - 1];
    if (first.x != last.x || first.y != last.y) pts.push(first);
    var twicearea = 0,
        x = 0,
        y = 0,
        nPts = pts.length,
        p1, p2, f;
    for (var i = 0, j = nPts - 1; i < nPts; j = i++) {
        p1 = pts[i];
        p2 = pts[j];
        f = p1.x * p2.y - p2.x * p1.y;
        twicearea += f;
        x += (p1.x + p2.x) * f;
        y += (p1.y + p2.y) * f;
    }
    f = twicearea * 3;
    return {
        x: x / f,
        y: y / f
    };
}

//show notifications function for prep task
function showPopupMessage(message, duration = 3000, color = "blue") {
    const popup = document.querySelector('.supawrappah #feedback_prep');
    popup.textContent = message;
    popup.className = 'popup';
    popup.classList.add('show');
    popup.classList.add(color);
    setTimeout(() => {
        popup.classList.remove('show');
    }, duration);
}



function check_reference() {
    console.log('check reference');
    // show feedback
    // document.getElementById('feedback_prep').style.display = 'block';

    //  --- check different cases ---
    // too few points
    if (point_list.length < 6) {
        showPopupMessage('Please label the polygon more detailed (use more points).')
        return;
    }

    // -- check if center of gravity is nearby --
    // calculate center of gravity for polygon
    try {
        centroid_ref = get_polygon_centroid(reference_polygon[0].points);
        centroid_user = get_polygon_centroid(polygon_list[0].points);
        centroid_distance = distance_points(centroid_ref.x, centroid_ref.y, centroid_user.x, centroid_user.y);
    } catch {
        showPopupMessage('Finish the polygon through double click first.')
        return;
    }

    if (centroid_distance > 10) {
        showPopupMessage('Please label the polygon more detailed (geometry is off).')
        return;
    }


    // if everything#s fine
    showPopupMessage('Good job!', 3000, 'green');
    document.getElementById("btn_next").disabled = false;
    document.getElementById("btn_prep_done").disabled = true;
    send_data_prep();
    new_polygon = false;
    polygon_list = [];
    point_list = [];
    line_list = [];
    tutorial_finished = true;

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
    ctx_u.fillText("☺", canvas_u.width / 2, canvas_u.height / 2);
    if (typeof lockPrepWorkspace === 'function') {
        lockPrepWorkspace();
    }
    if (typeof closePrepWorkspace === 'function') {
        closePrepWorkspace();
    }


}


function circleIntersect(x0, y0, r0, x1, y1, r1) {
    return Math.hypot(x0 - x1, y0 - y1) <= r0 + r1;
}

function distance_points(x0, y0, x1, y1) {
    return Math.hypot(x0 - x1, y0 - y1)
}
