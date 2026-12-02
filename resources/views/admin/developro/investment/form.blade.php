@extends('admin.layout')
@section('content')
@if(Route::is('admin.developro.investment.edit'))
    <form method="POST" action="{{route('admin.developro.investment.update', $entry->id)}}" enctype="multipart/form-data">
        @method('PUT')
@else
    <form method="POST" action="{{route('admin.developro.investment.store')}}" enctype="multipart/form-data">
@endif
        @csrf
        <div class="container">
            <div id="map"></div>

            <div class="card">
                <div class="card-head container">
                    <div class="row">
                        <div class="col-12 pl-0">
                            <h4 class="page-title row"><i class="fe-book-open"></i><a href="{{route('admin.developro.investment.index')}}" class="p-0">Inwestycje</a><span class="d-inline-flex ml-2 mr-2">/</span>{{ $cardTitle }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mt-3">
                @include('form-elements.back-route-button')
                <div class="card-body control-col12">

                    {{-- Lista bledow walidacji. Bez niej odrzucony zapis wygladal
                         jak "formularz sie nie zapisuje" — zwlaszcza w trybie
                         tlumaczenia, gdzie pole, na ktorym leciala walidacja,
                         w ogole sie nie renderuje. --}}
                    @include('form-elements.errors')

                    @if(!Request::get('lang'))
                    <div class="row w-100 mb-4">
                        <div class="col-4">
                            @include('form-elements.html-select', [
                                'label' => 'Typ inwestycji',
                                'name' => 'type',
                                'selected' => $entry->type,
                                'select' => [
                                    '1' => 'Inwestycja osiedlowa',
                                    '2' => 'Inwestycja budynkowa',
                                    '3' => 'Inwestycja z domami'
                            ]])
                        </div>
                        <div class="col-4">
                            @include('form-elements.html-select', [
                                'label' => 'Status inwestycji',
                                'name' => 'status',
                                'selected' => $entry->status,
                                'select' => [
                                    '1' => 'Inwestycja w sprzedaży',
                                    '2' => 'Inwestycja zakończona',
                                    '3' => 'Inwestycja planowana',
                                    '4' => 'Inwestycja już wkrótce',
                                    '5' => 'Inwestycja ukryta'
                            ]])
                        </div>
                        <div class="col-4">
                            @include('form-elements.html-select', [
                                'label' => 'Moduł DeveloPro',
                                'name' => 'developro',
                                'selected' => $entry->developro,
                                'select' => [
                                    '1' => 'Tak',
                                    '0' => 'Nie'
                            ]])
                        </div>
                    </div>
                    @endif
                    <div class="row w-100 mb-4">
                        <div class="col-12">
                            @include('form-elements.html-input-text', ['label' => 'Nazwa inwestycji', 'name' => 'name', 'value' => $entry->name, 'required' => 1])
                        </div>
                    </div>

                    {{-- Oba jezyki w jednym miejscu, a nie po jednym polu na
                         zakladke tlumaczenia: adres jest zwykle ten sam dla PL i EN,
                         a przy polu na zakladke wyczyszczenie go w PL zostawialo
                         niewidoczna wartosc w EN i link dalej wisial na froncie. --}}
                    <div class="row w-100 mb-4">
                        <div class="col-12">
                            <h2>Adres URL</h2>
                            <p class="text-muted mb-2">Opcjonalnie. Wymusza adres na wszystkich listach inwestycji: strona główna, w sprzedaży, planowane, wkrótce, mapa, zrealizowane.
                                Pełny adres zewnętrzny (<code>https://boxolsztyn.pl/</code>) otwiera się w nowej karcie, adres wewnętrzny zaczyna się od <code>/</code> (<code>/pl/lokalizacja/olsztyn</code>).
                                Puste pola = karta inwestycji z modułu DeveloPro. Wersja angielska pusta = używany jest adres polski.</p>
                        </div>
                        <div class="col-6">
                            @include('form-elements.html-input-text', [
                                'label' => 'Adres URL — wersja polska',
                                'name' => 'url[pl]',
                                'value' => old('url.pl', $entry->getTranslation('url', 'pl', false)),
                            ])
                        </div>
                        <div class="col-6">
                            @include('form-elements.html-input-text', [
                                'label' => 'Adres URL — wersja angielska',
                                'sublabel' => '(tylko gdy inny niz polski)',
                                'name' => 'url[en]',
                                'value' => old('url.en', $entry->getTranslation('url', 'en', false)),
                            ])
                        </div>
                    </div>

                    <div class="row w-100 mb-4">
                        <div class="col-4">
                            @include('form-elements.html-input-text', ['label' => 'Adres inwestycji', 'name' => 'address', 'value' => $entry->address])
                        </div>
                        {{-- Poza blokiem @if(!Request::get('lang')), bo "Etap" jest
                             tlumaczalny — musi byc widoczny takze przy edycji EN. --}}
                        <div class="col-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Etap',
                                'name' => 'stage',
                                'value' => $entry->stage,
                            ])
                        </div>
                        @if(!Request::get('lang'))
                        <div class="col-4">
                            @include('form-elements.html-select', [
                                    'label' => 'Miasto',
                                    'name' => 'city',
                                    'selected' => $entry->city,
                                    'select' => $citiesMenu
                                ])
                        </div>
                        <div class="col-4">
                            @include('form-elements.html-select', [
                                'label' => 'Pokaż na mapie',
                                'name' => 'marker',
                                'selected' => $entry->marker,
                                'select' => [
                                    '1' => 'Tak',
                                    '0' => 'Nie'
                            ]])
                        </div>
                        {{-- Kolejnosc kart na podstronie /lokalizacja/{miasto}.
                             Osobna od przeciagania wierszy na liscie inwestycji,
                             bo tamto steruje podstrona "Zrealizowane". --}}
                        <div class="col-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Pozycja w mieście',
                                'sublabel' => '(kolejność na stronie /lokalizacja, w obrębie statusu — 1 = pierwsza, puste lub 0 = na końcu grupy)',
                                'name' => 'city_sort',
                                'value' => $entry->city_sort,
                            ])
                        </div>
                        @endif
                    </div>

                    {{-- Blok "Juz wkrotce" ze strony glownej (sekcja "Przyszlosc pisana
                         komfortem"). Poza @if(!Request::get('lang')), bo oba pola sa
                         tlumaczone i musza byc widoczne takze przy edycji EN. --}}
                    <div class="row w-100 mb-4">
                        <div class="col-12">
                            <h2>Sekcja „Już wkrótce” na stronie głównej</h2>
                            <p class="text-muted mb-2">Dotyczy wyłącznie inwestycji ze statusem <strong>Już wkrótce</strong>.
                                Puste pola = blok bierze nazwę inwestycji i pierwsze 140 znaków zajawki, czyli zachowuje się jak dotąd.</p>
                        </div>
                        <div class="col-6">
                            @include('form-elements.html-input-text', [
                                'label' => 'Tytuł (Już wkrótce)',
                                'sublabel' => '(hasło zamiast nazwy inwestycji; wyświetla się wersalikami)',
                                'name' => 'soon_title',
                                'value' => $entry->soon_title,
                            ])
                        </div>
                        <div class="col-6">
                            @include('form-elements.html-input-text', [
                                'label' => 'Treść (Już wkrótce)',
                                'sublabel' => '(jedno zdanie pod tytułem, zamiast zajawki)',
                                'name' => 'soon_content',
                                'value' => $entry->soon_content,
                            ])
                        </div>
                    </div>
                    @if(!Request::get('lang'))
                    <div class="row w-100 form-group">
                        @include('form-elements.html-input-text', ['label' => 'Szerokość geograficzna', 'name' => 'lat', 'value' => $entry->lat, 'required' => 1])
                    </div>
                    <div class="row w-100 form-group">
                        @include('form-elements.html-input-text', ['label' => 'Długość geograficzna', 'name' => 'lng', 'value' => $entry->lng, 'required' => 1])
                    </div>
                    <div class="row w-100 form-group">
                        @include('form-elements.html-input-text', ['label' => 'Zoom', 'name' => 'zoom', 'value' => $entry->zoom, 'required' => 1])
                    </div>

                    <div class="row w-100 mb-4 form-group">
                        <div class="col-12">
                            <h2>Szczegółowe informacje o inwestycji</h2>
                        </div>
                        <div class="col-4">
                            @include('form-elements.html-select', [
                                'label' => 'Województwo lokalizacji',
                                'name' => 'inv_province',
                                'selected' => $entry->inv_province,
                                'select' => $provinces,
                            ])
                        </div>
                        <div class="col-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Powiat lokalizacji',
                                'name' => 'inv_county',
                                'value' => $entry->inv_county,
                            ])
                        </div>
                        <div class="col-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Gmina lokalizacji',
                                'name' => 'inv_municipality',
                                'value' => $entry->inv_municipality,
                            ])
                        </div>
                        <div class="col-4 mt-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Miejscowość lokalizacji',
                                'name' => 'inv_city',
                                'value' => $entry->inv_city,
                            ])
                        </div>
                        <div class="col-4 mt-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Ulica lokalizacji',
                                'name' => 'inv_street',
                                'value' => $entry->inv_street,
                            ])
                        </div>
                        <div class="col-4 mt-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Nr nieruchomości lokalizacji',
                                'name' => 'inv_property_number',
                                'value' => $entry->inv_property_number,
                            ])
                        </div>
                        <div class="col-4 mt-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Kod pocztowy lokalizacji',
                                'name' => 'inv_postal_code',
                                'value' => $entry->inv_postal_code,
                            ])
                        </div>
                        <div class="col-4 mt-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Długość geograficzna lokalizacji (np. 20.431562)',
                                'name' => 'inv_longitude',
                                'value' => $entry->inv_longitude,
                            ])
                        </div>
                        <div class="col-4 mt-4">
                            @include('form-elements.html-input-text', [
                                'label' => 'Szerokość geograficzna lokalizacji (np. 53.789214)',
                                'name' => 'inv_latitude',
                                'value' => $entry->inv_latitude,
                            ])
                        </div>
                        <div class="col-4 mt-4">
                            @include('form-elements.html-select', [
                                'label' => 'Spółka celowa',
                                'name' => 'company_id',
                                'selected' => $entry->company_id,
                                'select' => $companies,
                            ])
                        </div>
                        <div class="col-4 mt-4">
                            @include('form-elements.html-select', [
                                'label' => 'Punkt sprzedaży',
                                'name' => 'sale_point_id',
                                'selected' => $entry->sale_point_id,
                                'select' => $salePoints,
                            ])
                        </div>
                    </div>

                    <div class="row w-100 mb-4">
                        <div class="col-6">
                            @include('form-elements.html-input-text', ['label' => 'Termin rozpoczęcia inwestycji', 'name' => 'date_start', 'value' => $entry->date_start])
                        </div>
                        <div class="col-6">
                            @include('form-elements.html-input-text', ['label' => 'Termin zakończenia inwestycji', 'name' => 'date_end', 'value' => $entry->date_end])
                        </div>
                    </div>

                    <div class="row w-100 mb-4">
                        <div class="col-6">
                            @include('form-elements.html-input-text', ['label' => 'Ilość lokali', 'sublabel' => '(tylko liczby)', 'name' => 'areas_amount', 'value' => $entry->areas_amount])
                        </div>
                        <div class="col-6">
                            @include('form-elements.input-text', ['label' => 'Zakres powierzchni w wyszukiwarce xx-xx', 'sublabel' => '(zakresy oddzielone przecinkiem)', 'name' => 'area_range', 'value' => $entry->area_range])
                        </div>
                    </div>

                    {{-- Metraz na karcie inwestycji na /lokalizacja/{miasto}. Bez tego
                         pola lista liczy go sama ze skrajnych wartosci "Zakresu
                         powierzchni w wyszukiwarce" — czyli "27-32,37-45,48-56,67-80"
                         pokazuje jako "27-80 m2" i gubi przerwy miedzy przedzialami.
                         Tamtego pola nie da sie opisac dowolnie, bo jego format czyta
                         filtr wyszukiwarki. --}}
                    <div class="row w-100 mb-4">
                        <div class="col-6">
                            @include('form-elements.input-text', ['label' => 'Zakres powierzchni na liście', 'sublabel' => 'pokazywany na podstronie <b>Lokalizacja</b> przy inwestycji. Puste = wyliczany automatycznie z pola obok (wartość najmniejsza–największa). Wpisz dokładnie to, co ma być widoczne, np. <b>35–56 m²</b> albo <b>od 35 m²</b>', 'name' => 'area_range_list', 'value' => $entry->area_range_list])
                        </div>
                    </div>

                    <div class="row w-100 mb-4">
                        <div class="col-12">
                            @include('form-elements.html-input-text', ['label' => 'Adres biura sprzedaży', 'name' => 'office_address', 'value' => $entry->office_address])
                        </div>
                    </div>

                    {{-- Kafel inwestycji na stronie glownej: dwa pola, ktorych nie
                         da sie zlozyc z danych technicznych inwestycji. --}}
                    <div class="row w-100 mb-4">
                        <div class="col-6">
                            @include('form-elements.html-input-text', ['label' => 'Kafel na stronie głównej: trzeci parametr', 'sublabel' => '(np. "2 piętra, winda")', 'name' => 'card_param', 'value' => $entry->card_param])
                        </div>
                        <div class="col-6">
                            @include('form-elements.html-input-text', ['label' => 'Kafel na stronie głównej: plakietka', 'sublabel' => '(np. "Ostatnie mieszkania"; puste = bez plakietki)', 'name' => 'card_badge', 'value' => $entry->card_badge])
                        </div>
                    </div>
                    @endif
                    <div class="row w-100 mb-5">
                        <div class="col-4">
                            @include('form-elements.html-input-text-count', ['label' => 'Nagłówek strony', 'sublabel'=> 'Meta tag - title', 'name' => 'meta_title', 'value' => $entry->meta_title, 'maxlength' => 60])
                        </div>
                        <div class="col-4">
                            @include('form-elements.html-input-text-count', ['label' => 'Opis strony', 'sublabel'=> 'Meta tag - description', 'name' => 'meta_description', 'value' => $entry->meta_description, 'maxlength' => 158])
                        </div>
                        @if(!Request::get('lang'))
                        <div class="col-4">
                            @include('form-elements.html-input-text', ['label' => 'Indeksowanie', 'sublabel'=> 'Meta tag - robots', 'name' => 'meta_robots', 'value' => $entry->meta_robots])
                        </div>
                        @endif
                    </div>

                    @if(!Request::get('lang'))
                    <div class="row w-100 mb-4">
                        @include('form-elements.html-input-file', [
                            'label' => 'Miniaturka',
                            'sublabel' => '(wymiary: '.config('images.investment.thumb_width').'px / '.config('images.investment.thumb_height').'px)',
                            'name' => 'file',
                            'file' => $entry->file_thumb,
                            'file_preview' => config('images.investment.preview_file_path')
                            ])
                    </div>

                    <div class="row w-100 mb-4">
                        @include('form-elements.html-select', [
                                'label' => 'Karuzela jako miniaturka',
                                'name' => 'carousel_id',
                                'selected' => $entry->carousel_id,
                                'select' => $galleryList
                            ])
                    </div>

                    <div class="row w-100 mb-4">
                        @include('form-elements.html-input-file', [
                            'label' => 'Logo',
                            'sublabel' => '(wymiary: '.config('images.investment.logo_width').'px / '.config('images.investment.logo_height').'px)',
                            'name' => 'logo',
                            'file' => $entry->file_logo,
                            'file_preview' => config('images.investment.preview_logofile_path')
                            ])
                    </div>

                    <div class="row w-100 mb-4">
                        @include('form-elements.html-input-file', [
                            'label' => 'Nagłówek',
                            'sublabel' => '(wymiary: '.config('images.investment.header_width').'px / '.config('images.investment.header_height').'px)',
                            'name' => 'header',
                            'file' => $entry->file_header,
                            'file_preview' => config('images.investment.header_file_path')
                            ])
                    </div>

                    <div class="row w-100 mb-4">
                        @include('form-elements.html-input-file', [
                            'label' => 'Duża miniatura na listach',
                            'sublabel' => '(kadr: '.implode('px / ', config('images.investment.list_thumb_frame')).'px — wgrywane bez przycinania; podstrony W sprzedaży, Wkrótce, Planowane i „Nadchodzące projekty" na stronie głównej)',
                            'name' => 'file_list_thumb',
                            'file' => $entry->file_list_thumb,
                            'file_preview' => config('images.investment.list_thumb_file_path')
                            ])
                    </div>

                    <div class="row w-100 mb-4">
                        @include('form-elements.html-input-file', [
                            'label' => 'Karuzela',
                            'sublabel' => '(kadr: '.implode('px / ', config('images.investment.slide_frame')).'px — wgrywane bez przycinania; karuzela „Sprawdź inwestycje planowane" na stronie głównej)',
                            'name' => 'file_slide',
                            'file' => $entry->file_slide,
                            'file_preview' => config('images.investment.slide_file_path')
                            ])
                    </div>

                    <div class="row w-100 mb-4">
                        @include('form-elements.html-input-file', [
                            'label' => 'Karuzela – telefon',
                            'sublabel' => '(kadr: '.implode('px / ', config('images.investment.slide_mobile_frame')).'px — ta sama karuzela na telefonie; puste = zdjęcie z pola „Karuzela”)',
                            'name' => 'file_slide_mobile',
                            'file' => $entry->file_slide_mobile,
                            'file_preview' => config('images.investment.slide_mobile_file_path')
                            ])
                    </div>

                    <div class="row w-100 mb-4">
                        @include('form-elements.html-input-file-pdf', [
                            'label' => 'Prospekt informacyjny',
                            'name' => 'file_brochure',
                            'file' => $entry->file_brochure,
                            'file_preview' => config('images.investment.brochure_file_path')
                        ])
                    </div>

                    @endif

                    <div class="row w-100 mb-4">
                        @include('form-elements.textarea-fullwidth', ['label' => 'Krótki opis na liście', 'name' => 'entry_content', 'value' => $entry->entry_content, 'rows' => 5, 'class' => 'tinymce', 'required' => 1])
                    </div>


                    <div class="row w-100 mb-4">
                        @include('form-elements.textarea-fullwidth', ['label' => 'Opis inwestycji', 'name' => 'content', 'value' => $entry->content, 'rows' => 11, 'class' => 'tinymce', 'required' => 1])
                    </div>

                    <div class="row w-100 mb-4">
                        @include('form-elements.textarea-fullwidth', ['label' => 'Opis inwestycji po zakończeniu', 'name' => 'end_content', 'value' => $entry->end_content, 'rows' => 11, 'class' => 'tinymce'])
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="lang" value="{{$current_locale}}">
        @include('form-elements.submit', ['name' => 'submit', 'value' => 'Zapisz'])
    </form>
    @include('form-elements.tintmce')
            @push('scripts')
                <link href="{{ asset('/css/leaflet.css') }}" rel="stylesheet">
                <script src="{{ asset('/js/leaflet.js') }}" charset="utf-8"></script>
                <script>
                    function setOnLoad($lat, $lng, $zoom){
                        $('input[name="zoom"]').val($zoom);
                        $('input[name="lat"]').val($lat);
                        $('input[name="lng"]').val($lng);
                        map.setView([$lat, $lng], $zoom);
                    }

                    function loadInputs($lat, $lng){
                        $('input[name="lat"]').val($lat);
                        $('input[name="lng"]').val($lng);
                    }

                    function setZoom($zoom){
                        $('input[name="zoom"]').val($zoom);
                    }

                    let map = L.map('map').setView([52.227388, 21.011063], 13),
                        theMarker = {},
                        zoom = map.getZoom(),
                        latLng = map.getCenter();

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);

                    @if($entry->lat && $entry->lng && $entry->zoom)
                    setOnLoad('{{ $entry->lat }}', '{{ $entry->lng }}', '{{ $entry->zoom }}');
                    theMarker = L.marker([
                        '{{ $entry->lat }}',
                        '{{ $entry->lng }}'
                    ], {
                        draggable:'true'
                    }).addTo(map);
                    @else
                    setOnLoad(latLng.lat, latLng.lng, zoom);
                    theMarker = L.marker([
                        '52.227388',
                        '21.011063'
                    ], {
                        draggable:'true'
                    }).addTo(map);
                    @endif

                    map.on('zoomend', function() {
                        setZoom(map.getZoom());
                    });

                    map.on('click', function(e) {
                        let lat = e.latlng.lat,
                            lng = e.latlng.lng;
                        loadInputs(lat, lng);

                        if (theMarker !== undefined) {
                            map.removeLayer(theMarker);
                        }
                        theMarker = L.marker([lat, lng], {
                            draggable:'true'
                        }).addTo(map);
                    });

                    theMarker.on('dragend', function(event) {
                        const latlng = event.target.getLatLng();
                        loadInputs(latlng.lat, latlng.lng);
                    });
                </script>
    @endpush
@endsection
