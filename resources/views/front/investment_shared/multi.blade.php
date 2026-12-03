<div id="roomsList">
    <div class="container-fluid">
        @if($buildings->count() > 0)
            @foreach($buildings as $building)
                <h3 class="building-title mt-5 mb-4">
                    {{ $building->name }}
                    @if($building->id == 1) (termin oddania Q4 2025/1Q 2026) @endif
                    @if($building->id == 2) (termin oddania Q3 2026) @endif
                    @if($building->id == 3) (termin oddania Q3 2027) @endif
                </h3>
                @php
                    $buildingRooms = $properties->where('building_id', $building->id);
                @endphp

                @if($buildingRooms->count() > 0)
                    @foreach($buildingRooms as $room)
                        <div class="row property-list-item">
                            @if($room->highlighted)
                                <div class="ribbon ribbon-top-left"><span>PROMOCJA</span></div>
                            @endif
                            <div class="col-12 col-lg-3 col-xl-2">
                                <picture>
                                    <source type="image/webp" srcset="/investment/property/list/webp/{{$room->file_webp}}">
                                    <source type="image/jpeg" srcset="/investment/property/list/{{$room->file}}">
                                    <img src="/investment/property/list/{{$room->file}}" alt="
                                    @if($room->type == 1)
                                        @if($current_locale == 'pl') Mieszkanie {{$room->number}} @else Apartment {{$room->number}} @endif
                                    @endif
                                    @if($room->type == 2)
                                        @if($current_locale == 'pl') Komórka lokatorska {{$room->number}} @else Storage room {{$room->number}} @endif
                                    @endif
                                    @if($room->type == 3)
                                        @if($current_locale == 'pl') Miejsce parkingowe {{$room->number}} @else Parking {{$room->number}} @endif
                                    @endif
                                ">
                                </picture>
                            </div>

                            <div class="col-12 col-lg-6 col-xl-8 d-flex align-items-center ps-3 ps-lg-4">
                                    <div class="row w-100 m-0 h-100">
                                        <div class="col-12">
                                            <h2 class="poppins mb-0">
                                                @if($room->type == 1)
                                                    @if($current_locale == 'pl') Mieszkanie {{$room->number}} @else Apartment {{$room->number}} @endif
                                                @endif
                                                @if($room->type == 2)
                                                    @if($current_locale == 'pl') Komórka lokatorska {{$room->number}} @else Storage room {{$room->number}} @endif
                                                @endif
                                                @if($room->type == 3)
                                                    @if($current_locale == 'pl') Miejsce parkingowe {{$room->number}} @else Parking space {{$room->number}} @endif
                                                @endif
                                            </h2>
                                            <div>
                                                @if($room->price_brutto && $room->status == 1 && !$room->highlighted)
                                                    <span class="fs-4 normal-price"><b>@money($room->price_brutto)</b></span>
                                                    <span class="small ms-2 normal-price">(@money(($room->price_brutto / $room->area)) / m<sup>2</sup>)</span>
                                                @endif
                                                @if($room->highlighted && $room->promotion_price && $room->price_brutto && $room->status == 1)
                                                    <span class="fs-4 promotion-price"><b>@money($room->promotion_price)</b></span>
                                                    <span class="small ms-2 promotion-price">(@money(($room->promotion_price / $room->area)) / m<sup>2</sup>)</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 mt-4 mt-mb-0">
                                            <div class="row m-0 h-100 align-items-center pb-3">
                                                <div class="col-12 col-xl-7">
                                                    <div class="row">
                                                        {{-- komorki i miejsca postojowe: tylko powierzchnia, cena i status (p. Anna, 3.12.2026) --}}
                                                        @if(!in_array($room->type, [2, 3, 6]))
                                                        <div class="col-12 col-sm-4 property-list-item-stat mb-3 mb-lg-0 ps-0">
                                                            <img src="{{ asset('/images/floor-icon.svg') }}" alt="Ikonka piętra" class="me-3"> @lang('website.select-option-floor') {{ isset($room->floor_number) ? $room->floor_number : $room->floor->number }}
                                                        </div>
                                                        <div class="col-12 col-sm-4 property-list-item-stat mb-3 mb-lg-0">
                                                            <img src="{{ asset('/images/room-icon.svg') }}" alt="Ikonka pokoi" class="me-3"> {{$room->rooms}}
                                                            @if ($room->rooms == 1)
                                                                @lang('website.room')
                                                            @else
                                                                @lang('website.rooms')
                                                            @endif
                                                        </div>
                                                        @endif
                                                        <div class="col-12 col-sm-4 property-list-item-stat @if(in_array($room->type, [2, 3, 6])) ps-0 @endif">
                                                            <img src="{{ asset('/images/area-icon.svg') }}" alt="Ikonka powierzchni" class="me-3"> {{$room->area}} m<sup>2</sup>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-xl-5 pe-0 ps-0 ps-xl-3 mt-2 mt-xl-0">
                                                    @if(!empty($room->additional))
                                                        @php
                                                            $atutyArray = $room->additional;
                                                        @endphp

                                                        <div class="property-list-item-option">
                                                            @for($i = 1; $i <= 6; $i++)
                                                                @if(in_array($i, $atutyArray))
                                                                    <span class="option-{{ $i }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ toolTip($i) }}"></span>
                                                                @endif
                                                            @endfor
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-3 col-xl-2 d-flex align-items-end pb-3">
                                    {!! roomStatusBadge($room->status) !!}
                                    @if(Route::currentRouteName() === 'clipboard.index')
                                        <button id="addToFav" class="bttn mt-3" data-id="{{$room->id}}"><i class="lar la-trash-alt me-3"></i> USUŃ ZE SCHOWKA</button>
                                    @else
                                        <a href="{{ route('developro.property', [$investment->slug, $room, Str::slug($room->name), floorLevel($room->floor_number, true), number2RoomsName($room->rooms, true), round(floatval($room->area), 2).'-m2']) }}" class="bttn bttn-icon">
                                            @if($current_locale == 'pl') Zobacz więcej @else See more details @endif
                                            <i class="ms-4 las la-file"></i></a>
                                    @endif
                                </div>

                                @if($room->attributes_bg && $room->attributes_text && $room->attributes_content)
                                    <div class="col-12 attributes mt-4">
                                        <div style="background:{{ $room->attributes_bg }}; color:{{ $room->attributes_text }};">
                                            <span>{{ $room->attributes_content }}</span>
                                        </div>
                                    </div>
                                @endif
                        </div>
                    @endforeach
                @else
                    <div class="row">
                        <div class="col-12 text-center">
                            <b>Brak dostępnych mieszkań w tym budynku</b>
                        </div>
                    </div>
                @endif
            @endforeach
        @else
            <div class="row">
                <div class="col-12 text-center">
                    <b>Brak wyników</b>
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
    <script>
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    </script>
@endpush
