const staticTitle = 'Pizza&hungry интернет магазин';

export const routes = {
    '/': {
        page: '/main/index.php',
        title: `Главная | ${staticTitle}`,
    },
    '/catalog': {
        page: '/catalog/index.php',
        title: `Каталог | ${staticTitle}`,
    },
    '/about': {
        page: '/company/index.html',
        title: `О нас | ${staticTitle}`,
    },
    '/help': {
        page: '/help/index.html',
        title: `Доставка и оплата | ${staticTitle}`,
    },
    '/services': {
        page: '/services/index.html',
        title: `Услуги | ${staticTitle}`,
    },
    '/news': {
        page: '/news/index.php',
        title: `Новости | ${staticTitle}`,
    },
    '/contacts': {
        page: '/contacts/index.html',
        title: `Контакты | ${staticTitle}`,
    },
    '/admin/products': {
        page: '/admin/products/index.php',
        title: 'Каталог',
    },
    '/admin/products/edit': {
        page: '/admin/products/edit.php',
        title: 'Каталог',
    },
};
