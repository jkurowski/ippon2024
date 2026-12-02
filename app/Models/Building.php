<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'investment_id',
        'company_id',
        'sale_point_id',
        'inv_property_number',
        'inv_longitude',
        'inv_latitude',
        'name',
        'number',
        'html',
        'cords',
        'file',
        'file_brochure',
        'file_webp',
        'meta_title',
        'meta_description',
        'meta_robots',
        'active',
        'display_sold',
        'status',
        'content',
        'area_range',
        'rooms_range',
        'price_range'
    ];

    /**
     * Spolka celowa budynku (raport cen). Pusta = spolka z inwestycji.
     */
    public function company(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(InvestmentCompany::class);
    }

    /**
     * Punkt sprzedazy budynku (raport cen). Pusty = punkt z inwestycji.
     */
    public function salePoint(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(InvestmentSalePoint::class);
    }

    /**
     * Get building floors
     * @return HasMany
     */
    public function floors(): HasMany
    {
        return $this->hasMany('App\Models\Floor');
    }

    /**
     * Get building floors with properties count
     * @return Collection
     */
    public function floorsWithCount(): Collection
    {
        return $this->hasMany('App\Models\Floor')->withCount('properties')->get(['id', 'name']);
    }

    /**
     * Get building properties
     * @return HasMany
     */
    public function properties(): HasMany
    {
        return $this->hasMany('App\Models\Property');
    }

    /**
     * The "boot" method of the model.
     *
     * @return void
     */
    public static function boot()
    {
        parent::boot();

        self::deleting(function ($building) {
            $building->floors()->each(function($floor) {
                $floor->delete();
            });
        });
    }
}
