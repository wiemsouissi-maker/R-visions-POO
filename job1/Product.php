<?php

/**
 * Représente un produit dans une boutique.
 */
class Product
{
    // --- Propriétés privées ---

    /**
     * @var int L'identifiant unique du produit.
     */
    private int $id;

    /**
     * @var string Le nom du produit.
     */
    private string $name;

    /**
     * @var string[] Un tableau de chemins/URLs vers les photos du produit.
     */
    private array $photos;

    /**
     * @var int Le prix du produit (en centimes pour éviter les problèmes de virgule flottante, ou en unité).
     */
    private int $price;

    /**
     * @var string La description détaillée du produit.
     */
    private string $description;

    /**
     * @var int La quantité en stock du produit.
     */
    private int $quantity;

    /**
     * @var DateTime L'horodatage de la création du produit.
     */
    private DateTime $createdAt;

    /**
     * @var DateTime L'horodatage de la dernière mise à jour du produit.
     */
    private DateTime $updatedAt;

    /**
     * Constructeur de la classe Product pour initialiser toutes les propriétés.
     * * @param int $id
     * @param string $name
     * @param string[] $photos
     * @param int $price
     * @param string $description
     * @param int $quantity
     * @param DateTime $createdAt
     * @param DateTime $updatedAt
     */
    public function __construct(
        int $id,
        string $name,
        array $photos,
        int $price,
        string $description,
        int $quantity,
        DateTime $createdAt,
        DateTime $updatedAt
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->photos = $photos;
        $this->price = $price;
        $this->description = $description;
        $this->quantity = $quantity;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    // --- Getters (Accesseurs) ---

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPhotos(): array
    {
        return $this->photos;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): DateTime
    {
        return $this->updatedAt;
    }

    // --- Setters (Mutateurs) ---

    // Note : On ne fournit généralement pas de setter pour l'ID car il est souvent immuable
    // après la création de l'objet ou géré par la base de données.

    public function setName(string $name): void
    {
        $this->name = $name;
        // Mise à jour de l'horodatage pour signifier une modification
        $this->updatedAt = new DateTime();
    }

    public function setPhotos(array $photos): void
    {
        $this->photos = $photos;
        $this->updatedAt = new DateTime();
    }

    public function setPrice(int $price): void
    {
        // On pourrait ajouter une vérification : if ($price >= 0) { ... }
        $this->price = $price;
        $this->updatedAt = new DateTime();
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
        $this->updatedAt = new DateTime();
    }

    public function setQuantity(int $quantity): void
    {
        // On pourrait ajouter une vérification : if ($quantity >= 0) { ... }
        $this->quantity = $quantity;
        $this->updatedAt = new DateTime();
    }

    // Setter pour createdAt n'est généralement pas nécessaire.

    // Setter pour updatedAt est souvent géré en interne par la classe,
    // mais si on voulait le définir manuellement :
    public function setUpdatedAt(DateTime $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }
}
