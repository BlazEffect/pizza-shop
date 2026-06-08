const helper = require('../helper.js');

class Basket {
    constructor() {
        //this.countProducts = 0;

        this.initialization();
    }

    initialization() {
        if(helper.getCookie('basketProduct') === undefined){
            let date = new Date(Date.now() + 2678400);
            date = date.toUTCString();

            helper.setCookie('basketProduct', JSON.stringify({'countProducts': 0, 'products': {}}), {'max-age': date})
        }else{
            this.changeBasketCounter();
        }
    }

    addBasketProduct(productInfo) {
        const cookieCountProducts = $.parseJSON(helper.getCookie('basketProduct'));

        let date = new Date(Date.now() + 2678400);
        date = date.toUTCString();

        const basketProducts = this.getBasketProducts();
        Object.assign(basketProducts, productInfo);

        helper.setCookie('basketProduct', JSON.stringify({'countProducts': cookieCountProducts.countProducts + 1, 'products': basketProducts}), {'max-age': date})

        this.changeBasketCounter();
    }

    removeBasketProduct(productId) {
        const cookieCountProducts = $.parseJSON(helper.getCookie('basketProduct'));
        delete cookieCountProducts.products[productId];

        let date = new Date(Date.now() + 2678400);
        date = date.toUTCString();

        helper.setCookie('basketProduct', JSON.stringify({'countProducts': cookieCountProducts.countProducts - 1, 'products': cookieCountProducts.products}), {'max-age': date})

        this.changeBasketCounter();
    }

    getBasketProduct(productId) {
        const cookieCountProducts = $.parseJSON(helper.getCookie('basketProduct'));

        return cookieCountProducts.products[productId];
    }

    updateBasketProduct(productId, property, value){
        const cookieCountProducts = $.parseJSON(helper.getCookie('basketProduct'));

        cookieCountProducts.products[productId][property] = value;

        let date = new Date(Date.now() + 2678400);
        date = date.toUTCString();

        helper.setCookie('basketProduct', JSON.stringify({'countProducts': cookieCountProducts.countProducts, 'products': cookieCountProducts.products}), {'max-age': date})
    }

    getBasketProducts() {
        const cookieCountProducts = $.parseJSON(helper.getCookie('basketProduct'));

        return cookieCountProducts.products;
    }

    getBasketProductCounter() {
        const cookieCountProducts = $.parseJSON(helper.getCookie('basketProduct'));

        return cookieCountProducts.countProducts;
    }

    changeBasketCounter() {
        const cookieProductCounter = this.getBasketProductCounter();
        const htmlProductCounter = $('.header-basket .header-basket__product-counter > span');

        htmlProductCounter.html(cookieProductCounter);

        //this.countProducts = cookieProductCounter;
    }
}

let basket = new Basket();

export const basketInit = () => {
    if(!(basket instanceof Basket)){
        basket = new Basket();
    }
}

export const addBasketProduct = (productInfo) => {
    basket.addBasketProduct(productInfo);
}

export const updateBasketProduct = (productInfo, property, value) => {
    basket.updateBasketProduct(productInfo, property, value);
}

export const removeBasketProduct = (productId) => {
    basket.removeBasketProduct(productId);
}

export const getBasketProducts = () => {
    return basket.getBasketProducts();
}

export const getBasketProduct = (productId) => {
    basket.getBasketProducts(productId);
}
