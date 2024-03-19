// object class for points
class point {
    constructor(number, x, y) {
        this.number = number;
        this.x = x;
        this.y = y;
    }
    draw(canvas) {
        let ctx = canvas.getContext("2d");
        ctx.fillStyle = "rgb(255,0,0)";
        ctx.fillRect(this.x - 5, this.y - 5, 10, 10);
    }
}

// obejct class for lines
class line {
    constructor(number, p1, p2) {
        this.number = number;
        this.point1 = p1;
        this.point2 = p2;
    }

    draw(canvas) {
        let ctx = canvas.getContext("2d");
        ctx.strokeStyle = "rgb(200,33,33)";
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(this.point1.x, this.point1.y);
        ctx.lineTo(this.point2.x, this.point2.y);
        ctx.closePath();
        ctx.stroke();
    }
}

// object class for polygons
class polygon {
    constructor(number, number_points, points) {
        this.number = number;
        this.number_points = number_points;
        this.points = points;
    }
    finish(canvas) {
        let ctx = canvas.getContext("2d");
        ctx.fillStyle = "rgb(255,33,33,0.2)";
        // draw last line
        draw_line(canvas, this.points[this.points.length - 1], this.points[0])
        // fill polygon
        ctx.beginPath();
        ctx.moveTo(this.points[0].x, this.points[0].y);
        for (let j = 0; j < this.number_points; j++) {
            ctx.lineTo(this.points[j].x, this.points[j].y);
        }
        ctx.closePath();
        ctx.fill();
    }
}

// object class for circles
class circle {
    constructor(number, x, y, radius) {
        this.number = number;
        this.x = x;
        this.y = y;
        this.radius = radius;
    }
    // separate draw and fill methods in order to use them independently of each other
    draw(canvas) {
        let ctx = canvas.getContext("2d");
        ctx.moveTo(this.x, this.y);
        ctx.beginPath();
        ctx.lineWidth = 3;
        ctx.arc(this.x, this.y, this.radius, 0, 2 * Math.PI);
        ctx.stroke();

    }
    fill(canvas, style) {
        let ctx = canvas.getContext("2d");
        ctx.moveTo(this.x, this.y);
        ctx.beginPath();
        ctx.lineWidth = 3;
        ctx.arc(this.x, this.y, this.radius, 0, 2 * Math.PI);
        if (style == undefined) {       // if no style value is passed use standard values
            ctx.fillStyle = "rgb(255,33,33,0.1)";
        }
        else { ctx.fillStyle = style }
        ctx.fill();
    }
}