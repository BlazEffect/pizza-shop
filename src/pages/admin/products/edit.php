<?php
require_once '../../php/autoload.php';

use models\CatalogModel;

$catalogModel = new CatalogModel();

$id = $_GET['id'] ?? null;
if (!$id) {
    die('Не передан ID товара');
}

$product = $catalogModel->getById($id);
if (!$product) {
    die('Товар не найден');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'        => $_POST['name'],
        'price'       => (float)$_POST['price'],
        'count'       => (int)$_POST['count'],
        'popular'     => isset($_POST['popular']) ? 1 : 0,
        'description' => $_POST['description'],
        'photoPath'   => $_POST['photoPath'],
    ];

    if ($catalogModel->update($id, $data)) {
        header('Location: /admin/products/');
        exit;
    }

    $error = 'Ошибка при сохранении';
}
?>

<h1>Редактирование товара</h1>
<?php if (isset($error)): ?>
    <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<form method="post">
    <div>
        <label>Название:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>
    <div>
        <label>Цена:</label>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
    </div>
    <div>
        <label>Количество:</label>
        <input type="number" name="count" value="<?= $product['count'] ?>" required>
    </div>
    <div>
        <label>
            <input type="checkbox" name="popular" value="1" <?= $product['popular'] ? 'checked' : '' ?>>
            Популярный
        </label>
    </div>
    <div>
        <label>Описание:</label>
        <textarea name="description" rows="5"><?= htmlspecialchars($product['description']) ?></textarea>
    </div>
    <div>
        <label>Путь к фото:</label>
        <input type="text" name="photoPath" value="<?= htmlspecialchars($product['photoPath']) ?>">
    </div>
    <button type="submit">Сохранить</button>
    <a href="/admin/products/">Отмена</a>
</form>