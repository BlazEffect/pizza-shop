<?php

namespace database\seeders;

use interface\DataBaseProviderInterface;

class NewsSeeder
{
    public function up(DataBaseProviderInterface $provider)
    {
        include_once __DIR__.'/../../config/settings.php';

        $connection = $provider->getConnection();

        $data = [
            [
                'name' => 'Новое меню: Пиццерия "Pizza&hungry" представляет уникальные сочетания вкусов!',
                'description' => 'Пиццерия "Pizza&hungry" рада представить свое новое меню, в котором каждая пицца стала еще более изысканной и уникальной. Теперь вы сможете насладиться необычными сочетаниями ингредиентов, которые подарят вам незабываемые вкусовые ощущения. Закажите пиццу прямо сейчас и откройте для себя новые гастрономические впечатления!',
                'photoPath' => '/assets/images/products/strachatella.jpeg',
            ],
            [
                'name' => 'Бесплатная доставка: Пиццерия "Pizza&hungry" радует своих клиентов новой акцией!',
                'description' => 'Теперь заказать пиццу в пиццерии "Pizza&hungry" стало еще выгоднее! Мы рады объявить о запуске акции - бесплатная доставка для всех наших клиентов. Теперь вы можете насладиться свежей, аппетитной пиццей прямо у себя дома, не платя ни копейки за доставку. Не упустите эту возможность и оформите свой заказ уже сегодня!',
                'photoPath' => '/assets/images/products/mar_nero.jpeg',
            ],
            [
                'name' => 'Вечерние скидки: Пиццерия "Pizza&hungry" радует своих гурманов особыми предложениями!',
                'description' => 'Для наших постоянных гостей пиццерия "Pizza&hungry" приготовила особые вечерние скидки! Теперь с 18:00 до 21:00 вы можете заказать пиццу со скидкой 20% на всю меню. Не упустите шанс насладиться нашими вкусными пиццами по особо привлекательной цене. Приходите к нам вечером и погрузитесь в мир истинного гастрономического удовольствия!',
                'photoPath' => '/assets/images/products/margarita_bello.jpeg',
            ],
            [
                'name' => 'Фестиваль пиццы: Пиццерия "Pizza&hungry" приглашает на грандиозное событие!',
                'description' => 'С нетерпением ждем вас на грандиозном фестивале пиццы, который пройдет в пиццерии "Pizza&hungry"! Мы собрали лучших поваров, чтобы представить вам самые изысканные и необычные виды пиццы. Вас ожидают мастер-классы, конкурсы',
                'photoPath' => '/assets/images/products/creamy_salmon.jpeg',
            ],
        ];

        foreach ($data as $items) {
            $sql = "INSERT INTO news (name, description, photopath) 
            VALUES (
                    '".$items["name"]."', '".$items["description"]."', '".$items["photoPath"]."'
                )";

            $query = $connection->query($sql);

            if ($query) {
                print_r("Запись ".$items["name"]." создана\n");
            } else {
                print_r('Ошибка '.$connection->errorCode()."\n");
            }
        }
    }
}
