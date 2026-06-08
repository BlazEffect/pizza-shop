import { basketInit } from './modules/basket.js';

const routes = require('./route.js');

let app = '';

class App {
    constructor() {
        this.config = routes.routes;

        this.ui = {
            $body: $('body'),
            $content: $('.main')
        };

        this.bindHandlers();

        this.initModules();
    }

    /**
     * @param page
     */
    loadPage = function (page) {
        if (this.config[page]) {
            const url = this.config[page].page,
                pageTitle = this.config[page].title;

            $.get(url, (html) => {
                document.title = pageTitle;
                this.ui.$content.html(html);
            });
        }
    };

    /**
     * @param event
     * @param app
     */
    navigate(event, app) {
        event.stopPropagation();
        event.preventDefault();

        const page = $(event.target)
            .attr('href') || '/';

        if (!app.isCurrentPage(page)) {
            app.loadPage(page);
            history.pushState({ page: page }, '', page);
        }
    }

    /**
     * @param event
     * @param app
     */
    popState(event, app) {
        event.stopPropagation();
        event.preventDefault();

        const page = (event.state && event.state.page) || '/';

        app.loadPage(page);
    }

    bindHandlers() {
        let pageLoad = false;

        this.ui.$body.on('click', 'a[data-link="ajax"]', (event) => {
            this.navigate(event, this);
        });

        window.onpopstate = (event) => {
            this.popState(event, this);
        };

        if (!pageLoad) {
            const currentPage = document.location.pathname;

            this.loadPage(currentPage);
        }
    }

    /**
     * @param page
     *
     * @returns {boolean}
     */
    isCurrentPage(page) {
        const currentPage = document.location.pathname;

        return currentPage === page;
    }

    initModules() {
        basketInit();
    }
}

if (!(app instanceof App)) {
    app = new App();
}

import('./blocks/header.js');
import('./blocks/auth.js');
