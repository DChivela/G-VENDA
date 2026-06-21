<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Client extends Model
{
    public function all(string $search = ''): array
    {
        $sql = 'SELECT * FROM clients';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE name LIKE ? OR nif LIKE ? OR email LIKE ? OR phone LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term, $term, $term];
        }
        $sql .= ' ORDER BY name';
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM clients WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO clients (name, nif, email, phone, address) VALUES (?, ?, ?, ?, ?)'
        );
        $statement->execute([
            trim($data['name']),
            $this->nullable($data['nif'] ?? ''),
            $this->nullable($data['email'] ?? ''),
            $this->nullable($data['phone'] ?? ''),
            $this->nullable($data['address'] ?? ''),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $statement = $this->db->prepare(
            'UPDATE clients SET name = ?, nif = ?, email = ?, phone = ?, address = ? WHERE id = ?'
        );
        $statement->execute([
            trim($data['name']),
            $this->nullable($data['nif'] ?? ''),
            $this->nullable($data['email'] ?? ''),
            $this->nullable($data['phone'] ?? ''),
            $this->nullable($data['address'] ?? ''),
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM clients WHERE id = ?');
        $statement->execute([$id]);
    }

    private function nullable(mixed $value): ?string
    {
        $value = trim((string) $value);
        return $value === '' ? null : $value;
    }
}

