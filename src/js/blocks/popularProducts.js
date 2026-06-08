import {addBasketProduct, getBasketProducts} from "../modules/basket.js";

/* Popular products block */

const popularProductsCounter = $('.popular-products .product__counter .product__counter-input');

const popularProductsMinusButton = $('.popular-products .product__counter .product__counter-minus');
const popularProductsPlusButton = $('.popular-products .product__counter .product__counter-plus');

const popularProductsAddBasketButton = $('.popular-products .product__buttons .product__add-button');

$.each(popularProductsCounter, (index, counterInput) => {
    $(counterInput).on('change', () => {
        const counterInputValue = counterInput.value;

        if (counterInputValue.replace(/\s/g, '').length === 0 || isNaN(counterInputValue)) {
            return false;
        }
    });
});

$.each(popularProductsMinusButton, (index, minusButton) => {
    $(minusButton).on('click', () => {
        const productCounter = $(minusButton).closest('.product__counter').find('.product__counter-input');

        if (productCounter.val() - 1 !== 0) {
            productCounter.val(parseInt(productCounter.val()) - 1);
        }
    });
});

$.each(popularProductsPlusButton, (index, plusButton) => {
    $(plusButton).on('click', () => {
        const productCounter = $(plusButton).closest('.product__counter').find('.product__counter-input');

        productCounter.val(parseInt(productCounter.val()) + 1);
    });
});

$.each(popularProductsAddBasketButton, (index, addBasketButton) => {
    $(addBasketButton).on('click', () => {
        const product = $(addBasketButton).closest('.product');

        if(!$(product).hasClass('product-in-basket')){
            const productId = $(product).attr('data-id');
            const productName = $(product).find('.product__name').html();
            const productPrice = parseInt($(product).find('.product__price > p').html());
            const productCount = $(product).find('.product__counter-input').val();

            const productInfo = {[productId]: {name: productName, price: productPrice, count: productCount}};

            $(product).find('.product__counter').css('display', 'none');
            product.addClass('product-in-basket');
            $(addBasketButton).html('В корзине');

            addBasketProduct(productInfo);
        }
    });
});

const products = getBasketProducts();

$.each(products, function(id, product){
    const htmlProduct = $('.product[data-id="' + id + '"]');

    htmlProduct.addClass('product-in-basket');
    htmlProduct.find('.product__counter').css('display', 'none');
    $(htmlProduct).find('.product__add-button').html('В корзине');
})
