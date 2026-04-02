<?php

namespace App\Models;

use App\Traits\UUID;
use App\Date\ExplodeDateRange\ToExplodeDateRange;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Farmers extends Authenticatable implements HasMedia
{
    use HasFactory, SoftDeletes, HasFactory, UUID, InteractsWithMedia;

    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'nik',
        'ktp',
        'kk',
        'age_level',
        'education_level',
        'livelihood',
        'total_population',
        'gender',
        'ethnic',
        'address',
        'password',
        'farmer_group',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function farmerGroup() : BelongsTo
    {
        return $this->belongsTo(FarmerGroup::class, 'farmer_group');
    }

    public function grantaid() : HasMany
    {
        return $this->hasMany(FarmersGrantAid::class, 'farmer');
    }

    public function hasLimitInQueryParam()
    {
        return request()->has('limit') ? $this->take(request()->limit) : $this;
    }
}
