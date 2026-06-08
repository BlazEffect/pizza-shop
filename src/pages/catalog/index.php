<?php
require_once '../php/autoload.php';

use models\CatalogModel;

$catalogModel = new CatalogModel();
$products = $catalogModel->getAll();
?>

<section class="main__catalog catalog-products">
    <div class="catalog-products__container">
        <div class="catalog-products__wrapper">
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

<script defer type="text/javascript" src="/../assets/js/main.min.js"></script>
