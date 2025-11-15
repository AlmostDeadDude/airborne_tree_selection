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

//when the absolute positioned header is scrolled away, the sidebar goes to the top = 0
//when the header is scrolled back, the sidebar goes back to the top = 43px
//so we just check if scroll is > 43px 
function check_scroll() {
    if (document.body.scrollTop > 43 || document.documentElement.scrollTop > 43) {
        document.getElementById("sidebar").style.top = "0";
    } else {
        document.getElementById("sidebar").style.top = "43px";
    }
}
//when the page is scrolled, we check if the sidebar should be moved
window.onscroll = function () {
    check_scroll()
};



var coll = document.getElementsByClassName("c_collapsible");
var ij;

for (ij = 0; ij < coll.length; ij++) {
    coll[ij].addEventListener("click", function () {
        this.classList.toggle("c_active");
        content_c = this.nextElementSibling;
        content_c.style.display = "block";
        if (content_c.style.maxHeight) {
            content_c.style.maxHeight = null;
            content_c.style.display = "none";
        } else {
            content_c.style.maxHeight = content_c.scrollHeight + "px";
        }
    });
}



//adjust wrapper height
function adjust_wrappers_height() {
    // First we get the viewport height and we multiple it by 1% to get a value for a vh unit
    let vh = window.innerHeight * 0.01;
    // Then we set the value in the --vh custom property to the root of the document
    document.documentElement.style.setProperty('--vh', `${vh}px`);

    document.querySelectorAll('.wrapper').forEach(function (wrapper) {
        let parentBox = wrapper.parentElement.getBoundingClientRect();
        //our supawrappah takes a full screen width and height
        //it has to contain two wrappers, which are squares
        //so their width and height are to be computed in a way, so that they never overlap or overflow the screeen no matter what screen size is
        //there also should be some space left between the wrappers and on top of the screen
        //we can do it with cases, where we compare the width and height of supawrappah
        //case 1: simple portrait case: width < height/2 - we stack the wrappers vertically 
        //case 2: simple landscape case: height < width/2 - we stack the wrappers horizontally
        //case 3: everything else, so basically something more like a square - we stack the wrappers in the direction where we have more space but we are careful to not overlap/overflow the screen
        //we also only want it to happen on mobile platforms, which we define as width < 640px or height < 640px in landscape (width > height)
        //so first check is if we are on mobile (we actually only care about screen size)
        // let orientation = screen.orientation.type;//not good enough for desktop non-fullscreens 
        let orientation = window.innerWidth > window.innerHeight ? 'landscape' : 'portrait';
        let mobileCondition;
        if (orientation === 'portrait') {
            if (window.innerWidth <= 640) {
                console.log('mobile portrait');
                mobileCondition = true;
            } else {
                console.log('desktop portrait');
                mobileCondition = false;
            }
        } else {
            if (window.innerHeight <= 640) {
                console.log('mobile landscape');
                mobileCondition = true;
            } else {
                console.log('desktop landscape');
                mobileCondition = false;
            }
        }

        console.log(mobileCondition);
        console.log(`%cwidth:${parentBox.width}, height:${parentBox.height}`, 'color:green');
        //case 1
        if (mobileCondition && parentBox.width + 45 < parentBox.height / 2) { //45 comes from 10 - padding times 2 for both wrappers, 30 - space for close button on top and 5 - extra space under close button
            wrapper.style.width = parentBox.width - 10 + 'px'; //10 is parent padding times 2
            wrapper.style.height = parentBox.width - 10 + 'px';
            console.log('case 1');
            console.log(wrapper.style.width);
            return;
        }
        //case 2
        if (mobileCondition && parentBox.height + 45 < parentBox.width / 2) {
            wrapper.style.width = parentBox.height - 10 + 'px'; //10 is parent padding times 2
            wrapper.style.height = parentBox.height - 10 + 'px';
            console.log('case 2');
            console.log(wrapper.style.width);
            return;
        }
        //case 3
        if (mobileCondition) {
            console.log('case 3');
            //in this case we find the larger dimention of the parent box and set our wrappers to be half of that - padding etc.
            wrapper.style.width = Math.max(parentBox.height, parentBox.width) / 2 - 45 + 'px'; //10 is parent padding times 2
            wrapper.style.height = Math.max(parentBox.height, parentBox.width) / 2 - 45 + 'px';
            console.log(wrapper.style.width);
            return;
        }

        //non-mobile case - use full width of the parent box smallest dimention
        console.log('non-mobile case');
        wrapper.style.width = Math.min(parentBox.width, parentBox.height) - 10 + 'px'; //10 is parent padding times 2
        wrapper.style.height = Math.min(parentBox.width, parentBox.height) - 10 + 'px';
    });
}
//adjust when window is resized
window.addEventListener('resize', adjust_wrappers_height);


const sw1 = document.getElementById('sw1');
const sw1_x = sw1.querySelector('.x');
const sw1_x_i = sw1_x.querySelector('i');
let prepWorkspaceLocked = false;

const sw2 = document.getElementById('sw2');
const sw2_x = sw2.querySelector('.x');
const sw2_x_i = sw2_x.querySelector('i');

function closePrepWorkspace() {
    sw1.classList.remove('active');
    document.body.classList.remove('noscroll');
    setTimeout(function () {
        document.getElementById('control-row').scrollIntoView({
            behavior: 'smooth',
        });
    }, 300);
}

function lockPrepWorkspace() {
    prepWorkspaceLocked = true;
    sw1.classList.add('locked');
}

sw1.addEventListener('click', function (e) {
    if (prepWorkspaceLocked) {
        e.preventDefault();
        return;
    }
    if (e.target !== sw1_x && e.target !== sw1_x_i && !sw1.classList.contains('active')) {
        e.preventDefault();
        sw1.classList.add('active');
        document.body.classList.add('noscroll');
        adjust_wrappers_height();
    }
});

sw1_x.addEventListener('click', function () {
    closePrepWorkspace();
});

sw2.addEventListener('click', function (e) {
    if (e.target !== sw2_x && e.target !== sw2_x_i && !sw2.classList.contains('active')) {
        e.preventDefault();
        sw2.classList.add('active');
        document.body.classList.add('noscroll');
        adjust_wrappers_height();
    }
});

sw2_x.addEventListener('click', function () {
    sw2.classList.remove('active');
    document.body.classList.remove('noscroll');
    //also scroll submit btn into view
    setTimeout(function () {
        document.getElementById('control-row').scrollIntoView({
            behavior: 'smooth',
        });
    }, 300);
});
