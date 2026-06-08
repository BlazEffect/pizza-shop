import {getBasketProducts, removeBasketProduct, updateBasketProduct} from "../modules/basket.js";


const headerBasketButton = $('.header-basket__link');
const basketPopup = $('.basket-popup');

const closeBasketButton = $('.basket-popup__close');

headerBasketButton.click((event) => {
    event.preventDefault();

    $('.darkening-main').css('display', 'block');

    addProducts();

    basketPopup.addClass('basket-popup--show');
});

closeBasketButton.click(() => {
    basketPopup.removeClass('basket-popup--show');

    $('.darkening-main').css('display', 'none');
});

function addProducts() {
    const products = getBasketProducts();
    const arrProducts = Object.keys(products);

    const basketProducts = $('.basket-popup__products');
    basketProducts.html('');

    if (arrProducts.length !== 0) {
        $('.order-block').css('display', 'block');
        $('.basket-popup__product-price').css('display', 'block');

        let amount = 0;

        if (arrProducts.length >= 12) {
            basketPopup.css('height', '80%');
            basketPopup.css('overflow-y', 'auto');
        }

        let counter = 1;

        $.each(products, (id, product) => {
            const htmlProducts = $(
                '<div class="basket-popup__product basket-product">'
                    + `<p class="basket-product__id">${counter}</p>`
                    + `<p class="basket-product__name">${product.name}</p>`
                    + `<p class="basket-product__price">${product.price}<span>&#8381;</span></p>`
                    + '<div class="product__buttons">\n'
                        + '<div class="product__counter">'
                            + '<span class="product__counter-minus">-</span>'
                            + `<input type="text" class="product__counter-input" value="${product.count}">`
                            + '<span class="product__counter-plus">+</span>'
                        + '</div>'
                    + '</div>'
                    + '<div class="basket-product__remove-product">'
                        + '<img src="/assets/images/header/trash-bin.png" alt="remove product">'
                    + '</div>'
                + '</div>',
            );

            basketProducts.append(htmlProducts);

            amount += product.price * product.count;

            counter++;
        });

        $('.basket-popup__product-price').html(`Всего ${amount} <span>&#8381;</span>`);

        registerHandlers();
    } else {
        $('.basket-popup__product-price').css('display', 'none');

        hideInputs();
    }
}

function hideInputs() {
    const orderUserInfo = $('.order-block');
    const basketProducts = $('.basket-popup__products');

    orderUserInfo.css('display', 'none');

    basketProducts.html('<p class="basket-empty">Ваша корзина пуста</p>');
}

function registerHandlers() {
    const basketProductRemoveButton = $('.basket-product__remove-product');

    const basketProductsCounter = $('.basket-popup .product__counter .product__counter-input');

    const basketProductsMinusButton = $('.basket-popup .product__counter .product__counter-minus');
    const basketProductsPlusButton = $('.basket-popup .product__counter .product__counter-plus');

    const basketOrder = $('.order-block');

    $.each(basketProductsCounter, (index, counterInput) => {
        $(counterInput).on('change', () => {
            const counterInputValue = counterInput.value;

            if (counterInputValue.replace(/\s/g, '').length === 0 || isNaN(counterInputValue)) {
                return false;
            }

            updateAmountPrice();
            updateProductCountBasket(parseInt($(counterInput).closest('.basket-product').find('.basket-product__id').html()), 'count', parseInt(counterInputValue));
        });
    });

    $.each(basketProductsMinusButton, (index, minusButton) => {
        $(minusButton).on('click', () => {
            const productCounter = $(minusButton).closest('.product__counter').find('.product__counter-input');

            if (productCounter.val() - 1 !== 0) {
                productCounter.val(parseInt(productCounter.val()) - 1);

                updateAmountPrice();
                updateProductCountBasket(parseInt($(minusButton).closest('.basket-product').find('.basket-product__id').html()), 'count', parseInt(productCounter.val()));
            }
        });
    });

    $.each(basketProductsPlusButton, (index, plusButton) => {
        $(plusButton).on('click', () => {
            const productCounter = $(plusButton).closest('.product__counter').find('.product__counter-input');

            productCounter.val(parseInt(productCounter.val()) + 1);

            updateAmountPrice();
            updateProductCountBasket(parseInt($(plusButton).closest('.basket-product').find('.basket-product__id').html()), 'count', parseInt(productCounter.val()));
        });
    });

    $.each(basketProductRemoveButton, (index, removeButton) => {
        $(removeButton).on('click', () => {
            const currentProduct = $(removeButton).closest('.basket-product');
            const productCounter = basketPopup.find('.basket-product__id').html();

            currentProduct.remove();

            removeBasketProduct(parseInt(productCounter));

            updateAmountPrice();
            updateProductsList(currentProduct.find('.basket-product__id').html());

            if ($('.basket-popup .basket-popup__product').length < 12) {
                basketPopup.css('height', 'max-content');
                basketPopup.css('overflow-y', 'inherit');
            }

            if ($('.basket-popup .basket-popup__product').length === 0) {
                $('.basket-popup__product-price').css('display', 'none');

                hideInputs();
            }
        });
    });

    basketOrder.submit(function(event){
        event.preventDefault();

       $.ajax({
           url: '/mail.php',
           method: 'post',
           dataType: 'json',
           data: $(this).serialize(),
           success: function(data){
                console.log(data);
           }
       });

        closeBasketButton.trigger('click');
    });
}

function updateAmountPrice() {
    const products = $('.basket-popup .basket-popup__product');

    let amount = 0;

    $.each(products, (index, product) => {
        const price = $(product).find('.basket-product__price').html();
        const count = $(product).find('.product__counter-input').val();

        amount += parseInt(price) * parseInt(count);
    });

    $('.basket-popup__product-price').html(`Всего ${amount} <span>&#8381;</span>`);
}

function updateProductCountBasket(index, property, countProduct) {
    updateBasketProduct(index, property, countProduct);
}

function updateProductsList(productId) {
    const product = $(`.product[data-id="${productId}"]`);

    if (product.length !== 0) {
        product.removeClass('product-in-basket');
        product.find('.product__counter').css('display', 'block');
        product.find('.product__add-button').html('В корзину');
    }
}
