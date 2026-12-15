<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'roles';
    protected $primaryKey = 'id_role';

    protected $fillable = ['nama_role', 'deskripsi'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'id_role');
    }

    public function isCore(): bool
    {
        return in_array(strtolower($this->nama_role), ['admin', 'pelanggan', 'petugas'], true);
    }
}
