import gulp from 'gulp';
import config from '../config.js';

const html = () => (
    gulp.src(`${config.src.html}/**/*`, {base: './src/pages/'})
        .pipe(gulp.dest(config.dist.html))
);

const php = () => (
    gulp.src(`${config.src.root}/php/**/*`, {base: './src/php/'})
        .pipe(gulp.dest(`${config.dist.root}/php/`))
);

export const htmlBuild = gulp.parallel(html, php);

export const htmlWatch = () => {
    gulp.watch(`${config.src.html}/**/*`, html);
    gulp.watch(`${config.src.root}/php/**/*`, php);
};
