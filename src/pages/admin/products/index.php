<?php
require_once '../../php/autoload.php';

use models\CatalogModel;

$catalogModel = new CatalogModel();
$products = $catalogModel->getAll();
?>

<section class="list-products">
    <div class="list-products__container">
        <div class="list-products__wrapper">
            <ul class="list-products__items products-items">
                <? foreach ($products as $product): ?>
                   <li class="product-item__item">
                       <div>
                           <?=$product['name']?>
                       </div>

                       <div>
                           <a href="/admin/products/edit?id=<?= $product['id'] ?>" data-link="ajax">Изменить</a>
                           <a href="/admin/products/delete" data-link="ajax">Удалить</a>
                       </div>
                   </li>
                <?endforeach;?>
            </ul>
        </div>
    </div>
</section>
