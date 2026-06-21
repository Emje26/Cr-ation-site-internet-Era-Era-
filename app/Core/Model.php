<?php

namespace App\Core;

use PDO;

/**
 * Modèle de base. Fournit un accès simple à la table associée.
 *
 * Les classes filles définissent uniquement `$table` (sans préfixe).
 */
abstract class Model
{
    /** Nom de la table sans préfixe (ex: "products"). */
    protected string $table = '';

    private ?PDO $db = null;

    /**
     * Connexion paresseuse : on ne se connecte qu'au premier accès réel
     * à la base, ce qui permet aux contrôleurs de capter une éventuelle
     * indisponibilité au moment de la requête (et non à l'instanciation).
     */
    protected function db(): PDO
    {
        if ($this->db === null) {
            $this->db = Database::connection();
        }

        return $this->db;
    }

    protected function table(): string
    {
        return Database::table($this->table);
    }

    /** Récupère toutes les lignes. */
    public function all(string $orderBy = 'id', string $direction = 'ASC'): array
    {
        $direction = strtoupper($direction) === 'DESC' ? 'DESC' : 'ASC';
        $sql = sprintf('SELECT * FROM %s ORDER BY %s %s', $this->table(), $orderBy, $direction);

        return $this->db()->query($sql)->fetchAll();
    }

    /** Récupère une ligne par sa clé primaire. */
    public function find(int $id): ?array
    {
        $stmt = $this->db()->prepare(
            sprintf('SELECT * FROM %s WHERE id = :id LIMIT 1', $this->table())
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** Récupère les lignes correspondant à une colonne = valeur. */
    public function where(string $column, $value): array
    {
        $stmt = $this->db()->prepare(
            sprintf('SELECT * FROM %s WHERE %s = :value', $this->table(), $column)
        );
        $stmt->execute(['value' => $value]);

        return $stmt->fetchAll();
    }

    /** Insère une ligne et retourne son identifiant. */
    public function create(array $data): int
    {
        $columns      = array_keys($data);
        $placeholders = array_map(fn ($c) => ':' . $c, $columns);

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            $this->table(),
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $this->db()->prepare($sql)->execute($data);

        return (int) $this->db()->lastInsertId();
    }
}
