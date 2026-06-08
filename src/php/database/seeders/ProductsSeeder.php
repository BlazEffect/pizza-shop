<?php

namespace database\seeders;

use interface\DataBaseProviderInterface;

class ProductsSeeder
{
    public function up(DataBaseProviderInterface $provider)
    {
        include_once __DIR__.'/../../config/settings.php';

        $connection = $provider->getConnection();

        $data = [
            [
                'name' => 'Пицца со страчателлой',
                'description' => '',
                'price' => '820',
                'photoPath' => '/assets/images/products/strachatella.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Mar Nero',
                'description' => '',
                'price' => '820',
                'photoPath' => '/assets/images/products/mar_nero.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Маргарита Bello',
                'description' => '',
                'price' => '588',
                'photoPath' => '/assets/images/products/margarita_bello.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Сливочный лосось',
                'description' => '',
                'price' => '790',
                'photoPath' => '/assets/images/products/creamy_salmon.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Letto',
                'description' => '',
                'price' => '650',
                'photoPath' => '/assets/images/products/letto.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца с грушей и дорблю',
                'description' => '',
                'price' => '780',
                'photoPath' => '/assets/images/products/with_pear_and_dorblu.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Хантер',
                'description' => '',
                'price' => '599',
                'photoPath' => '/assets/images/products/hunter.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Каперсоне',
                'description' => '',
                'price' => 299,
                'photoPath' => '/assets/images/products/capersone.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Дьябло',
                'description' => '',
                'price' => 679,
                'photoPath' => 'assets/images/products/diablo.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Мексиканка',
                'description' => '',
                'price' => 599,
                'photoPath' => '/assets/images/products/mexican.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Карри',
                'description' => '',
                'price' => 899,
                'photoPath' => '/assets/images/products/curry.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Хантер Делюкс',
                'description' => '',
                'price' => 1249,
                'photoPath' => '/assets/images/products/hunter_deluxe.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Сырная',
                'description' => '',
                'price' => 349,
                'photoPath' => '/assets/images/products/cheese.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Кальцоне Цыпленок-бекон',
                'description' => '',
                'price' => 689,
                'photoPath' => '/assets/images/products/calzone_chicken-bacon.jpeg	',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Греческая',
                'description' => '',
                'price' => 569,
                'photoPath' => '/assets/images/products/greek.jpeg',
                'count' => 0,
                'popular' => 0
            ],
            [
                'name' => 'Пицца Пепперони',
                'description' => '',
                'price' => 429,
                'photoPath' => '/assets/images/products/pepperoni.jpeg',
                'count' => 0,
                'popular' => 0
            ]
        ];

        foreach ($data as $items) {
            $sql = "INSERT INTO products (name, price, count, popular, description, photopath) 
            VALUES (
                    '".$items["name"]."', '".$items["price"]."', '".$items["count"]."', 
                    '".$items["popular"]."', '".$items["description"]."', 
                    '".$items["photoPath"]."'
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
