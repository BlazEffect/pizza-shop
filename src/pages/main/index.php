<?php
require_once '../php/autoload.php';

use models\CatalogModel;

$catalogModel = new CatalogModel();
$products = $catalogModel->getPopularProducts();
?>

<section class="main__banners banners">
    <div class="banners__wrapper">
        <div class="banner__inner banner" data-index="1">
            <img class="banner__background" src="/assets/images/banners/banner-1.jpg" alt="">
        </div>

        <div class="banner__inner banner" data-index="2">
            <img class="banner__background" src="/assets/images/banners/banner-2.png" alt="">
        </div>

        <div class="banner__inner banner" data-index="3">
            <img class="banner__background" src="/assets/images/banners/banner-3.jpg" alt="">
        </div>
    </div>

    <span class="banners__arrow-next"></span>
    <span class="banners__arrow-prev"></span>
</section>

<section class="main__products popular-products">
    <div class="popular-products__container">
        <h2 class="popular-products__header">Популярные товары</h2>

        <div class="popular-products__wrapper">
            <? foreach ($products as $product): ?>
                <div class="product__inner product" data-id="<?=$product['id']?>">
                    <a href="#" class="product__link">
                        <img class="product__background" src="<?=$product['photoPath']?>" alt="">

                        <p class="product__name"><?=$product['name']?></p>
                    </a>

                    <div class="product__content">
                        <p class="product__content-text"><?=$product['description']?></p>
                    </div>

                    <div class="product__price">
                        <p><?=$product['price']?> <span>&#8381;</span></p>
                    </div>

                    <div class="product__buttons">
                        <div class="product__counter">
                            <span class="product__counter-minus">-</span>
                            <input type="text" class="product__counter-input" value="1">
                            <span class="product__counter-plus">+</span>
                        </div>

                        <button type="button" class="product__add-button">В корзину</button>
                    </div>
                </div>
            <? endforeach; ?>
        </div>
    </div>
</section>

<script defer type="text/javascript" src="/assets/js/main.min.js"></script>
