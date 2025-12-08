<?php

require_once 'Product.php';

class Clothing extends Product
{
    private string $size;
    private string $color;
    private string $type;
    private int $material_fee;

    public function __construct(
        ?int $id = null,
        string $name = '',
        array $photos = [],
        int $price = 0,
        string $description = '',
        int $quantity = 0,
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null,
        ?int $category_id = null,
        string $size = '',
        string $color = '',
        string $type = '',
        int $material_fee = 0
    ) {
        parent::__construct($id, $name, $photos, $price, $description, $quantity, $createdAt, $updatedAt, $category_id);
        $this->size = $size;
        $this->color = $color;
        $this->type = $type;
        $this->material_fee = $material_fee;
    }

    public function getSize(): string
    {
        return $this->size;
    }

    public function setSize(string $size): self
    {
        $this->size = $size;
        return $this;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function setColor(string $color): self
    {
        $this->color = $color;
        return $this;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getMaterialFee(): int
    {
        return $this->material_fee;
    }

    public function setMaterialFee(int $material_fee): self
    {
        $this->material_fee = $material_fee;
        return $this;
    }

    // Redéfinition (override): jointure pour récupérer les données Clothing
    public function findOneById(int $id): self|false
    {
        $pdo = new PDO('mysql:host=localhost;dbname=draft_shop;charset=utf8mb4', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Jointure SQL entre product et clothing
        $stmt = $pdo->prepare('
            SELECT p.*, c.size, c.color, c.type, c.material_fee
            FROM product p
            INNER JOIN clothing c ON p.id = c.product_id
            WHERE p.id = :id
        ');
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return false;
        }

        // Hydratation des propriétés Product + Clothing
        $this->setId($data['id']);
        $this->setName($data['name']);
        $this->setPhotos(json_decode($data['photos'], true));
        $this->setPrice($data['price']);
        $this->setDescription($data['description']);
        $this->setQuantity($data['quantity']);
        $this->setCreatedAt(new DateTime($data['created_at']));
        $this->setUpdatedAt(new DateTime($data['updated_at']));
        $this->setCategoryId($data['category_id']);
        $this->setSize($data['size']);
        $this->setColor($data['color']);
        $this->setType($data['type']);
        $this->setMaterialFee($data['material_fee']);

        return $this;
    }

    public function findAll(): array
    {
        $pdo = new PDO('mysql:host=localhost;dbname=draft_shop;charset=utf8mb4', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->query('
            SELECT p.*, c.size, c.color, c.type, c.material_fee
            FROM product p
            INNER JOIN clothing c ON p.id = c.product_id
        ');
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $clothings = [];
        foreach ($data as $row) {
            $clothing = new Clothing();
            $clothing->setId($row['id']);
            $clothing->setName($row['name']);
            $clothing->setPhotos(json_decode($row['photos'], true));
            $clothing->setPrice($row['price']);
            $clothing->setDescription($row['description']);
            $clothing->setQuantity($row['quantity']);
            $clothing->setCreatedAt(new DateTime($row['created_at']));
            $clothing->setUpdatedAt(new DateTime($row['updated_at']));
            $clothing->setCategoryId($row['category_id']);
            $clothing->setSize($row['size']);
            $clothing->setColor($row['color']);
            $clothing->setType($row['type']);
            $clothing->setMaterialFee($row['material_fee']);

            $clothings[] = $clothing;
        }

        return $clothings;
    }

    // Transaction SQL: insertion dans 2 tables (atomique)
    public function create(): self|false
    {
        $pdo = new PDO('mysql:host=localhost;dbname=draft_shop;charset=utf8mb4', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Début de la transaction
        $pdo->beginTransaction();

        try {
            // Insertion dans product
            $stmt = $pdo->prepare('
                INSERT INTO product (name, photos, price, description, quantity, created_at, updated_at, category_id)
                VALUES (:name, :photos, :price, :description, :quantity, :created_at, :updated_at, :category_id)
            ');

            $stmt->execute([
                'name' => $this->getName(),
                'photos' => json_encode($this->getPhotos()),
                'price' => $this->getPrice(),
                'description' => $this->getDescription(),
                'quantity' => $this->getQuantity(),
                'created_at' => $this->getCreatedAt()->format('Y-m-d H:i:s'),
                'updated_at' => $this->getUpdatedAt()->format('Y-m-d H:i:s'),
                'category_id' => $this->getCategoryId()
            ]);

            $productId = (int)$pdo->lastInsertId();
            $this->setId($productId);

            // Insertion dans clothing
            $stmt = $pdo->prepare('
                INSERT INTO clothing (product_id, size, color, type, material_fee)
                VALUES (:product_id, :size, :color, :type, :material_fee)
            ');

            $stmt->execute([
                'product_id' => $productId,
                'size' => $this->size,
                'color' => $this->color,
                'type' => $this->type,
                'material_fee' => $this->material_fee
            ]);

            // Validation de la transaction
            $pdo->commit();
            return $this;
        } catch (Exception $e) {
            // Annulation en cas d'erreur
            $pdo->rollBack();
            return false;
        }
    }

    public function update(): bool
    {
        if ($this->getId() === null) {
            return false;
        }

        $pdo = new PDO('mysql:host=localhost;dbname=draft_shop;charset=utf8mb4', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $this->setUpdatedAt(new DateTime());

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('
                UPDATE product
                SET name = :name, photos = :photos, price = :price, description = :description,
                    quantity = :quantity, updated_at = :updated_at, category_id = :category_id
                WHERE id = :id
            ');

            $stmt->execute([
                'id' => $this->getId(),
                'name' => $this->getName(),
                'photos' => json_encode($this->getPhotos()),
                'price' => $this->getPrice(),
                'description' => $this->getDescription(),
                'quantity' => $this->getQuantity(),
                'updated_at' => $this->getUpdatedAt()->format('Y-m-d H:i:s'),
                'category_id' => $this->getCategoryId()
            ]);

            $stmt = $pdo->prepare('
                UPDATE clothing
                SET size = :size, color = :color, type = :type, material_fee = :material_fee
                WHERE product_id = :product_id
            ');

            $stmt->execute([
                'product_id' => $this->getId(),
                'size' => $this->size,
                'color' => $this->color,
                'type' => $this->type,
                'material_fee' => $this->material_fee
            ]);

            $pdo->commit();
            return true;
        } catch (Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }
}
