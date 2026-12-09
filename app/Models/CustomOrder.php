<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomOrder extends Model
{
    protected $fillable = [
        'reference_code',
        'user_id',
        'title',
        'description',
        'material',
        'color',
        'approx_dimensions',
        'infill_percentage',
        'layer_height',
        'file_path',
        'file_original_name',
        'estimated_price',
        'shipping_cost',
        'total_price',
        'status',
        'payment_status',
        'payment_method',
        'paid_at',
        'admin_notes',
        'tracking_number',
        'shipping_address',
        'shipping_city',
        'shipping_postal_code',
        'shipping_phone',
    ];

    protected function casts(): array
    {
        return [
            'estimated_price' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total_price' => 'decimal:2',
            'paid_at' => 'datetime',
            'infill_percentage' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'solicitud_recibida' => 'Solicitud Recibida',
            'presupuestado' => 'Presupuestado / Listo para Pago',
            'aceptado_pagado' => 'Aceptado y Pagado',
            'en_impresion' => 'En Impresión 3D',
            'enviado' => 'Enviado',
            'entregado' => 'Entregado',
            'cancelado' => 'Cancelado / No viable',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    /**
     * Get step number (1 to 5) for visual progress stepper
     */
    public function getStepIndexAttribute(): int
    {
        return match ($this->status) {
            'solicitud_recibida' => 1,
            'presupuestado' => 2,
            'aceptado_pagado' => 3,
            'en_impresion' => 4,
            'enviado', 'entregado' => 5,
            default => 1,
        };
    }

    public function isAwaitingPayment(): bool
    {
        return $this->status === 'presupuestado' && $this->payment_status !== 'pagado' && $this->estimated_price > 0;
    }
}
