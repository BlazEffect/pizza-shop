<?php

namespace models;

class CatalogModel extends AbstractModels
{
    protected string $table = 'products';

    public function getPopularProducts()
    {
        $sql = 'SELECT * FROM '.$this->table.' WHERE popular=1';

        return $this->connection->query($sql)->fetchAll();
    }

    public function update($id, array $data): bool
    {
        $sql = "UPDATE products SET 
                name = :name,
                price = :price,
                count = :count,
                popular = :popular,
                description = :description,
                photoPath = :photoPath
            WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':price' => $data['price'],
            ':count' => $data['count'],
            ':popular' => $data['popular'],
            ':description' => $data['description'],
            ':photoPath' => $data['photoPath']
        ]);
    }
}
