<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class StockService
{
    /**
     * Enregistrer une entrée de stock.
     */
    public function receive(
        int $productId,
        int $warehouseId,
        int $quantity,
        ?int $userId = null,
        array $metadata = []
    ): StockMovement {
        return $this->applyMovement(
            $productId,
            $warehouseId,
            'in',
            $quantity,
            $userId,
            $metadata
        );
    }

    /**
     * Enregistrer une sortie de stock.
     */
    public function issue(
        int $productId,
        int $warehouseId,
        int $quantity,
        ?int $userId = null,
        array $metadata = []
    ): StockMovement {
        return $this->applyMovement(
            $productId,
            $warehouseId,
            'out',
            $quantity,
            $userId,
            $metadata
        );
    }

    /**
     * Ajuster le stock.
     * Delta positif : augmentation.
     * Delta négatif : diminution.
     */
    public function adjust(
        int $productId,
        int $warehouseId,
        int $delta,
        ?int $userId = null,
        array $metadata = []
    ): StockMovement {
        if ($delta === 0 || $delta === PHP_INT_MIN) {
            throw new InvalidArgumentException(
                'La quantité d’ajustement doit être différente de zéro.'
            );
        }

        $type = $delta > 0 ? 'adjustment_in' : 'adjustment_out';

        return $this->applyMovement(
            $productId,
            $warehouseId,
            $type,
            abs($delta),
            $userId,
            $metadata
        );
    }

    /**
     * Réserver une quantité de stock.
     */
    public function reserve(
        int $productId,
        int $warehouseId,
        int $quantity,
        ?int $userId = null,
        array $metadata = []
    ): StockMovement {
        return $this->applyMovement(
            $productId,
            $warehouseId,
            'reservation',
            $quantity,
            $userId,
            $metadata
        );
    }

    /**
     * Libérer une quantité précédemment réservée.
     */
    public function release(
        int $productId,
        int $warehouseId,
        int $quantity,
        ?int $userId = null,
        array $metadata = []
    ): StockMovement {
        return $this->applyMovement(
            $productId,
            $warehouseId,
            'release',
            $quantity,
            $userId,
            $metadata
        );
    }

    /**
     * Appliquer une opération et enregistrer son mouvement
     * dans une seule transaction MySQL.
     */
    private function applyMovement(
        int $productId,
        int $warehouseId,
        string $type,
        int $quantity,
        ?int $userId,
        array $metadata
    ): StockMovement {
        if ($productId <= 0 || $warehouseId <= 0) {
            throw new InvalidArgumentException(
                'Le produit et l’entrepôt doivent être valides.'
            );
        }

        if ($quantity <= 0) {
            throw new InvalidArgumentException(
                'La quantité doit être un entier positif.'
            );
        }

        $allowedMetadata = [
            'unit_cost',
            'reference_type',
            'reference_number',
            'notes',
            'occurred_at',
        ];

        $unknownKeys = array_diff(
            array_keys($metadata),
            $allowedMetadata
        );

        if ($unknownKeys !== []) {
            throw new InvalidArgumentException(
                'Métadonnée non autorisée : ' . implode(', ', $unknownKeys)
            );
        }

        if (
            isset($metadata['unit_cost'])
            && (!is_int($metadata['unit_cost']) || $metadata['unit_cost'] < 0)
        ) {
            throw new InvalidArgumentException(
                'Le coût unitaire doit être un entier positif ou nul.'
            );
        }

        return DB::transaction(function () use (
            $productId,
            $warehouseId,
            $type,
            $quantity,
            $userId,
            $metadata
        ): StockMovement {
            if (!DB::table('products')->where('id', $productId)->exists()) {
                throw new RuntimeException('Le produit demandé est introuvable.');
            }

            if (!DB::table('warehouses')->where('id', $warehouseId)->exists()) {
                throw new RuntimeException('L’entrepôt demandé est introuvable.');
            }

            // Créer la ligne d'inventaire si elle n'existe pas.
            // L'index unique produit/entrepôt protège contre les doublons.
            $now = now();

            DB::table('inventories')->insertOrIgnore([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity_on_hand' => 0,
                'quantity_reserved' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Verrouiller la ligne pendant toute l'opération.
            $inventory = Inventory::query()
                ->where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->lockForUpdate()
                ->first();

            if (!$inventory) {
                throw new RuntimeException(
                    'Impossible de créer ou de récupérer la ligne d’inventaire.'
                );
            }

            $available = $inventory->available_quantity;

            switch ($type) {
                case 'in':
                case 'adjustment_in':
                    $inventory->quantity_on_hand += $quantity;
                    break;

                case 'out':
                case 'adjustment_out':
                    if ($quantity > $available) {
                        throw new RuntimeException(
                            "Stock disponible insuffisant. Disponible : {$available}."
                        );
                    }

                    $inventory->quantity_on_hand -= $quantity;
                    break;

                case 'reservation':
                    if ($quantity > $available) {
                        throw new RuntimeException(
                            "Impossible de réserver {$quantity} unités. Disponible : {$available}."
                        );
                    }

                    $inventory->quantity_reserved += $quantity;
                    break;

                case 'release':
                    if ($quantity > $inventory->quantity_reserved) {
                        throw new RuntimeException(
                            'La quantité à libérer dépasse le stock réservé.'
                        );
                    }

                    $inventory->quantity_reserved -= $quantity;
                    break;

                default:
                    throw new InvalidArgumentException(
                        'Type de mouvement non reconnu.'
                    );
            }

            $inventory->save();

            // Le mouvement est enregistré dans la même transaction.
            return StockMovement::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'user_id' => $userId,
                'type' => $type,
                'quantity' => $quantity,
                'unit_cost' => $metadata['unit_cost'] ?? null,
                'reference_type' => $metadata['reference_type'] ?? null,
                'reference_number' => $metadata['reference_number'] ?? null,
                'notes' => $metadata['notes'] ?? null,
                'occurred_at' => $metadata['occurred_at'] ?? $now,
            ]);
        }, 3);
    }
}
