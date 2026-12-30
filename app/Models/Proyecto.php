<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'creado_por',
        'nombre',
        'descripcion',
        'objetivo_general',
        'fecha_inicio',
        'fecha_final',
        'presupuesto_total',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_final' => 'date',
            'presupuesto_total' => 'decimal:2',
        ];
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }

    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(Usuario::class, 'proyecto_usuario')
            ->withPivot(['responsabilidad', 'fecha_asignacion', 'estado'])
            ->withTimestamps();
    }

    public function getCodigoFormateadoAttribute(): string
    {
        return 'COD-'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }
}
