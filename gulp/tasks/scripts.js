import gulp from 'gulp';
import browserify from 'browserify';
import source from 'vinyl-source-stream';
import buffer from 'vinyl-buffer';
import sourcemaps from 'gulp-sourcemaps';
import uglify from 'gulp-uglify';
import gulpif from 'gulp-if';
import _ from "browser-sync/dist/lodash.custom.js";
import config from '../config.js';
import tap from "gulp-tap";

export const scriptsBuild = () => {
    _.each(['main', 'app', 'jquery'], function (fileName) {
        if(fileName === 'jquery'){
            gulp.src(`${config.src.js}/${fileName}.min.js`)
                .pipe(gulp.dest(config.dist.js))
        }else{
            browserify(`${config.src.js}/${fileName}.js`, {debug: true})
                .transform('babelify', {presets: ['@babel/preset-env']})
                .bundle()
                .on('error', function browserifyError(error) {
                    console.log(error.stack);
                    this.emit('end');
                })
                .pipe(source(`${fileName}.min.js`))
                .pipe(buffer())
                .pipe(gulpif(config.isDev, sourcemaps.init({loadMaps: true})))
                .pipe(gulpif(config.isProd, uglify()))
                .pipe(gulpif(config.isDev, sourcemaps.write()))
                .pipe(gulp.dest(config.dist.js))
        }
    })

    return new Promise(function(resolve, reject) {
        resolve();
    });
};

export const scriptsWatch = () => gulp.watch(`${config.src.js}/**/*.js`, scriptsBuild);