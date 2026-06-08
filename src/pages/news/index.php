<?php
require_once '../php/autoload.php';

use models\NewsModel;

$newsModel = new NewsModel();
$news = $newsModel->getAll();
?>

<section class="main__catalog catalog-products">
    <div class="catalog-products__container">
        <div class="catalog-products__wrapper">
            <? foreach ($news as $new): ?>
                <div class="product__inner product" data-id="<?=$new['id']?>">
                    <a href="#" class="product__link">
                        <img class="product__background" src="<?=$new['photoPath']?>" alt="">

                        <p class="product__name"><?=$new['name']?></p>
                    </a>

                    <div class="product__content">
                        <? $previewText = mb_substr($new['description'], 0, 100)?>
                        <p class="product__content-text"><?=$previewText?>...</p>
                    </div>
                </div>
            <? endforeach; ?>
        </div>
    </div>
</section>

<script defer type="text/javascript" src="/../assets/js/main.min.js"></script>
