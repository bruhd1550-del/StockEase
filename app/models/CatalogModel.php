<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class CatalogModel
{
    public function rows(string $type): array
    {
        $table = $type === 'categories' ? 'categories' : 'suppliers';
        $query = $table === 'categories'
            ? 'SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) AS product_count FROM categories c ORDER BY name'
            : 'SELECT s.*, (SELECT COUNT(*) FROM products p WHERE p.supplier_id=s.id) AS product_count FROM suppliers s ORDER BY name';
        return Database::connection()->query($query)->fetchAll();
    }

    public function save(string $type, array $data, ?int $id = null): void
    {
        $db = Database::connection();
        if ($type === 'categories') {
            $sql = $id === null
                ? 'INSERT INTO categories(name,description) VALUES(:name,:description)'
                : 'UPDATE categories SET name=:name,description=:description WHERE id=:id';
            $values = ['name' => $data['name'], 'description' => $data['description'] ?: null];
        } else {
            $sql = $id === null
                ? 'INSERT INTO suppliers(name,phone,email,address) VALUES(:name,:phone,:email,:address)'
                : 'UPDATE suppliers SET name=:name,phone=:phone,email=:email,address=:address WHERE id=:id';
            $values = ['name' => $data['name'], 'phone' => $data['phone'] ?: null, 'email' => $data['email'] ?: null, 'address' => $data['address'] ?: null];
        }
        if ($id !== null) {
            $values['id'] = $id;
        }
        $db->prepare($sql)->execute($values);
    }

    public function delete(string $type, int $id): void
    {
        $table = $type === 'categories' ? 'categories' : 'suppliers';
        Database::connection()->prepare("DELETE FROM {$table} WHERE id=?")->execute([$id]);
    }
}
