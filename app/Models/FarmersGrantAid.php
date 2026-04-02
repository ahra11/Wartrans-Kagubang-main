<?php

namespace App\Models;

use App\Date\ExplodeDateRange\ToExplodeDateRange;
use App\Traits\UUID;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Model;

class FarmersGrantAid extends Model
{
    use HasFactory, SoftDeletes, UUID, HasFactory;

    protected $fillable = [
        'farmer',
        'grant_aid',
        'status',
        'date'
    ];

    // protected $hidden = [
    //     'id',
    // ];

    
    public function farmerid() : BelongsTo
    {
        return $this->belongsTo(Farmers::class, 'farmer');
    }

    public function grantaid() : BelongsTo
    {
        return $this->BelongsTo(GrantAid::class, 'grant_aid');
    }

    public function scopeHasFarmerGrantAidDateBetween(Builder $builder, $date)
    {
        return $builder->whereBetween('farmers_grant_aids.date', ToExplodeDateRange::explodeDate($date)->getDates());
    }
}
