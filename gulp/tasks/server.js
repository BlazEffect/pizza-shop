import browserSync from 'browser-sync';
import config from '../config.js';

const server = (callback) => {
    browserSync.create().init({
        proxy: 'pizza-shop.local',
        files: [
            `${config.dist.html}/*.{html, php}`,
            `${config.dist.css}/*.css`,
            `${config.dist.js}/*.js`,
            {
                match: `${config.dist.images}/**/*`,
                fn() {
                    this.reload();
                },
            },
        ],
        open: true,
        notify: false,
    });

    callback();
};

export default server;
