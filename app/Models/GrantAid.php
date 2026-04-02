<?php

namespace App\Models;

use App\Date\ExplodeDateRange\ToExplodeDateRange;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Model;

class GrantAid extends Model
{
    use HasFactory, SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
        'keterangan'
    ];

    protected $hidden = [
        'id',
    ];

    public function hasLimitInQueryParam()
    {
        return request()->has('limit') ? $this->take(request()->limit) : $this;
    }
}
