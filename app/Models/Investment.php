<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

use Spatie\Activitylog\LogOptions;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Translatable\HasTranslations;

class Investment extends Model
{

    use LogsActivity, HasSlug, HasTranslations;
    public array $translatable = [
        'name',
        'entry_content',
        'content',
        'end_content',
        'meta_title',
        'meta_description',
        'address',
        'stage',
        'soon_title',
        'soon_content',
        'url'
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'status',
        'developro',
        'city_sort',
        'name',
        'slug',
        'url',
        'address',
        'stage',
        'soon_title',
        'soon_content',
        'city',
        'date_start',
        'date_end',
        'areas_amount',
        'area_range',
        'area_range_list',
        'card_param',
        'card_badge',
        'office_address',
        'meta_title',
        'meta_description',
        'meta_robots',
        'entry_content',
        'content',
        'end_content',
        'file_thumb',
        'file_logo',
        'file_header',
        'file_list_thumb',
        'file_slide',
        'file_slide_mobile',
        'file_brochure',
        'carousel_id',
        'lat',
        'lng',
        'zoom',
        'marker',

        'inv_province',
        'inv_county',
        'inv_municipality',
        'inv_city',
        'inv_street',
        'inv_property_number',
        'inv_postal_code',
        'inv_longitude',
        'inv_latitude',
        'company_id',
        'sale_point_id',
    ];

    public function investmentPage()
    {
        return $this->hasOne(InvestmentPage::class);
    }

    /**
     * Get the options for generating the slug.
     *
     * Slug leci z polskiej nazwy, nigdy z aktywnego jezyka. Kontroler CMS-u
     * przy `?lang=en` ustawia locale na en, wiec zwykle `generateSlugsFrom('name')`
     * przepisywalo slug z angielskiej nazwy przy kazdym zapisie tlumaczenia
     * ("boxy-samoobslugowe" robilo sie "box-self-storage") i adres podstrony
     * zmienial sie w locie. InvestmentObserver pilnuje tego samego warunkiem
     * na locale, ale trait spatie ustawia slug pozniej (na `updating`)
     * i wygrywal z obserwatorem.
     */
    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(fn (Investment $investment) => $investment->getTranslation('name', 'pl', false) ?: $investment->name)
            ->saveSlugsTo('slug');
    }

    /**
     * Get carousel images from gallery
     * @return HasMany
     */
    public function carousel()
    {
        return $this->hasMany(Image::class, 'gallery_id', 'carousel_id');
    }

    /**
     * Get investment plan
     * @return HasOne
     */
    public function plan(): HasOne
    {
        return $this->hasOne('App\Models\Plan');
    }

    /**
     * Get investment floors
     * @return HasMany
     */
    public function floors(): HasMany
    {
        return $this->hasMany('App\Models\Floor')->orderByDesc('position');
    }

    /**
     * Get investment floor
     * @return HasOne
     */
    public function floor(): HasOne
    {
        return $this->hasOne('App\Models\Floor');
    }

    /**
     * Get flats belonging to the floors of the investment
     * @return HasManyThrough
     */
    public function floorRooms(): HasManyThrough
    {
        return $this->hasManyThrough(
            'App\Models\Property',
            'App\Models\Floor',
            'investment_id',
            'floor_id',
            'id',
            'id'
        )->select('properties.*', 'floors.number as floor_number');
    }

    /**
     * Get investment building
     * @return HasOne
     */
    public function building(): HasOne
    {
        return $this->hasOne('App\Models\Building');
    }

    /**
     * Get investment buildings
     * @return HasMany
     */
    public function buildings(): HasMany
    {
        return $this->hasMany('App\Models\Building');
    }

    public function activeBuildings()
    {
        return $this->hasMany(Building::class)->where('active', 1);
    }

    /**
     * Get investment floors
     * @return HasMany
     */
    public function buildingFloors(): HasMany
    {
        return $this->hasMany('App\Models\Floor');
    }

    /**
     * Get flats belonging to the floors of the investment
     * @return HasManyThrough
     */
    public function buildingRooms(): HasManyThrough
    {
        return $this->hasManyThrough(
            'App\Models\Property',
            'App\Models\Building',
            'investment_id',
            'building_id',
            'id',
            'id'
        )->join('floors', 'properties.floor_id', '=', 'floors.id')
            ->select('properties.*', 'floors.number as floor_number');
    }

    /**
     * Get investment pages
     * @return HasMany
     */
    public function pages(): HasMany
    {
        return $this->hasMany('App\Models\InvestmentPage')->orderBy('sort')->where('active', '=', 1);
    }

    /**
     * Get investment text sections
     * @return HasMany
     */
    public function sections(int $category): HasMany
    {
        return $this->hasMany('App\Models\InvestmentSections')
            ->where('category', '=', $category)
            ->where('active', '=', 1);
    }

    /**
     * Get investment properties
     * @return HasMany
     */
    public function properties(): HasMany
    {
        return $this->hasMany('App\Models\Property');
    }

    public function propertiesByType(int $type, ?int $building_id = null)
    {
        $query = $this->properties()
            ->where('type', $type)
            ->where('status', 1);

        if (!is_null($building_id) && $building_id > 0) {
            $query->where('building_id', $building_id);
        }

        return $query->get();
    }

    /**
     * Get investment properties
     * @return HasMany
     */
    public function searchProperties(): HasMany
    {
        return $this->hasMany('App\Models\Property')->select(['investment_id', 'name', 'status', 'rooms', 'area', 'views', 'active', 'updated_at']);
    }

    /**
     * Get investment properties
     * @return HasMany
     */
    public function selectProperties(): HasMany
    {
        return $this->hasMany('App\Models\Property')->select(['investment_id', 'id', 'name', 'type']);
    }

    /**
     * The "boot" method of the model.
     *
     * @return void
     */
    public static function boot()
    {
        parent::boot();

        self::deleting(function ($investment) {
            $investment->floors()->each(function($floor) {
                $floor->delete();
            });

            $investment->buildings()->each(function($building) {
                $building->delete();
            });

            $investment->properties()->each(function($property) {
                $property->delete();
            });
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = new LogOptions();
        $logOptions->useLogName('Investycje');
        $logOptions->logFillable();

        return $logOptions;
    }

    // API
    public function activeProperties(): HasMany
    {
        return $this->hasMany('App\Models\Property')->where('status', 1);
    }

    public function company(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(InvestmentCompany::class);
    }

    public function salePoint(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(InvestmentSalePoint::class);
    }

}
