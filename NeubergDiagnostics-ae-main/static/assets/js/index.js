
(function () {
    var canvas = document.getElementById('quakeCanvas');

    // Create our Planetary.js planet and set some initial values;
    // we use several custom plugins, defined at the bottom of the file
    var planet = planetaryjs.planet();
    planet.loadPlugin(autocenter({
        extraHeight: -120
    }));
    planet.loadPlugin(autoscale({
        extraHeight: -120
    }));
    planet.loadPlugin(planetaryjs.plugins.earth({
        topojson: {
            file:  window.location.origin+'/neuberg/website/static/assets/js/world-110m.json'
        },
        oceans: {
            fill: '#673f95'
        },
        land: {
            fill: '#f79621'
        },
        borders: {
            stroke: 'transparent'
        }
    }));
    planet.loadPlugin(planetaryjs.plugins.pings());

    /*planet.loadPlugin(planetaryjs.plugins.zoom({
        scaleExtent: [50, 5000]
    }));*/
    planet.loadPlugin(planetaryjs.plugins.drag({
        onDragStart: function (e) {
            this.plugins.autorotate.pause();
        },
        onDragEnd: function () {
            this.plugins.autorotate.resume();
        }
    }));
    planet.loadPlugin(autorotate(2));
    planet.loadPlugin(planetaryjs.plugins.objects());
    planet.draw(canvas);


 d3.json( window.location.origin+'/neuberg/website/static/assets/js/year_quakes_small.json', function (err, data) {
        if (err) {
            alert("Problem loading the quake data.");
            return;
        }
        //console.log(data);
        var temp;
        data.forEach(element => {
            temp = document.createElement('div');
            //temp.innerHTML = element.lat + ' and ' + element.lng;
            var _id = document.getElementById('locations').appendChild(temp);

                var lat = element.lat;
                var lng = element.lng;
                var color = "#FFFFFF";
                var angle = 4;
                planet.plugins.objects.add(lng, lat, {
                    imagesrc: window.location.origin+'/neuberg/website/static/assets/images/mapmarker.png',
                    imageheight:29,
                    imagewidth:20

                });


        });
});



/* defining locations to display.
   Each position must have a key, an alpha and delta position (or x and y if you want to display a static location).
   Any additional key can be reached via callbacks functions.
*/

    /* defining locations to display.
       Each position must have a key, an alpha and delta position (or x and y if you want to display a static location).
       Any additional key can be reached via callbacks functions.
    */





    // Plugin to resize the canvas to fill the window and to
    // automatically center the planet when the window size changes
    function autocenter(options) {
        options = options || {};
        var needsCentering = false;
        var globe = null;

        var resize = function () {
            var width = window.innerWidth + (options.extraWidth || 0);
            var height = window.innerHeight + (options.extraHeight || 0);
            globe.canvas.width = width;
            globe.canvas.height = height;
            globe.projection.translate([width / 2, height / 2]);
        };

        return function (planet) {
            globe = planet;
            planet.onInit(function () {
                needsCentering = true;
                d3.select(window).on('resize', function () {
                    needsCentering = true;
                });
            });

            planet.onDraw(function () {
                if (needsCentering) {
                    resize();
                    needsCentering = false;
                }
            });
        };
    };

    // Plugin to automatically scale the planet's projection based
    // on the window size when the planet is initialized
    function autoscale(options) {
        options = options || {};
        return function (planet) {
            planet.onInit(function () {
                var width = window.innerWidth + (options.extraWidth || 0);
                var height = window.innerHeight + (options.extraHeight || 0);
                planet.projection.scale(Math.min(width, height) / 2);
            });
        };
    };

    // Plugin to automatically rotate the globe around its vertical
    // axis a configured number of degrees every second.
    function autorotate(degPerSec) {
        return function (planet) {
            var lastTick = null;
            var paused = false;
            planet.plugins.autorotate = {
                pause: function () {
                    paused = true;
                },
                resume: function () {
                    paused = false;
                }
            };
            planet.onDraw(function () {
                if (paused || !lastTick) {
                    lastTick = new Date();
                } else {
                    var now = new Date();
                    var delta = now - lastTick;
                    var rotation = planet.projection.rotate();
                    rotation[0] += degPerSec * delta / 1000;
                    if (rotation[0] >= 180) rotation[0] -= 360;
                    planet.projection.rotate(rotation);
                    lastTick = now;
                }
            });
        };
    };



})();
